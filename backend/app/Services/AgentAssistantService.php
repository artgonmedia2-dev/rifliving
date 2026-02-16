<?php

namespace App\Services;

use App\Models\User;
use App\Models\Message;
use App\Models\Listing;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Log;

class AgentAssistantService
{
    /**
     * Suggest professional replies based on conversation history and listing context.
     */
    public function suggestReplies(User $agent, User $client, Collection $messages, ?Listing $listing = null): array
    {
        $context = $this->buildContext($client, $messages, $listing);
        
        $prompt = "Tu es un assistant IA pour un agent immobilier expérimenté sur la plateforme Rifliving.
En fonction du contexte suivant de la conversation, propose 3 réponses professionnelles, courtoises et orientées conversion (en français). 
Chaque réponse doit être concise.

CONTEXTE:
Client: {$client->name}
Bien concerné: " . ($listing ? $listing->title . " ({$listing->price} DH)" : "Non spécifié") . "
Derniers messages:
" . $messages->take(-5)->map(fn($m) => ($m->sender_id == $client->id ? 'Client' : 'Agent') . ': ' . $m->message)->implode("\n") . "

RETOURNE UNIQUEMENT UN TABLEAU JSON DE 3 CHAINES DE CARACTERES:
[\"Réponse 1\", \"Réponse 2\", \"Réponse 3\"]";

        try {
            // Note: Using the same logic as ChatbotService for Gemini API call
            $apiKey = config('services.gemini.key');
            $response = Http::withHeaders(['Content-Type' => 'application/json'])
                ->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}", [
                    'contents' => [['parts' => [['text' => $prompt]]]]
                ]);

            if ($response->successful()) {
                $text = $response->json('candidates.0.content.parts.0.text');
                // Clean up markdown code blocks if any
                $json = preg_replace('/```json|```/', '', $text);
                return json_decode(trim($json), true) ?? ["Bonjour, comment puis-je vous aider ?", "Souhaitez-vous visiter ce bien ?", "Je suis à votre disposition pour plus d'informations."];
            }
        } catch (\Exception $e) {
            Log::error('AgentAssistant-SuggestReplies Error: ' . $e->getMessage());
        }

        return ["Bonjour, comment puis-je vous aider ?", "Souhaitez-vous visiter ce bien ?", "Je suis à votre disposition pour plus d'informations."];
    }

    /**
     * Summarize a conversation for the agent.
     */
    public function summarizeConversation(Collection $messages): string
    {
        if ($messages->isEmpty()) return "Aucune conversation à résumer.";

        $prompt = "Résume cette conversation immobilière en une seule phrase courte et percutante (en français). 
Indique l'intention principale du client et son niveau d'intérêt.
Conversation:
" . $messages->map(fn($m) => $m->message)->implode(" | ");

        try {
            $apiKey = config('services.gemini.key');
            $response = Http::post("https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}", [
                'contents' => [['parts' => [['text' => $prompt]]]]
            ]);

            if ($response->successful()) {
                return $response->json('candidates.0.content.parts.0.text') ?? "Résumé indisponible.";
            }
        } catch (\Exception $e) {
            Log::error('AgentAssistant-Summarize Error: ' . $e->getMessage());
        }

        return "Le client semble intéressé par les détails du bien.";
    }

    protected function buildContext(User $client, Collection $messages, ?Listing $listing): string
    {
        // Add lead intelligence context if available
        $intelligence = $client->leadIntelligence;
        $context = "";
        if ($intelligence) {
            $context .= "Score du lead: {$intelligence->score}/100 ({$intelligence->classification}). ";
        }
        return $context;
    }
}
