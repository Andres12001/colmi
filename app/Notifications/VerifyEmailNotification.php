<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as BaseVerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmailNotification extends BaseVerifyEmail
{
    protected function buildMailMessage($url)
    {
        return (new MailMessage)
            ->subject('Verifica tu correo electrónico - Colmi CV')
            ->greeting('¡Hola!')
            ->line('Gracias por registrarte en Colmi CV. Por favor haz clic en el botón de abajo para verificar tu correo electrónico.')
            ->action('Verificar mi correo', $url)
            ->line('Este enlace expira en 60 minutos.')
            ->line('Si no creaste una cuenta, no necesitas hacer nada.')
            ->salutation('Saludos, Colmi CV');
    }
}
