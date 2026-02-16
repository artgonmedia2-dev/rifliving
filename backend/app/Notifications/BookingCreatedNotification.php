<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\BroadcastMessage;
use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Notification;

class BookingCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function via($notifiable)
    {
        return ['database', 'mail', 'broadcast'];
    }

    public function toMail($notifiable)
    {
        $listing = $this->booking->listing;
        $client = $this->booking->client;

        return (new MailMessage)
            ->subject('Nouvelle demande de visite - ' . $listing->title)
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Vous avez reçu une nouvelle demande de visite pour votre annonce :')
            ->line('**' . $listing->title . '**')
            ->line('**Client :** ' . $client->name)
            ->line('**Date demandée :** ' . $this->booking->requested_date->format('d/m/Y à H:i'))
            ->when($this->booking->message, function ($mail) {
                return $mail->line('**Message :** ' . $this->booking->message);
            })
            ->action('Voir la demande', route('proprietaire.bookings.index'))
            ->line('Merci d\'utiliser notre plateforme !');
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'booking_created',
            'booking_id' => $this->booking->id,
            'listing_id' => $this->booking->listing_id,
            'listing_title' => $this->booking->listing->title,
            'client_name' => $this->booking->client->name,
            'requested_date' => $this->booking->requested_date->format('d/m/Y à H:i'),
            'message' => 'Nouvelle demande de visite pour "' . $this->booking->listing->title . '"',
            'url' => route('proprietaire.bookings.index'),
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
