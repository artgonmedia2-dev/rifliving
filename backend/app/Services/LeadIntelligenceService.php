<?php

namespace App\Services;

use App\Models\User;
use App\Models\LeadIntelligence;
use Illuminate\Support\Carbon;

class LeadIntelligenceService
{
    public function __construct(
        protected AutomationEngine $automation
    ) {}

    protected array $weights = [
        'property_view' => 2,
        'property_favorite' => 10,
        'property_share' => 5,
        'search_performed' => 5,
        'chat_initiated' => 15,
        'booking_request' => 30,
        'identity_verified' => 20,
    ];

    /**
     * Record a behavioral signal for a user and update their lead score.
     */
    public function recordSignal(User $user, string $type, array $metadata = []): void
    {
        $intelligence = LeadIntelligence::firstOrNew(['user_id' => $user->id]);
        
        $signals = $intelligence->intent_signals ?? [];
        
        // Track occurrence count and last seen
        $signals[$type] = [
            'count' => ($signals[$type]['count'] ?? 0) + 1,
            'last_seen' => now()->toIso8601String(),
            'metadata' => array_merge($signals[$type]['metadata'] ?? [], $metadata)
        ];

        $intelligence->intent_signals = $signals;
        $intelligence->score = $this->calculateScore($signals);
        $intelligence->classification = $this->getClassification($intelligence->score);
        $intelligence->last_scoring_update = now();
        $intelligence->save();

        // Trigger automation based on signal
        $this->automation->processEvent($type, $user, $metadata);
        
        // Trigger high engagement automation if score is high
        if ($intelligence->classification === 'hot') {
            $this->automation->processEvent('lead_classification_hot', $user);
        }

        // Broadcast sync event for real-time dashboards
        event(new \App\Events\Sync\UserActivitySync($user, 'lead_score_updated', [
            'score' => $intelligence->score,
            'classification' => $intelligence->classification
        ]));
    }

    /**
     * Calculate score based on weighted signals
     */
    protected function calculateScore(array $signals): int
    {
        $score = 0;
        foreach ($signals as $type => $data) {
            if (isset($this->weights[$type])) {
                // Apply a capped multiplier for repeated actions to avoid inflation
                $multiplier = min(5, $data['count']); 
                $score += $this->weights[$type] * $multiplier;
            }
        }
        
        return min(100, $score); // Cap at 100
    }

    /**
     * Classify lead based on score
     */
    protected function getClassification(int $score): string
    {
        if ($score >= 70) return 'hot';
        if ($score >= 30) return 'warm';
        return 'cold';
    }

    /**
     * Get lead intelligence overview for a user
     */
    public function getOverview(User $user): array
    {
        $intelligence = $user->leadIntelligence;
        
        if (!$intelligence) {
            return [
                'score' => 0,
                'classification' => 'cold',
                'summary' => 'Aucune activité détectée.'
            ];
        }

        return [
            'score' => $intelligence->score,
            'classification' => $intelligence->classification,
            'signals_count' => count($intelligence->intent_signals),
            'last_activity' => $intelligence->updated_at->diffForHumans()
        ];
    }
}
