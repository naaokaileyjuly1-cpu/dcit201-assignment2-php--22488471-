//Okantey Naa Okailey - 22488471 Q3-Polymorphism
<?php

declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public function __construct(
        public readonly string $bankName,
    ) {
        if (trim($this->bankName) === '') {
            throw new InvalidArgumentException('Bank name cannot be empty.');
        }
    }

    public function getName(): string
    {
        return sprintf('Bank Transfer (%s)', $this->bankName);
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}
