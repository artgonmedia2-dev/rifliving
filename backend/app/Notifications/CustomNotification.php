<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class CustomNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $title;
    protected $message;
    protected $data;
    protected $actionUrl;
    protected $actionText;

    public function __construct(string $title, string $message, array $data = [], ?string $actionUrl = null, ?string $actionText = null)
    {
        $this->title = $title;
        $this->message = $message;
        $this->data = $data;
        $this->actionUrl = $actionUrl;
        $this->actionText = $actionText ?? 'Voir les détails';
    }

    public function via($notifiable)
    {
        $channels = ['database'];
        
        // Ajouter email si l'utilisateur a un email
        if ($notifiable->email) {
            $channels[] = 'mail';
        }
        
        // Ajouter broadcast si configuré
        if (config('broadcasting.default') !== 'log') {
            $channels[] = 'broadcast';
        }
        
        return $channels;
    }

    public function toMail($notifiable)
    {
        $mail = (new MailMessage)
            ->subject($this->title)
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line($this->message);

        // Ajouter les données supplémentaires si présentes
        foreach ($this->data as $key => $value) {
            if (is_string($value) || is_numeric($value)) {
                $mail->line('**' . ucfirst(str_replace('_', ' ', $key)) . ':** ' . $value);
            }
        }

        if ($this->actionUrl) {
            $mail->action($this->actionText, $this->actionUrl);
        }

        $mail->line('Merci d\'utiliser notre plateforme !');

        return $mail;
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'custom',
            'title' => $this->title,
            'message' => $this->message,
            'data' => $this->data,
            'url' => $this->actionUrl,
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'id' => $this->id,
            'data' => $this->toDatabase($notifiable),
        ]);
    }
}
