<?php

declare(strict_types=1);

return [
    'app_name' => 'ShopPractice',
    'app_env' => 'local',
    'version' => '1.0.0',
    'currency' => 'USD',
    'tax_rate' => 0.08,
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'database' => 'shop_practice',
        'username' => 'dev_user',
    ],
    'features' => [
        'discounts_enabled' => true,
        'guest_checkout' => false,
    ],
];
