<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact.index');
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $user = $request->user();
        $key = 'contact-form:' . $user->id;

        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->with('error', "Demasiados mensajes. Intenta de nuevo en {$seconds} segundos.");
        }

        RateLimiter::hit($key, 3600);

        Mail::raw(
            "Mensaje de contacto desde Colmi CV\n\n" .
            "De: {$user->name} ({$user->email})\n" .
            "Asunto: {$validated['subject']}\n\n" .
            "Mensaje:\n{$validated['message']}",
            function ($mail) use ($user, $validated) {
                $mail->to('contacto@colmi.cl')
                     ->replyTo($user->email, $user->name)
                     ->subject('Contacto: ' . $validated['subject']);
            }
        );

        return redirect()->route('contact.index')->with('success', '¡Mensaje enviado! Te responderemos a la brevedad.');
    }
}
