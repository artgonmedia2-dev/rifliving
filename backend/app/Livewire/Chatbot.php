<?php

namespace App\Livewire;

use Livewire\Component;
use App\Services\ChatbotEngine;
use Illuminate\Support\Facades\Auth;

class Chatbot extends Component
{
    public bool $isOpen = false;
    public string $userMessage = '';
    public array $messages = [];
    public array $suggestions = [];
    public bool $isTyping = false;
    public string $currentPage = '';

    protected ChatbotEngine $engine;

    public function boot(ChatbotEngine $engine): void
    {
        $this->engine = $engine;
    }

    public function mount(): void
    {
        if (Auth::check()) {
            $this->loadHistory();
        }
    }

    /**
     * Load conversation history
     */
    public function loadHistory(): void
    {
        $history = $this->engine->getHistory(Auth::user());
        
        $this->messages = [];
        foreach ($history as $msg) {
            $this->messages[] = [
                'sender' => $msg['sender'],
                'content' => $msg['content'],
                'actions' => $msg['actions'] ?? [],
                'suggestions' => $msg['suggestions'] ?? [],
                'time' => \Carbon\Carbon::parse($msg['created_at'])->format('H:i'),
            ];
        }

        // Show welcome suggestions if no history
        if (empty($this->messages)) {
            $this->suggestions = $this->getDefaultSuggestions();
        }
    }

    /**
     * Send a message to the chatbot
     */
    public function sendMessage(): void
    {
        if (!Auth::check() || trim($this->userMessage) === '') {
            return;
        }

        $message = trim($this->userMessage);
        $this->userMessage = '';

        // Add user message to UI immediately
        $this->messages[] = [
            'sender' => 'user',
            'content' => $message,
            'actions' => [],
            'suggestions' => [],
            'time' => now()->format('H:i'),
        ];

        // Show typing indicator
        $this->isTyping = true;

        // Process through engine
        $response = $this->engine->processMessage(
            $message,
            Auth::user(),
            $this->currentPage
        );

        // Add bot response
        $this->messages[] = [
            'sender' => 'bot',
            'content' => $response['message'],
            'actions' => $response['actions'] ?? [],
            'suggestions' => $response['suggestions'] ?? [],
            'time' => now()->format('H:i'),
        ];

        $this->suggestions = $response['suggestions'] ?? [];
        $this->isTyping = false;

        // Scroll to bottom
        $this->dispatch('chatbot-scroll-bottom');
    }

    /**
     * Handle suggestion click
     */
    public function selectSuggestion(string $message): void
    {
        $this->userMessage = $message;
        $this->sendMessage();
    }

    /**
     * Toggle chat window
     */
    public function toggleChat(): void
    {
        $this->isOpen = !$this->isOpen;

        if ($this->isOpen && empty($this->messages)) {
            // Auto-greet on first open
            $this->userMessage = 'Bonjour';
            $this->sendMessage();
        }
    }

    /**
     * Close chat window
     */
    public function closeChat(): void
    {
        $this->isOpen = false;
    }

    /**
     * Reset the conversation
     */
    public function resetConversation(): void
    {
        $this->engine->resetConversation(Auth::user());
        $this->messages = [];
        $this->suggestions = $this->getDefaultSuggestions();
    }

    /**
     * Rate the conversation
     */
    public function rateConversation(int $rating): void
    {
        $this->engine->rateConversation(Auth::user(), $rating);
        $this->dispatch('chatbot-rated');
    }

    /**
     * Update current page context
     */
    public function updatePage(string $page): void
    {
        $this->currentPage = $page;
    }

    /**
     * Get default suggestions for the current user role
     */
    protected function getDefaultSuggestions(): array
    {
        $role = Auth::user()->role ?? 'client';
        return match ($role) {
            'client' => [
                ['label' => '🏠 Chercher un logement', 'message' => 'Comment chercher un logement ?'],
                ['label' => '📅 Demander une visite', 'message' => 'Comment demander une visite ?'],
                ['label' => '👤 Gérer mon profil', 'message' => 'Comment modifier mon profil ?'],
            ],
            'semsar' => [
                ['label' => '📊 Mes statistiques', 'message' => 'Comment consulter mes statistiques ?'],
                ['label' => '🏠 Créer une annonce', 'message' => 'Comment créer une annonce ?'],
                ['label' => '📅 Gérer les visites', 'message' => 'Comment gérer les demandes de visite ?'],
            ],
            'proprietaire' => [
                ['label' => '🏠 Publier une annonce', 'message' => 'Comment publier une annonce ?'],
                ['label' => '📅 Gérer les visites', 'message' => 'Comment gérer les demandes de visite ?'],
                ['label' => '⭐ Mon abonnement', 'message' => 'Comment fonctionne l\'abonnement ?'],
            ],
            'admin' => [
                ['label' => '📊 Voir les statistiques', 'message' => 'Comment voir les statistiques ?'],
                ['label' => '👥 Gérer les utilisateurs', 'message' => 'Comment gérer les utilisateurs ?'],
                ['label' => '🏠 Modérer les annonces', 'message' => 'Comment modérer les annonces ?'],
            ],
            default => [
                ['label' => '❓ Comment ça marche ?', 'message' => 'Comment fonctionne Rifliving ?'],
            ],
        };
    }

    public function render()
    {
        return view('livewire.chatbot');
    }
}
