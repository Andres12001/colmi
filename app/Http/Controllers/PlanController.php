<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Subscription;
use App\Services\MercadoPagoService;
use App\Services\PayPalService;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index(Request $request)
    {
        $plans = Plan::where('is_active', true)->with('mpPrice')->get();
        $currentPlan = $request->user()->currentPlan();

        return view('plans.index', compact('plans', 'currentPlan'));
    }

    public function subscribe(Request $request, Plan $plan)
    {
        if ($plan->slug === 'gratuito') {
            return redirect()->route('plans.index')->with('info', 'Ya tienes el plan gratuito.');
        }

        $paypal = new PayPalService();
        $order = $paypal->createOrder($plan->price, 'USD', "Colmi CV - Plan {$plan->name}");

        if (!$order) {
            return back()->with('error', 'Error al procesar el pago. Intenta de nuevo.');
        }

        $orderId = $order['id'] ?? null;

        // Store pending subscription with expected amount for later verification
        $subscription = Subscription::create([
            'user_id' => $request->user()->id,
            'plan_id' => $plan->id,
            'paypal_order_id' => $orderId,
            'status' => 'pending',
        ]);

        // Store order ID in session to validate on return
        session(['paypal_pending_order' => $orderId, 'paypal_pending_plan' => $plan->id]);

        // Find approval URL
        $approvalUrl = null;

        if (isset($order['links']) && is_array($order['links'])) {
            foreach ($order['links'] as $link) {
                if (isset($link['rel']) && in_array($link['rel'], ['approve', 'payer-action']) && isset($link['href'])) {
                    $approvalUrl = $link['href'];
                    break;
                }
            }
        }

        if ($approvalUrl) {
            return redirect($approvalUrl);
        }

        \Illuminate\Support\Facades\Log::error('PayPal approval URL not found', ['order_id' => $orderId]);
        return back()->with('error', 'Error al obtener URL de pago. Por favor intenta de nuevo.');
    }

    public function success(Request $request)
    {
        $orderId = $request->query('token');

        if (!$orderId) {
            return redirect()->route('plans.index')->with('error', 'Pago no válido.');
        }

        // Validate that this order belongs to the authenticated user's pending session
        $sessionOrderId = session('paypal_pending_order');
        if (!$sessionOrderId || $sessionOrderId !== $orderId) {
            \Illuminate\Support\Facades\Log::warning('PayPal success: order ID mismatch', [
                'user_id' => $request->user()->id,
                'query_token' => $orderId,
                'session_order' => $sessionOrderId,
            ]);
            return redirect()->route('plans.index')->with('error', 'Pago no válido o sesión expirada.');
        }

        $paypal = new PayPalService();
        $capture = $paypal->captureOrder($orderId);

        if (!$capture) {
            \Illuminate\Support\Facades\Log::error('PayPal capture returned null', ['order_id' => $orderId]);
            return redirect()->route('plans.index')->with('error', 'No se pudo conectar con PayPal. Contacta soporte.');
        }

        $captureStatus = $capture['status'] ?? 'UNKNOWN';

        if ($captureStatus !== 'COMPLETED') {
            \Illuminate\Support\Facades\Log::error('PayPal capture not completed', ['order_id' => $orderId, 'status' => $captureStatus]);
            return redirect()->route('plans.index')->with('error', 'El pago no fue completado. Intenta de nuevo.');
        }

        // Verify captured amount matches plan price
        $capturedAmount = (float) ($capture['purchase_units'][0]['payments']['captures'][0]['amount']['value'] ?? 0);
        $subscription = Subscription::where('paypal_order_id', $orderId)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$subscription) {
            \Illuminate\Support\Facades\Log::error('PayPal subscription record not found', ['order_id' => $orderId, 'user_id' => $request->user()->id]);
            return redirect()->route('plans.index')->with('error', 'Pago procesado pero no se encontró la suscripción. Contacta soporte.');
        }

        $expectedAmount = (float) $subscription->plan->price;
        if ($capturedAmount < $expectedAmount) {
            \Illuminate\Support\Facades\Log::error('PayPal amount mismatch', [
                'order_id' => $orderId,
                'captured' => $capturedAmount,
                'expected' => $expectedAmount,
            ]);
            return redirect()->route('plans.index')->with('error', 'El monto del pago no coincide. Contacta soporte.');
        }

        session()->forget(['paypal_pending_order', 'paypal_pending_plan']);

        $request->user()->subscriptions()
            ->where('status', 'active')
            ->update(['status' => 'cancelled']);

        $subscription->update([
            'status' => 'active',
            'paypal_subscription_id' => $capture['id'],
            'starts_at' => now(),
            'ends_at' => now()->addMonth(),
        ]);

        return redirect()->route('dashboard')->with('success', '¡Plan activado exitosamente! Tu acceso es válido por 30 días.');
    }

    public function cancel()
    {
        return redirect()->route('plans.index')->with('info', 'Pago cancelado.');
    }

    public function subscribeWithMp(Request $request, Plan $plan)
    {
        if ($plan->slug === 'gratuito') {
            return redirect()->route('plans.index')->with('info', 'Ya tienes el plan gratuito.');
        }

        $amount = $plan->mpPrice?->price ?? $plan->price;

        $mp = new MercadoPagoService();
        $preference = $mp->createPreference(
            $amount,
            "Colmi CV - Plan {$plan->name}",
            $plan->id
        );

        if (!$preference) {
            return back()->with('error', 'Error al procesar el pago con Mercado Pago. Intenta de nuevo.');
        }

        Subscription::create([
            'user_id'         => $request->user()->id,
            'plan_id'         => $plan->id,
            'mp_preference_id' => $preference['id'],
            'status'          => 'pending',
        ]);

        return redirect($preference['init_point']);
    }

    public function successMp(Request $request)
    {
        $paymentId   = $request->query('payment_id');
        $status      = $request->query('status');
        $preferenceId = $request->query('preference_id');

        if ($status !== 'approved' || !$paymentId) {
            return redirect()->route('plans.index')->with('error', 'El pago no fue aprobado.');
        }

        $mp      = new MercadoPagoService();
        $payment = $mp->getPayment($paymentId);

        if (!$payment || ($payment['status'] ?? '') !== 'approved') {
            return redirect()->route('plans.index')->with('error', 'No se pudo verificar el pago.');
        }

        $subscription = Subscription::where('mp_preference_id', $preferenceId)
            ->where('user_id', $request->user()->id)
            ->first();

        if ($subscription) {
            $request->user()->subscriptions()
                ->where('status', 'active')
                ->update(['status' => 'cancelled']);

            $subscription->update([
                'status'        => 'active',
                'mp_payment_id' => $paymentId,
                'starts_at'     => now(),
                'ends_at'       => now()->addMonth(),
            ]);

            return redirect()->route('dashboard')->with('success', '¡Plan activado con Mercado Pago! Tu acceso es válido por 30 días.');
        }

        return redirect()->route('plans.index')->with('error', 'Error al activar el plan.');
    }

    public function cancelMp()
    {
        return redirect()->route('plans.index')->with('info', 'Pago con Mercado Pago cancelado.');
    }
}
