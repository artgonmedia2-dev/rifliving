<?php

/**
 * Configuration des plans d'abonnement Rifliving
 * 
 * listings/leads = -1 signifie illimité
 */
return [
    'proprietaire' => [
        'gratuit' => [
            'label'    => 'Gratuit',
            'listings' => 1,
            'price'    => 0,
            'period'   => null,
            'features' => [
                '1 annonce active',
                'Visibilité standard',
                'Support email',
            ],
        ],
        'premium' => [
            'label'    => 'Premium',
            'listings' => -1, // illimité
            'price'    => 199,
            'period'   => 'month',
            'features' => [
                'Annonces illimitées',
                'Visibilité prioritaire',
                'Support prioritaire',
                'Statistiques avancées',
                'Badge Premium ✦',
            ],
        ],
    ],

    'semsar' => [
        'gratuit' => [
            'label'    => 'Gratuit',
            'leads'    => 3,
            'badge'    => false,
            'price'    => 0,
            'period'   => null,
            'features' => [
                '3 leads / mois',
                'Profil basique',
                'Support email',
            ],
        ],
        'pro' => [
            'label'    => 'Pro',
            'leads'    => -1, // illimité
            'badge'    => true,
            'price'    => 299,
            'period'   => 'month',
            'features' => [
                'Leads illimités',
                'Badge Pro vérifié ✓',
                'Apparition en priorité',
                'Statistiques détaillées',
                'Support dédié WhatsApp',
            ],
        ],
    ],

    'currency' => 'DH',
];
