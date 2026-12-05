<?php

require_once __DIR__ . '/helpers.php';

class OrderService
{
    private array $orders = [
        1 => ['id' => 1, 'customer' => 'Asha', 'total' => 120.50, 'status' => 'pending'],
        2 => ['id' => 2, 'customer' => 'Ravi', 'total' => 80.00, 'status' => 'paid'],
        3 => ['id' => 3, 'customer' => 'Meera', 'total' => 45.25, 'status' => 'shipped'],
    ];

    public function getOrder(int $id): ?array
    {
        return $this->orders[$id] ?? null;
    }

    public function getAllOrders(): array
    {
        return array_values($this->orders);
    }

    public function updateStatus(int $id, string $status): bool
    {
        if (!isset($this->orders[$id]) || !isValidStatus($status)) {
            return false;
        }
        $this->orders[$id]['status'] = $status;
        return true;
    }
}
