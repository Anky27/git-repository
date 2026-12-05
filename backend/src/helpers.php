<?php

function formatPrice(float $amount): string
{
    return '$' . number_format($amount, 2);
}

function isValidStatus(string $status): bool
{
    return in_array($status, ['pending', 'paid', 'shipped', 'cancelled'], true);
}
