<?php

namespace App\Http\Controllers;

use Exception;
use Log;
use App\Models\Message;
use App\Models\User;
use App\Models\Listing;
use App\Events\MessageSent;
use App\Services\ChatService;
use App\Http\Resources\MessageResource;
use App\Http\Resources\UserResource;
use App\Http\Resources\ListingResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    use \App\Traits\ApiResponses;

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Liste des conversations (Web)
     */
    public function index(ChatService $chatService)
    {
        $conversations = $chatService->getConversations(Auth::user());
        return view('chat.index', compact('conversations'));
    }

    /**
     * Afficher une conversation spécifique (Web)
     */
    public function show($userId, ChatService $chatService)
    {
        $currentUser = Auth::user();
        $otherUser = User::with(['listings:id,user_id,title'])->findOrFail($userId);
        $messages = $chatService->getMessages($currentUser, $userId);
        $chatService->markAsRead($currentUser, $userId);
        return view('chat.show', compact('messages', 'otherUser'));
    }

    /**
     * Récupérer les messages d'une conversation (API)
     */
    public function fetchMessages($receiverId, ChatService $chatService)
    {
        try {
            $currentUser = Auth::user();
            User::findOrFail($receiverId);
            $messages = $chatService->getMessages($currentUser, $receiverId);
            return $this->success(MessageResource::collection($messages));
        } catch (Exception $e) {
            Log::error('FetchMessages Error: ' . $e->getMessage());
            return $this->error('Erreur lors de la récupération des messages.', 500);
        }
    }

    /**
     * Envoyer un message (Web)
     */
    public function sendMessage(\App\Http\Requests\SendMessageRequest $request, $receiverId)
    {
        try {
            $validated = $request->validated();

            $message = Message::create([
                'sender_id' => Auth::id(),
                'receiver_id' => $receiverId,
                'listing_id' => $validated['listing_id'] ?? null,
                'message' => $validated['message'],
                'type' => 'text',
                'is_read' => false,
            ]);

            broadcast(new MessageSent($message))->toOthers();

            return redirect()->route('chat.show', $receiverId)
                ->with('success', 'Message envoyé');
        } catch (Exception $e) {
            Log::error('SendMessage Error: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Erreur lors de l\'envoi du message.']);
        }
    }

    /**
     * Rediriger vers WhatsApp
     */
    public function redirectToWhatsApp($userId, $listingId = null)
    {
        try {
            $user = User::findOrFail($userId);
            $listing = $listingId ? Listing::findOrFail($listingId) : null;

            if (!$user->phone) {
                return redirect()->back()->withErrors(['error' => 'Le numéro de téléphone n\'est pas disponible']);
            }

            $messageText = $listing 
                ? "Bonjour, je suis intéressé(e) par votre annonce : " . $listing->title
                : "Bonjour, j'aimerais discuter avec vous";

            $whatsappUrl = "https://wa.me/" . preg_replace('/[^0-9]/', '', $user->phone) . "?text=" . urlencode($messageText);

            Message::create([
                'sender_id' => Auth::id(),
                'receiver_id' => $user->id,
                'listing_id' => $listingId,
                'message' => 'Redirection vers WhatsApp',
                'type' => 'whatsapp_redirect',
            ]);

            return redirect($whatsappUrl);
        } catch (Exception $e) {
            Log::error('WhatsApp Redirect Error: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Erreur lors de la redirection WhatsApp.']);
        }
    }

    /**
     * Marquer un message comme lu (API)
     */
    public function markAsRead($messageId)
    {
        try {
            $message = Message::where('receiver_id', Auth::id())
                ->findOrFail($messageId);
            
            $message->markAsRead();

            return $this->success(null, 'Message marqué comme lu');
        } catch (Exception $e) {
            return $this->error($e->getMessage(), 500);
        }
    }

    /**
     * Compter les messages non lus (API)
     */
    public function unreadCount(ChatService $chatService)
    {
        try {
            $count = $chatService->getUnreadCount(Auth::user());
            return $this->success(['count' => $count]);
        } catch (Exception $e) {
            return $this->error('Erreur lors du comptage des messages non lus.', 500);
        }
    }

    /**
     * Liste des conversations (API)
     */
    public function getConversations(ChatService $chatService)
    {
        try {
            $conversations = $chatService->getConversations(Auth::user());
            
            $formatted = $conversations->map(function($conv) {
                return [
                    'other_user' => new UserResource($conv['user']),
                    'last_message' => new MessageResource($conv['last_message']),
                    'unread_count' => $conv['unread_count'],
                    'listing' => $conv['last_message']->listing 
                        ? new ListingResource($conv['last_message']->listing) 
                        : null,
                ];
            })->values();

            return $this->success($formatted);
        } catch (Exception $e) {
            Log::error('GetConversations Error: ' . $e->getMessage());
            return $this->error('Erreur lors de la récupération des conversations.', 500);
        }
    }

    /**
     * Envoyer un message (API)
     */
    public function sendApiMessage(Request $request, $receiverId)
    {
        try {
            $validated = $request->validate([
                'message' => 'required|string|max:5000',
                'listing_id' => 'nullable|exists:listings,id',
            ]);

            $message = Message::create([
                'sender_id' => Auth::id(),
                'receiver_id' => $receiverId,
                'listing_id' => $validated['listing_id'] ?? null,
                'message' => $validated['message'],
                'type' => 'text',
                'is_read' => false,
            ]);

            broadcast(new MessageSent($message))->toOthers();

            $message->load(['sender:id,name,email', 'receiver:id,name,email', 'listing:id,title']);

            return $this->success(new MessageResource($message), 'Message envoyé avec succès', 201);
        } catch (Exception $e) {
            Log::error('SendApiMessage Error: ' . $e->getMessage());
            return $this->error('Une erreur est survenue lors de l\'envoi du message.', 500);
        }
    }

    /**
     * Get AI suggested replies for the agent
     */
    public function suggestReplies($userId, \App\Services\AgentAssistantService $assistant, \App\Services\ChatService $chatService)
    {
        try {
            $currentUser = Auth::user();
            $otherUser = User::findOrFail($userId);
            $messages = $chatService->getMessages($currentUser, $userId);
            
            // Try to find the related listing from the last message
            $listing = $messages->last()?->listing;

            $suggestions = $assistant->suggestReplies($currentUser, $otherUser, $messages, $listing);

            return $this->success(['suggestions' => $suggestions]);
        } catch (Exception $e) {
            return $this->error($e->getMessage(), 500);
        }
    }

    /**
     * Get AI conversation summary
     */
    public function summarize($userId, \App\Services\AgentAssistantService $assistant, \App\Services\ChatService $chatService)
    {
        try {
            $currentUser = Auth::user();
            $messages = $chatService->getMessages($currentUser, $userId);
            $summary = $assistant->summarizeConversation($messages);

            return $this->success(['summary' => $summary]);
        } catch (Exception $e) {
            return $this->error($e->getMessage(), 500);
        }
    }
}
