//Okantey Naa Okailey - 22488471 Q3-Polymorphism
<?php

declare(strict_types=1);

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$amount = 200.00;

/** @var PaymentMethod[] $methods */
$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4532-0199-8812-4829'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo sprintf("Total fees: GHS %.2f\n", $totalFees);

// Reject invalid mobile money number
try {
    new MobileMoney(Network::Telecel, '241234567');
} catch (InvalidArgumentException $e) {
    echo 'Invalid mobile money rejected: ' . $e->getMessage() . "\n";
}
