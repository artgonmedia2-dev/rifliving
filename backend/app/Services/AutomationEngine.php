<?php

namespace App\Services;

use App\Models\User;
use App\Models\AutomationRule;
use App\Models\LeadIntelligence;
use Illuminate\Support\Facades\Log;
use App\Models\Notification; // Assuming this exists based on migrations seen earlier

class AutomationEngine
{
    /**
     * Process a behavioral event and execute matching automation rules.
     */
    public function processEvent(string $event, User $user, array $context = []): void
    {
        $rules = AutomationRule::where('trigger_event', $event)
            ->where('is_active', true)
            ->get();

        foreach ($rules as $rule) {
            if ($this->evaluateConditions($rule, $user, $context)) {
                $this->executeAction($rule, $user, $context);
            }
        }
    }

    /**
     * Evaluate if the rule conditions are met.
     */
    protected function evaluateConditions(AutomationRule $rule, User $user, array $context): bool
    {
        $conditions = $rule->conditions ?? [];
        
        foreach ($conditions as $key => $value) {
            switch ($key) {
                case 'min_score':
                    if (($user->leadIntelligence?->score ?? 0) < $value) return false;
                    break;
                case 'classification':
                    if (($user->leadIntelligence?->classification ?? '') !== $value) return false;
                    break;
                case 'min_views':
                    $views = $user->leadIntelligence?->intent_signals['property_view']['count'] ?? 0;
                    if ($views < $value) return false;
                    break;
            }
        }

        return true;
    }

    /**
     * Execute the specified automation action.
     */
    protected function executeAction(AutomationRule $rule, User $user, array $context): void
    {
        Log::info("Executing automation action [{$rule->action_type}] for user {$user->id}");

        switch ($rule->action_type) {
            case 'notification':
                $this->sendNotification($user, $rule, $context);
                break;
            case 'chat_nudge':
                $this->sendChatNudge($user, $rule, $context);
                break;
            // Additional actions can be added here (Email, Webhook, etc.)
        }
    }

    protected function sendNotification(User $user, AutomationRule $rule, array $context): void
    {
        // Simple notification logic
        // In a real app, this would use Laravel Notifications system
        $message = "Nous avons remarqué votre intérêt pour nos biens. Un agent peut vous aider ?";
        if ($rule->trigger_event === 'high_interest') {
            $message = "Vous semblez beaucoup aimer ce quartier ! Voulez-vous organiser une visite ?";
        }

        // Logic to create notification record
        Log::info("Notification sent to user {$user->id}: {$message}");
    }

    protected function sendChatNudge(User $user, AutomationRule $rule, array $context): void
    {
        // Add a message from 'System' or 'Assistant' in the chat
        Log::info("Chat nudge triggered for user {$user->id}");
    }
}
