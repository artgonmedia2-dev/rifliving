<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class NotificationTray extends Component
{
    public $unreadCount = 0;
    public function getListeners()
    {
        $userId = Auth::id();
        return [
            "echo-private:App.Models.User.{$userId},.Illuminate\\Notifications\\Events\\BroadcastNotificationCreated" => 'notificationReceived',
        ];
    }

    public function mount()
    {
        $this->updateUnreadCount();
    }

    public function notificationReceived($event)
    {
        $this->updateUnreadCount();
        $this->dispatch('play-notification-sound');
    }

    public function updateUnreadCount()
    {
        $this->unreadCount = Auth::user()->unreadNotifications()->count();
    }

    public function markAsRead($notificationId)
    {
        $notification = Auth::user()->notifications()->find($notificationId);
        if ($notification) {
            $notification->markAsRead();
            $this->updateUnreadCount();
            return redirect($notification->data['url'] ?? '#');
        }
    }

    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->each->markAsRead();
        $this->updateUnreadCount();
    }

    public function render()
    {
        return view('livewire.notification-tray', [
            'notifications' => Auth::user()->notifications()->latest()->take(5)->get()
        ]);
    }
}
