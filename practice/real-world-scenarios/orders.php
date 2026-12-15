<?php

declare(strict_types=1);

require_once __DIR__ . '/users.php';
require_once __DIR__ . '/products.php';

function calculateOrderTotal(array $items, float $taxRate): float
{
    $subtotal = 0.0;

    foreach ($items as $item) {
        $product = findProductById($item['product_id']);
        if ($product !== null) {
            $subtotal += $product['price'] * $item['quantity'];
        }
    }

    return round($subtotal * (1 + $taxRate), 2);
}

function createOrder(int $userId, array $items, float $taxRate): array
{
    $user = findUserById($userId);
    if ($user === null || !$user['active']) {
        return ['status' => 'error', 'message' => 'Invalid or inactive user'];
    }

    return [
        'status' => 'created',
        'user' => $user['name'],
        'total' => calculateOrderTotal($items, $taxRate),
    ];
}
