<?php
declare(strict_types=1);

// Name: Agbakey Jonas | Student ID: 22443029 | Question: 3 (Polymorphism)

require_once __DIR__ . '/PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash Payment';
    }

    public function getFee(float $amount): float
    {
        return 0.00;
    }
}
