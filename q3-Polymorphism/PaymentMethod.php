//Okantey Naa Okailey - 22488471 Q3-Polymorphism
<?php

declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
