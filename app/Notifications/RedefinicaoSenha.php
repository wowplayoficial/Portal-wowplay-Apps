<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RedefinicaoSenha extends Notification
{
    use Queueable;

    public function __construct(public string $token)
    {
    }

    /**
     * Canais pelos quais a notificação é entregue.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Monta o e-mail de redefinição de senha com o link temporário.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $url = route('senha.redefinir', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        return (new MailMessage)
            ->subject('Redefinição de senha')
            ->greeting('Olá, '.$notifiable->nome.'!')
            ->line('Recebemos uma solicitação para redefinir a senha da sua conta no HUB de Aplicativos.')
            ->action('Redefinir senha', $url)
            ->line('Este link expira em 60 minutos.')
            ->line('Se você não solicitou a redefinição, ignore este e-mail.');
    }
}
