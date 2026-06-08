<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $subscription = $user->activeSubscription;
        $plan = $user->currentPlan();
        $timeRemaining = null;

        if ($subscription && $subscription->ends_at && $subscription->ends_at->isFuture()) {
            $diff = now()->diff($subscription->ends_at);
            $timeRemaining = [
                'days'    => $diff->days,
                'hours'   => $diff->h,
                'minutes' => $diff->i,
            ];
        }

        return view('profile.index', compact('user', 'plan', 'subscription', 'timeRemaining'));
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password'         => ['required', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Debes ingresar tu contraseña actual.',
            'password.required'         => 'La nueva contraseña es obligatoria.',
            'password.min'              => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed'        => 'Las contraseñas no coinciden.',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'La contraseña actual es incorrecta.'])->withInput();
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Contraseña actualizada correctamente.');
    }

    public function deleteAccount(Request $request)
    {
        $request->validate([
            'confirm_password' => ['required'],
        ], [
            'confirm_password.required' => 'Debes ingresar tu contraseña para confirmar.',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->confirm_password, $user->password)) {
            return back()->withErrors(['confirm_password' => 'La contraseña es incorrecta.'])->withInput();
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $user->delete();

        return redirect()->route('home')->with('success', 'Tu cuenta ha sido eliminada correctamente.');
    }
}
