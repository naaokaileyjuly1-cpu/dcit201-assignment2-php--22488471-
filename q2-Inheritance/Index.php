//Okantey Naa Okailey - 22488471 Q2-Inheritance
<?php

declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-28';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-15');
$milk = new FoodItem('Fresh Milk 1L', 28.50, 'FD-002', '2026-10-01');
$lamp = new ElectronicItem('Desk LED Lamp', 210.00, 'EL-010', 12);
$phone = new SmartPhone('Campus Phone X', 3400.00, 'SP-101', 24, 256);

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $lamp->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

echo 'Rice expired on ' . $today . ': ' . ($rice->isExpired($today) ? 'yes' : 'no') . "\n";
echo 'Milk expired on ' . $today . ': ' . ($milk->isExpired($today) ? 'yes' : 'no') . "\n\n";

// Apply discount to SmartPhone and reprint summary
$phone->applyDiscount(10);
echo 'After 10% discount: ' . $phone->getSummary() . "\n\n";

// Inheritance checks
var_dump($phone instanceof SmartPhone);     // true
var_dump($phone instanceof ElectronicItem); // true
var_dump($phone instanceof Product);        // true

echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . "\n";
echo 'Parent of Product: ' . var_export(get_parent_class(Product::class), true) . "\n";
