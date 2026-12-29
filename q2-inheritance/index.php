<?php
declare(strict_types=1);

// Name: Agbakey Jonas | Student ID: 22443029 | Question: 2 (Inheritance)

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo "=== Question 2: Inheritance (Campus Shop Products) ===" . PHP_EOL . PHP_EOL;

$today = '2026-12-28';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Ideal Milk 170g', 18.50, 'FD-002', '2026-10-01');
$kettle = new ElectronicItem('Electric Kettle 1.7L', 250.00, 'EL-101', 12);
$phone = new SmartPhone('Galaxy A15', 1800.00, 'SP-201', 24, 128);

echo $rice->getSummary() . PHP_EOL;
echo $milk->getSummary() . PHP_EOL;
echo $kettle->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo PHP_EOL . "--- Expiry Checks (Today: {$today}) ---" . PHP_EOL;
echo "Jasmine Rice expired? " . ($rice->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
echo "Ideal Milk expired? " . ($milk->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;

echo PHP_EOL . "--- Discount Check ---" . PHP_EOL;
$phone->applyDiscount(15);
echo "Galaxy A15 after 15% discount: " . $phone->getSummary() . PHP_EOL;

echo PHP_EOL . "--- Inheritance Hierarchy Checks ---" . PHP_EOL;
echo "SmartPhone instanceof ElectronicItem: " . ($phone instanceof ElectronicItem ? 'true' : 'false') . PHP_EOL;
echo "SmartPhone instanceof Product: " . ($phone instanceof Product ? 'true' : 'false') . PHP_EOL;
echo "Parent of SmartPhone: " . get_parent_class(SmartPhone::class) . PHP_EOL;
echo "Parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . PHP_EOL;
