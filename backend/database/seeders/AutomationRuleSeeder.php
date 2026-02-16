<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AutomationRule;

class AutomationRuleSeeder extends Seeder
{
    public function run(): void
    {
        $rules = [
            [
                'trigger_event' => 'property_view',
                'action_type' => 'notification',
                'conditions' => ['min_views' => 10], // Users viewing a lot of properties
                'is_active' => true,
            ],
            [
                'trigger_event' => 'lead_classification_hot',
                'action_type' => 'notification',
                'conditions' => ['classification' => 'hot'],
                'is_active' => true,
            ],
            [
                'trigger_event' => 'search_performed',
                'action_type' => 'chat_nudge',
                'conditions' => ['count' => 5],
                'is_active' => true,
            ],
        ];

        foreach ($rules as $rule) {
            AutomationRule::updateOrCreate(
                ['trigger_event' => $rule['trigger_event'], 'action_type' => $rule['action_type']],
                $rule
            );
        }
    }
}
