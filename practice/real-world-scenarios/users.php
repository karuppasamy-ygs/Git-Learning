<?php

declare(strict_types=1);

function getAllUsers(): array
{
    return [
        ['id' => 1, 'name' => 'Alice', 'role' => 'admin', 'active' => true],
        ['id' => 2, 'name' => 'Bob', 'role' => 'customer', 'active' => true],
        ['id' => 3, 'name' => 'Charlie', 'role' => 'customer', 'active' => false],
    ];
}

function findUserById(int $id): ?array
{
    foreach (getAllUsers() as $user) {
        if ($user['id'] === $id) {
            return $user;
        }
    }

    return null;
}
