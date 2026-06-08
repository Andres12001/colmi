<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword as BaseResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends BaseResetPassword
{
    protected function buildMailMessage($url)
    {
        return (new MailMessage)
            ->subject('Restablecer contraseña - Colmi CV')
            ->greeting('¡Hola!')
            ->line('Recibimos una solicitud para restablecer la contraseña de tu cuenta.')
            ->action('Restablecer contraseña', $url)
            ->line('Este enlace expira en ' . config('auth.passwords.users.expire', 60) . ' minutos.')
            ->line('Si no solicitaste un cambio de contraseña, ignora este correo. Tu cuenta permanece segura.')
            ->salutation('Saludos, Colmi CV');
    }
}
