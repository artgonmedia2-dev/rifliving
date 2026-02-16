<?php

namespace App\Repositories;

use App\Models\Message;
use Illuminate\Database\Eloquent\Collection;

class MessageRepository
{
    /**
     * Récupère un message par ID avec relations
     *
     * @param int $id
     * @return Message|null
     */
    public function findById(int $id): ?Message
    {
        return Message::with(['sender', 'receiver', 'listing'])
            ->find($id);
    }

    /**
     * Récupère la conversation entre deux utilisateurs
     *
     * @param int $userId1
     * @param int $userId2
     * @param int|null $listingId
     * @return Collection
     */
    public function getConversation(int $userId1, int $userId2, ?int $listingId = null): Collection
    {
        $query = Message::where(function($q) use ($userId1, $userId2) {
                $q->where(function($q2) use ($userId1, $userId2) {
                    $q2->where('sender_id', $userId1)
                       ->where('receiver_id', $userId2);
                })->orWhere(function($q2) use ($userId1, $userId2) {
                    $q2->where('sender_id', $userId2)
                       ->where('receiver_id', $userId1);
                });
            })
            ->with(['sender:id,name,email', 'receiver:id,name,email', 'listing:id,title']);

        if ($listingId) {
            $query->where('listing_id', $listingId);
        }

        return $query->orderBy('created_at', 'asc')->get();
    }

    /**
     * Récupère toutes les conversations d'un utilisateur
     *
     * @param int $userId
     * @return Collection
     */
    public function getConversations(int $userId): Collection
    {
        // Récupère les IDs des utilisateurs avec qui l'utilisateur a conversé
        $conversationPartners = Message::where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->selectRaw('CASE 
                WHEN sender_id = ? THEN receiver_id 
                ELSE sender_id 
            END as partner_id', [$userId])
            ->distinct()
            ->pluck('partner_id');

        $conversations = collect();

        foreach ($conversationPartners as $partnerId) {
            $lastMessage = Message::where(function($q) use ($userId, $partnerId) {
                    $q->where(function($q2) use ($userId, $partnerId) {
                        $q2->where('sender_id', $userId)
                           ->where('receiver_id', $partnerId);
                    })->orWhere(function($q2) use ($userId, $partnerId) {
                        $q2->where('sender_id', $partnerId)
                           ->where('receiver_id', $userId);
                    });
                })
                ->with(['sender:id,name,email', 'receiver:id,name,email'])
                ->latest()
                ->first();

            if ($lastMessage) {
                $unreadCount = Message::where('sender_id', $partnerId)
                    ->where('receiver_id', $userId)
                    ->where('is_read', false)
                    ->count();

                $conversations->push([
                    'partner' => $lastMessage->sender_id === $userId 
                        ? $lastMessage->receiver 
                        : $lastMessage->sender,
                    'last_message' => $lastMessage,
                    'unread_count' => $unreadCount,
                ]);
            }
        }

        return $conversations->sortByDesc(function($conversation) {
            return $conversation['last_message']->created_at;
        })->values();
    }

    /**
     * Crée un nouveau message
     *
     * @param array $data
     * @return Message
     */
    public function create(array $data): Message
    {
        return Message::create($data);
    }

    /**
     * Marque un message comme lu
     *
     * @param int $id
     * @return bool
     */
    public function markAsRead(int $id): bool
    {
        $message = Message::findOrFail($id);
        return $message->markAsRead();
    }

    /**
     * Marque tous les messages d'une conversation comme lus
     *
     * @param int $userId
     * @param int $partnerId
     * @return int Nombre de messages marqués comme lus
     */
    public function markConversationAsRead(int $userId, int $partnerId): int
    {
        return Message::where('sender_id', $partnerId)
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }

    /**
     * Récupère le nombre de messages non lus pour un utilisateur
     *
     * @param int $userId
     * @return int
     */
    public function getUnreadCount(int $userId): int
    {
        return Message::where('receiver_id', $userId)
            ->where('is_read', false)
            ->count();
    }

    /**
     * Supprime un message
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $message = Message::findOrFail($id);
        return $message->delete();
    }
}
