<?php
declare(strict_types=1);

// Name: Agbakey Jonas | Student ID: 22443029 | Question: 3 (Polymorphism)

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
