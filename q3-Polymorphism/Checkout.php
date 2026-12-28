//Okantey Naa Okailey - 22488471 Q3-Polymorphism
<?php

declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = round($amount + $fee, 2);

    return sprintf(
        'Method: %s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f',
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}
