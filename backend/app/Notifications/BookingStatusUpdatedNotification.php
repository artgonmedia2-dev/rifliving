<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\BroadcastMessage;
use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingStatusUpdatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $booking;
    protected $oldStatus;

    public function __construct(Booking $booking, $oldStatus)
    {
        $this->booking = $booking;
        $this->oldStatus = $oldStatus;
    }

    public function via($notifiable)
    {
        return ['database', 'mail', 'broadcast'];
    }

    public function toMail($notifiable)
    {
        $listing = $this->booking->listing;
        $statusMessages = [
            'confirme' => 'confirmée',
            'refuse' => 'refusée',
            'annule' => 'annulée',
        ];

        $statusMessage = $statusMessages[$this->booking->status] ?? $this->booking->status;

        return (new MailMessage)
            ->subject('Statut de votre demande de visite mis à jour')
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Le statut de votre demande de visite a été mis à jour.')
            ->line('**Annonce :** ' . $listing->title)
            ->line('**Nouveau statut :** ' . ucfirst($statusMessage))
            ->line('**Date demandée :** ' . $this->booking->requested_date->format('d/m/Y à H:i'))
            ->action('Voir mes réservations', route('client.my-bookings'))
            ->line('Merci d\'utiliser notre plateforme !');
    }

    public function toDatabase($notifiable)
    {
        $statusMessages = [
            'confirme' => 'confirmée',
            'refuse' => 'refusée',
            'annule' => 'annulée',
        ];

        $statusMessage = $statusMessages[$this->booking->status] ?? $this->booking->status;

        return [
            'type' => 'booking_status_updated',
            'booking_id' => $this->booking->id,
            'listing_id' => $this->booking->listing_id,
            'listing_title' => $this->booking->listing->title,
            'status' => $this->booking->status,
            'message' => 'Votre demande de visite pour "' . $this->booking->listing->title . '" a été ' . $statusMessage,
            'url' => route('client.my-bookings'),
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
