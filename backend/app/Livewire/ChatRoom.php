<?php

namespace App\Livewire;

use App\Events\MessageSent;
use App\Models\Message;
use App\Models\User;
use App\Models\Listing;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ChatRoom extends Component
{
    use WithFileUploads;

    public $otherUserId;
    public $listingId;
    public $messageText = '';
    public $attachment;
    public $isTyping = false;
    public function getListeners()
    {
        $authId = Auth::id();
        return [
            "echo-private:chat.{$authId},MessageSent" => 'appendMessage',
        ];
    }

    public function mount($userId, $listingId = null)
    {
        $this->otherUserId = $userId;
        $this->listingId = $listingId;
    }

    public function sendMessage()
    {
        $this->validate([
            'messageText' => $this->attachment ? 'nullable' : 'required|string|max:5000',
            'attachment' => 'nullable|file|max:10240', // 10MB max
        ]);

        $filePath = null;
        $fileType = null;

        if ($this->attachment) {
            $filePath = $this->attachment->store('chat-attachments', 'public');
            $fileType = $this->attachment->getMimeType();
        }

        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $this->otherUserId,
            'listing_id' => $this->listingId,
            'message' => $this->messageText,
            'attachment_path' => $filePath,
            'attachment_type' => $fileType,
            'type' => $filePath ? 'file' : 'text',
        ]);

        // Broadcast event for real-time (handled by Laravel Reverb automatically via MessageSent event if configured)
        broadcast(new MessageSent($message))->toOthers();

        $this->messageText = '';
        $this->attachment = null;
        
        // Dispatch event for local UI update if needed or rely on refresh
        $this->dispatch('message-sent');
    }

    public function appendMessage($event)
    {
        // Logic to append incoming message via Echo
    }

    public function getMessagesProperty()
    {
        return Message::where(function($q) {
                $q->where('sender_id', Auth::id())->where('receiver_id', $this->otherUserId);
            })
            ->orWhere(function($q) {
                $q->where('sender_id', $this->otherUserId)->where('receiver_id', Auth::id());
            })
            ->with(['sender', 'receiver', 'listing'])
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function getOtherUserProperty()
    {
        return User::find($this->otherUserId);
    }

    public function getListingProperty()
    {
        return $this->listingId ? Listing::find($this->listingId) : null;
    }

    public function render()
    {
        return view('livewire.chat-room', [
            'messages' => $this->messages,
            'otherUser' => $this->otherUser,
            'listing' => $this->listing,
        ]);
    }
}
