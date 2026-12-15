<?php

declare(strict_types=1);

function getAllProducts(): array
{
    return [
        ['id' => 101, 'name' => 'Mechanical Keyboard', 'price' => 89.99, 'stock' => 15],
        ['id' => 102, 'name' => 'USB-C Hub', 'price' => 34.50, 'stock' => 40],
        ['id' => 103, 'name' => '27-inch Monitor', 'price' => 299.00, 'stock' => 8],
    ];
}

function findProductById(int $id): ?array
{
    foreach (getAllProducts() as $product) {
        if ($product['id'] === $id) {
            return $product;
        }
    }

    return null;
}
