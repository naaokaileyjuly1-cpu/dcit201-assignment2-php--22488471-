//Okantey Naa OKailey - 22488471 Q2-Inheritance
<?php

declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate,
    ) {
        $date = DateTimeImmutable::createFromFormat('Y-m-d', $this->expiryDate);
        if ($date === false || $date->format('Y-m-d') !== $this->expiryDate) {
            throw new InvalidArgumentException('Expiry date must be in Y-m-d format.');
        }

        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        $todayDate = DateTimeImmutable::createFromFormat('Y-m-d', $today);
        if ($todayDate === false || $todayDate->format('Y-m-d') !== $today) {
            throw new InvalidArgumentException('Today date must be in Y-m-d format.');
        }

        return $todayDate->format('Y-m-d') > $this->expiryDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . sprintf(' | Expires: %s', $this->expiryDate);
    }
}
