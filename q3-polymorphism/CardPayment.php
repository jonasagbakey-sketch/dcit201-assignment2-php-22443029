<?php
declare(strict_types=1);

// Name: Agbakey Jonas | Student ID: 22443029 | Question: 3 (Polymorphism)

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $last4;

    public function __construct(string $cardNumber)
    {
        $digits = preg_replace('/\D/', '', $cardNumber) ?? '';
        $this->last4 = substr($digits, -4);
    }

    public function getName(): string
    {
        return "Card Payment (**** {$this->last4})";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}
