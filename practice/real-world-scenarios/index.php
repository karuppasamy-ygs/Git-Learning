<?php

declare(strict_types=1);

$config = require __DIR__ . '/config.php';
require_once __DIR__ . '/orders.php';

$order = createOrder(
    2,
    [
        ['product_id' => 101, 'quantity' => 1],
        ['product_id' => 102, 'quantity' => 2],
    ],
    $config['tax_rate']
);

echo sprintf(
    "[%s v%s] Order status: %s\n",
    $config['app_name'],
    $config['version'],
    $order['status']
);
