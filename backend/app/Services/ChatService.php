<?php

namespace App\Services;

use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ChatService
{
    /**
     * Récupère les conversations de l'utilisateur de manière optimisée
     *
     * @param User $user
     * @return Collection
     */
    public function getConversations(User $user): Collection
    {
        // Requête SQL optimisée au lieu de groupement en PHP
        $conversations = DB::table('messages')
            ->select([
                DB::raw("CASE 
                    WHEN sender_id = {$user->id} THEN receiver_id 
                    ELSE sender_id 
                END as other_user_id"),
                DB::raw('MAX(created_at) as last_message_at'),
                DB::raw("COUNT(CASE WHEN receiver_id = {$user->id} AND is_read = 0 THEN 1 END) as unread_count"),
                DB::raw('MAX(id) as last_message_id'),
            ])
            ->where(function($q) use ($user) {
                $q->where('sender_id', $user->id)
                  ->orWhere('receiver_id', $user->id);
            })
            ->groupBy('other_user_id')
            ->orderBy('last_message_at', 'desc')
            ->get();

        // Charger les utilisateurs et messages en une seule requête (évite N+1)
        $otherUserIds = $conversations->pluck('other_user_id')->unique();
        $otherUsers = User::whereIn('id', $otherUserIds)
            ->select('id', 'name', 'email', 'phone', 'role', 'is_verified')
            ->get()
            ->keyBy('id');

        $lastMessageIds = $conversations->pluck('last_message_id')->unique();
        $lastMessages = Message::whereIn('id', $lastMessageIds)
            ->with(['listing:id,title'])
            ->get()
            ->keyBy('id');

        return $conversations->map(function($conv) use ($otherUsers, $lastMessages) {
            return [
                'user' => $otherUsers->get($conv->other_user_id),
                'last_message' => $lastMessages->get($conv->last_message_id),
                'unread_count' => (int) $conv->unread_count,
            ];
        })->filter(function($conv) {
            // Filtrer les conversations sans utilisateur valide
            return $conv['user'] !== null;
        });
    }

    /**
     * Récupère les messages d'une conversation
     *
     * @param User $currentUser
     * @param int $otherUserId
     * @return Collection
     */
    public function getMessages(User $currentUser, int $otherUserId): Collection
    {
        return Message::where(function($q) use ($currentUser, $otherUserId) {
                $q->where('sender_id', $currentUser->id)
                  ->where('receiver_id', $otherUserId);
            })
            ->orWhere(function($q) use ($currentUser, $otherUserId) {
                $q->where('sender_id', $otherUserId)
                  ->where('receiver_id', $currentUser->id);
            })
            ->with(['sender:id,name,email', 'receiver:id,name,email', 'listing:id,title'])
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /**
     * Marque les messages comme lus
     *
     * @param User $currentUser
     * @param int $otherUserId
     * @return int Nombre de messages marqués comme lus
     */
    public function markAsRead(User $currentUser, int $otherUserId): int
    {
        return Message::where('sender_id', $otherUserId)
            ->where('receiver_id', $currentUser->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }

    /**
     * Compte les messages non lus
     *
     * @param User $user
     * @return int
     */
    public function getUnreadCount(User $user): int
    {
        return Message::where('receiver_id', $user->id)
            ->where('is_read', false)
            ->count();
    }
}
