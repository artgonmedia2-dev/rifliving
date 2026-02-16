<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RecommendationConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $configs = [
            [
                'key' => 'weight_price',
                'value' => 0.35,
                'description' => 'Weight for price similarity between user budget and property price (0.0 to 1.0)',
            ],
            [
                'key' => 'weight_location',
                'value' => 0.25,
                'description' => 'Weight for location match (city/district) (0.0 to 1.0)',
            ],
            [
                'key' => 'weight_category',
                'value' => 0.15,
                'description' => 'Weight for property category match (e.g., appartement vs villa) (0.0 to 1.0)',
            ],
            [
                'key' => 'weight_behavior',
                'value' => 0.15,
                'description' => 'Weight for similarity to previously viewed/favorited listings (0.0 to 1.0)',
            ],
            [
                'key' => 'weight_recency',
                'value' => 0.10,
                'description' => 'Weight boost for newer listings (0.0 to 1.0)',
            ],
        ];

        foreach ($configs as $config) {
            \App\Models\RecommendationConfig::updateOrCreate(
                ['key' => $config['key']],
                $config
            );
        }
    }
}
