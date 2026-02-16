<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ChatbotEngine;
use App\Traits\ApiResponses;
use Illuminate\Http\Request;

class ChatbotApiController extends Controller
{
    use ApiResponses;

    public function __construct(
        private ChatbotEngine $engine
    ) {}

    /**
     * Send a message to the chatbot
     * POST /api/chatbot/message
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'current_page' => 'nullable|string|max:255',
        ]);

        $response = $this->engine->processMessage(
            $request->input('message'),
            $request->user(),
            $request->input('current_page')
        );

        return $this->success($response, 'Message traité');
    }

    /**
     * Get conversation history
     * GET /api/chatbot/history
     */
    public function history(Request $request)
    {
        $messages = $this->engine->getHistory(
            $request->user(),
            $request->integer('limit', 50)
        );

        return $this->success($messages);
    }

    /**
     * Get context-aware suggestions
     * GET /api/chatbot/suggestions
     */
    public function suggestions(Request $request)
    {
        $role = $request->user()->role ?? 'client';

        $suggestions = match ($role) {
            'client' => [
                ['label' => '🏠 Chercher un logement', 'message' => 'Comment chercher un logement ?'],
                ['label' => '📅 Demander une visite', 'message' => 'Comment demander une visite ?'],
                ['label' => '👤 Gérer mon profil', 'message' => 'Comment modifier mon profil ?'],
                ['label' => '💬 Contacter un agent', 'message' => 'Comment contacter un propriétaire ?'],
            ],
            'semsar' => [
                ['label' => '📊 Mes statistiques', 'message' => 'Comment consulter mes statistiques ?'],
                ['label' => '🏠 Créer une annonce', 'message' => 'Comment créer une annonce ?'],
                ['label' => '📅 Gérer les visites', 'message' => 'Comment gérer les demandes de visite ?'],
            ],
            'proprietaire' => [
                ['label' => '🏠 Publier une annonce', 'message' => 'Comment publier une annonce ?'],
                ['label' => '📅 Gérer les visites', 'message' => 'Comment gérer les demandes de visite ?'],
                ['label' => '⭐ Mon abonnement', 'message' => "Comment fonctionne l'abonnement ?"],
            ],
            'admin' => [
                ['label' => '📊 Statistiques', 'message' => 'Comment voir les statistiques ?'],
                ['label' => '👥 Gérer les utilisateurs', 'message' => 'Comment gérer les utilisateurs ?'],
            ],
            default => [
                ['label' => '❓ Comment ça marche', 'message' => 'Comment fonctionne Rifliving ?'],
            ],
        };

        return $this->success($suggestions);
    }

    /**
     * Rate the current conversation
     * POST /api/chatbot/rate
     */
    public function rate(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'feedback' => 'nullable|string|max:500',
        ]);

        $this->engine->rateConversation(
            $request->user(),
            $request->input('rating'),
            $request->input('feedback')
        );

        return $this->success(null, 'Merci pour votre évaluation !');
    }

    /**
     * Reset conversation
     * POST /api/chatbot/reset
     */
    public function reset(Request $request)
    {
        $this->engine->resetConversation($request->user());
        return $this->success(null, 'Conversation réinitialisée');
    }
}
