<?php
declare(strict_types=1);

// Name: Agbakey Jonas | Student ID: 22443029 | Question: 3 (Polymorphism)

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Method: %s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}

echo "=== Question 3: Polymorphism (Checkout Payment Methods) ===" . PHP_EOL . PHP_EOL;

$amount = 200.00;
$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111 2222 3333 4444'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}

echo sprintf("%sTotal of all fees: GHS %.2f%s", PHP_EOL, $totalFees, PHP_EOL);

echo PHP_EOL . "--- Validation Test ---" . PHP_EOL;
try {
    $invalid = new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo "Invalid MobileMoney rejected: " . $e->getMessage() . PHP_EOL;
}
