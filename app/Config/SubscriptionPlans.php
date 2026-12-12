<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class SubscriptionPlans extends BaseConfig
{
    public int $trialDays = 14;

    public array $plans = [
        'starter' => [
            'name' => 'Starter',
            'monthly' => 699,
            'annual' => 6990,
            'user_limits' => ['admin' => 1, 'editor' => 3, 'viewer' => 5],
            'summary' => 'For small contractors moving their day-to-day work into one workspace.',
            'features' => ['Project and cost tracking', 'Core purchasing and stock workflows', 'Standard reports'],
        ],
        'growth' => [
            'name' => 'Growth',
            'monthly' => 1599,
            'annual' => 15990,
            'user_limits' => ['admin' => 1, 'editor' => 5, 'viewer' => 8],
            'summary' => 'For teams coordinating several active projects and office workflows.',
            'features' => ['Everything in Starter', 'Tenant-branded reports', 'Expanded dashboard analytics'],
            'popular' => true,
        ],
        'business' => [
            'name' => 'Business',
            'monthly' => 2999,
            'annual' => 29990,
            'user_limits' => ['admin' => 1, 'editor' => 7, 'viewer' => 15],
            'summary' => 'For established contractors that need additional rollout and support.',
            'features' => ['Everything in Growth', 'Priority support', 'Guided onboarding'],
        ],
    ];
}
