<?php

namespace App\Services;

use App\Models\ChatbotKnowledge;
use App\Models\ChatbotConversation;
use App\Models\ChatbotMessage;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class ChatbotEngine
{
    protected GeminiService $gemini;

    public function __construct(GeminiService $gemini)
    {
        $this->gemini = $gemini;
    }

    protected array $greetings = [
        'bonjour', 'bonsoir', 'salut', 'hello', 'hi', 'hey', 'coucou',
        'bsr', 'bjr', 'salam', 'yo', 'wesh',
    ];

    protected array $farewells = [
        'merci', 'au revoir', 'bye', 'à bientôt', 'ciao', 'bonne journée',
        'bonne soirée', 'à plus', 'thanks',
    ];

    /**
     * Process a user message and return a response
     */
    public function processMessage(string $userMessage, User $user, ?string $currentPage = null): array
    {
        $conversation = ChatbotConversation::getOrCreateActive($user->id);
        
        // Save user message
        ChatbotMessage::create([
            'conversation_id' => $conversation->id,
            'sender' => 'user',
            'content' => $userMessage,
        ]);

        // Update context
        $conversation->updateContext([
            'current_page' => $currentPage,
            'last_message_at' => now()->toIso8601String(),
        ]);

        // Generate response
        $response = $this->generateResponse($userMessage, $user, $conversation);

        // Save bot message
        ChatbotMessage::create([
            'conversation_id' => $conversation->id,
            'sender' => 'bot',
            'content' => $response['message'],
            'intent_matched' => $response['intent'],
            'confidence' => $response['confidence'],
            'metadata' => [
                'actions' => $response['actions'] ?? [],
                'suggestions' => $response['suggestions'] ?? [],
            ],
        ]);

        return $response;
    }

    /**
     * Generate a response based on the user message
     */
    protected function generateResponse(string $message, User $user, ChatbotConversation $conversation): array
    {
        $normalizedMessage = $this->normalize($message);

        // 1. Check for greetings
        if ($this->isGreeting($normalizedMessage)) {
            return $this->greetingResponse($user);
        }

        // 2. Check for farewells
        if ($this->isFarewell($normalizedMessage)) {
            return $this->farewellResponse($user);
        }

        // 3. Try to match from knowledge base
        $match = $this->matchKnowledge($normalizedMessage, $user->role);

        if ($match) {
            $match['entry']->recordHit();
            return [
                'message' => $this->personalizeResponse($match['entry']->answer, $user),
                'intent' => $match['entry']->intent,
                'confidence' => $match['score'],
                'actions' => $match['entry']->suggested_actions ?? [],
                'suggestions' => $this->getSuggestedFollowups($match['entry']->category, $user->role),
            ];
        }

        // 4. Try Gemini AI fallback if enabled
        if (config('gemini.enabled', true)) {
            $aiResponse = $this->gemini->generateResponse($message, $user, $conversation);
            if ($aiResponse) {
                // Ensure suggestions are included if AI didn't provide them
                if (empty($aiResponse['suggestions'])) {
                    $aiResponse['suggestions'] = $this->getDefaultSuggestions($user->role);
                }
                return $aiResponse;
            }
        }

        // 5. Fallback response (hardcoded local fallback)
        return $this->fallbackResponse($user);
    }

    /**
     * Match user message against knowledge base using keyword + fuzzy matching
     */
    protected function matchKnowledge(string $message, string $role): ?array
    {
        $entries = ChatbotKnowledge::active()
            ->forRole($role)
            ->orderByDesc('priority')
            ->get();

        $bestMatch = null;
        $bestScore = 0;
        $threshold = 0.35; // Minimum match score

        foreach ($entries as $entry) {
            $score = $this->calculateMatchScore($message, $entry);
            
            if ($score > $bestScore && $score >= $threshold) {
                $bestScore = $score;
                $bestMatch = $entry;
            }
        }

        if ($bestMatch) {
            return ['entry' => $bestMatch, 'score' => $bestScore];
        }

        return null;
    }

    /**
     * Calculate the match score between a message and a knowledge entry
     */
    protected function calculateMatchScore(string $message, ChatbotKnowledge $entry): float
    {
        $score = 0;
        $keywords = $entry->keywords ?? [];
        $messageWords = explode(' ', $message);
        $matchedKeywords = 0;

        foreach ($keywords as $keyword) {
            $normalizedKeyword = $this->normalize($keyword);
            
            // Exact word match
            if (in_array($normalizedKeyword, $messageWords)) {
                $matchedKeywords++;
                continue;
            }

            // Substring match
            if (Str::contains($message, $normalizedKeyword)) {
                $matchedKeywords += 0.8;
                continue;
            }

            // Fuzzy match (Levenshtein)
            foreach ($messageWords as $word) {
                if (strlen($word) > 2 && strlen($normalizedKeyword) > 2) {
                    $distance = levenshtein($word, $normalizedKeyword);
                    $maxLen = max(strlen($word), strlen($normalizedKeyword));
                    $similarity = 1 - ($distance / $maxLen);
                    
                    if ($similarity >= 0.75) {
                        $matchedKeywords += $similarity * 0.6;
                        break;
                    }
                }
            }
        }

        if (count($keywords) > 0) {
            $score = $matchedKeywords / count($keywords);
        }

        // Boost: check question similarity
        $questionSimilarity = similar_text($message, $this->normalize($entry->question), $percent);
        $score += ($percent / 100) * 0.3;

        return min($score, 1.0);
    }

    /**
     * Normalize text for matching
     */
    protected function normalize(string $text): string
    {
        $text = mb_strtolower(trim($text));
        $text = str_replace(
            ['é', 'è', 'ê', 'ë', 'à', 'â', 'ù', 'û', 'ô', 'î', 'ï', 'ç'],
            ['e', 'e', 'e', 'e', 'a', 'a', 'u', 'u', 'o', 'i', 'i', 'c'],
            $text
        );
        $text = preg_replace('/[^\p{L}\p{N}\s]/u', '', $text);
        $text = preg_replace('/\s+/', ' ', $text);
        return $text;
    }

    protected function isGreeting(string $message): bool
    {
        $words = explode(' ', $message);
        foreach ($words as $word) {
            if (in_array($word, $this->greetings)) {
                return true;
            }
        }
        return false;
    }

    protected function isFarewell(string $message): bool
    {
        foreach ($this->farewells as $farewell) {
            if (Str::contains($message, $this->normalize($farewell))) {
                return true;
            }
        }
        return false;
    }

    protected function greetingResponse(User $user): array
    {
        $hour = (int) now()->format('H');
        $greeting = $hour < 12 ? 'Bonjour' : ($hour < 18 ? 'Bon après-midi' : 'Bonsoir');
        $roleName = match ($user->role) {
            'admin' => 'Administrateur',
            'semsar' => 'Semsar',
            'proprietaire' => 'Propriétaire',
            'client' => '',
            default => '',
        };

        $name = $user->name ? explode(' ', $user->name)[0] : '';
        $roleLabel = $roleName ? " ($roleName)" : '';

        return [
            'message' => "$greeting $name$roleLabel ! 👋\n\nJe suis **Rifi**, votre assistant intelligent. Comment puis-je vous aider aujourd'hui ?",
            'intent' => 'greeting',
            'confidence' => 1.0,
            'actions' => [],
            'suggestions' => $this->getDefaultSuggestions($user->role),
        ];
    }

    protected function farewellResponse(User $user): array
    {
        return [
            'message' => "Merci et à bientôt ! 😊\n\nN'hésitez pas à revenir si vous avez d'autres questions.",
            'intent' => 'farewell',
            'confidence' => 1.0,
            'actions' => [],
            'suggestions' => [],
        ];
    }

    protected function fallbackResponse(User $user): array
    {
        return [
            'message' => "Je ne suis pas sûr de comprendre votre demande. 🤔\n\nVoici quelques suggestions :",
            'intent' => 'fallback',
            'confidence' => 0.0,
            'actions' => [],
            'suggestions' => $this->getDefaultSuggestions($user->role),
        ];
    }

    /**
     * Get default suggestions based on role
     */
    protected function getDefaultSuggestions(string $role): array
    {
        $common = [
            ['label' => '📋 Comment fonctionne la plateforme ?', 'message' => 'Comment fonctionne Rifliving ?'],
            ['label' => '👤 Gérer mon profil', 'message' => 'Comment modifier mon profil ?'],
        ];

        $roleSpecific = match ($role) {
            'client' => [
                ['label' => '🏠 Chercher un logement', 'message' => 'Comment chercher un logement ?'],
                ['label' => '📅 Demander une visite', 'message' => 'Comment demander une visite ?'],
            ],
            'semsar' => [
                ['label' => '📊 Mon tableau de bord', 'message' => 'Comment consulter mes statistiques ?'],
                ['label' => '🏠 Gérer mes annonces', 'message' => 'Comment créer une annonce ?'],
            ],
            'proprietaire' => [
                ['label' => '🏠 Publier une annonce', 'message' => 'Comment publier une annonce ?'],
                ['label' => '📅 Gérer les visites', 'message' => 'Comment gérer les demandes de visite ?'],
            ],
            'admin' => [
                ['label' => '📊 Statistiques', 'message' => 'Comment voir les statistiques ?'],
                ['label' => '👥 Gestion des utilisateurs', 'message' => 'Comment gérer les utilisateurs ?'],
            ],
            default => [],
        };

        return array_merge($common, $roleSpecific);
    }

    /**
     * Get suggested follow-up questions
     */
    protected function getSuggestedFollowups(string $category, string $role): array
    {
        $entries = ChatbotKnowledge::active()
            ->forRole($role)
            ->byCategory($category)
            ->inRandomOrder()
            ->take(3)
            ->get();

        return $entries->map(fn($e) => [
            'label' => Str::limit($e->question, 40),
            'message' => $e->question,
        ])->toArray();
    }

    /**
     * Personalize a response with user data
     */
    protected function personalizeResponse(string $response, User $user): string
    {
        return str_replace(
            ['{name}', '{role}', '{email}'],
            [$user->name ?? 'Utilisateur', $user->role, $user->email ?? ''],
            $response
        );
    }

    /**
     * Get conversation history for a user
     */
    public function getHistory(User $user, int $limit = 50): array
    {
        $conversation = ChatbotConversation::where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        if (!$conversation) {
            return [];
        }

        return $conversation->messages()
            ->orderBy('created_at', 'asc')
            ->take($limit)
            ->get()
            ->map(fn($msg) => [
                'id' => $msg->id,
                'sender' => $msg->sender,
                'content' => $msg->content,
                'intent' => $msg->intent_matched,
                'confidence' => $msg->confidence,
                'actions' => $msg->metadata['actions'] ?? [],
                'suggestions' => $msg->metadata['suggestions'] ?? [],
                'created_at' => $msg->created_at->toIso8601String(),
            ])
            ->toArray();
    }

    /**
     * Rate the conversation
     */
    public function rateConversation(User $user, int $rating, ?string $feedback = null): void
    {
        $conversation = ChatbotConversation::where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        if ($conversation) {
            $conversation->update([
                'satisfaction_rating' => $rating,
                'feedback' => $feedback,
            ]);
        }
    }

    /**
     * Reset the conversation (start fresh)
     */
    public function resetConversation(User $user): void
    {
        ChatbotConversation::where('user_id', $user->id)
            ->where('status', 'active')
            ->update(['status' => 'closed']);
    }
}
