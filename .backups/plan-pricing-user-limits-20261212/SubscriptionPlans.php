<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class SubscriptionPlans extends BaseConfig
{
    public int $trialDays = 14;

    public array $plans = [
        'starter' => [
            'name' => 'Starter',
            'monthly' => 1499,
            'annual' => 14990,
            'summary' => 'For small contractors moving their day-to-day work into one workspace.',
            'features' => ['Project and cost tracking', 'Core purchasing and stock workflows', 'Standard reports'],
        ],
        'growth' => [
            'name' => 'Growth',
            'monthly' => 3499,
            'annual' => 34990,
            'summary' => 'For teams coordinating several active projects and office workflows.',
            'features' => ['Everything in Starter', 'Tenant-branded reports', 'Expanded dashboard analytics'],
            'popular' => true,
        ],
        'business' => [
            'name' => 'Business',
            'monthly' => 6999,
            'annual' => 69990,
            'summary' => 'For established contractors that need additional rollout and support.',
            'features' => ['Everything in Growth', 'Priority support', 'Guided onboarding'],
        ],
    ];
}
