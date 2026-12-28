//Okantey Naa Okailey - 22488471 Q3-Polymorphism
<?php

declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public readonly string $last4;

    public function __construct(string $cardNumber)
    {
        $digits = preg_replace('/\D/', '', $cardNumber) ?? '';
        if (strlen($digits) < 4) {
            throw new InvalidArgumentException('Card number must contain at least 4 digits.');
        }

        $this->last4 = substr($digits, -4);
    }

    public function getName(): string
    {
        return sprintf('Card ending in %s', $this->last4);
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}
