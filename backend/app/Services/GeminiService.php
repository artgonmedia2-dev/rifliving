<?php

namespace App\Services;

use App\Models\User;
use App\Models\ChatbotConversation;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected string $apiKey;
    protected string $model;
    protected float $temperature;
    protected int $maxTokens;

    public function __construct()
    {
        $this->apiKey = config('gemini.api_key', '');
        $this->model = config('gemini.model', 'gemini-2.0-flash');
        $this->temperature = (float) config('gemini.temperature', 0.7);
        $this->maxTokens = (int) config('gemini.max_tokens', 1024);
    }

    /**
     * Generate a response using the Gemini API
     */
    public function generateResponse(string $userMessage, User $user, ChatbotConversation $conversation): ?array
    {
        if (empty($this->apiKey)) {
            Log::warning('Gemini API key is missing. Skipping AI response.');
            return null;
        }

        try {
            $history = $this->formatHistory($conversation);
            $systemPrompt = $this->getSystemPrompt($user);

            $payload = [
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [['text' => $systemPrompt]]
                    ],
                    ...$history,
                    [
                        'role' => 'user',
                        'parts' => [['text' => $userMessage]]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => $this->temperature,
                    'maxOutputTokens' => $this->maxTokens,
                ]
            ];

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post("https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent?key={$this->apiKey}", $payload);

            if ($response->successful()) {
                $data = $response->json();
                $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;

                if ($text) {
                    return [
                        'message' => $text,
                        'intent' => 'gemini_ai',
                        'confidence' => 1.0,
                        'actions' => [],
                        'suggestions' => $this->extractSuggestions($text),
                    ];
                }
            }

            Log::error('Gemini API Error: ' . $response->body());
            return null;

        } catch (\Exception $e) {
            Log::error('Gemini Service Exception: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Format conversation history for Gemini API
     */
    protected function formatHistory(ChatbotConversation $conversation): array
    {
        // Get last 6 messages for context
        $messages = $conversation->messages()
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get()
            ->reverse();

        $formatted = [];
        foreach ($messages as $msg) {
            $formatted[] = [
                'role' => $msg->sender === 'user' ? 'user' : 'model',
                'parts' => [['text' => $msg->content]]
            ];
        }

        return $formatted;
    }

    /**
     * System prompt with platform context
     */
    protected function getSystemPrompt(User $user): string
    {
        $roleLabel = match ($user->role) {
            'admin' => 'Administrateur',
            'semsar' => 'Agent immobilier (Semsar)',
            'proprietaire' => 'Propriétaire immobilier',
            'client' => 'Client (chercheur de logement)',
            default => 'Utilisateur',
        };

        return "Tu es Rifi, l'assistant IA intelligent de la plateforme Rifliving.
Rifliving est une plateforme immobilière premium au Maroc qui connecte Propriétaires, Semsars (agents) et Clients.

CONTEXTE UTILISATEUR:
- Nom: " . ($user->name ?? 'Inconnu') . "
- Rôle: $roleLabel
- Plateforme: Rifliving (Hébergement et Immobilier)

DIRECTIVES DE RÉPONSE:
1. Réponds toujours en Français, de manière professionnelle et amicale.
2. Sois concis mais utile.
3. Utilise le Markdown pour la mise en forme (gras, listes, etc.).
4. Si l'utilisateur pose une question technique sur son compte ou un bien, guide-le vers les sections appropriées (Tableau de bord, Mes Annonces, Profil).
5. Ne mentionne pas que tu es une IA sauf si on te le demande explicitement.
6. Ta priorité est d'aider l'utilisateur à naviguer sur Rifliving et à réussir ses transactions immobilières.
7. Si tu ne connais pas une information spécifique sur un bien, suggère de contacter le propriétaire ou l'agent via le bouton 'Contacter' sur l'annonce.

RÉPONDS MAINTENANT AU MESSAGE SUIVANT:";
    }

    /**
     * Extract or generate suggestions from AI text (stub for now)
     */
    protected function extractSuggestions(string $text): array
    {
        // We can add logic to parse suggestions if needed, 
        // for now we'll let the Engine handle default suggestions
        return [];
    }
}
