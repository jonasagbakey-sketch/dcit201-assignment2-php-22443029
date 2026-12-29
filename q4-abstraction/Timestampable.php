<?php
declare(strict_types=1);

// Name: Agbakey Jonas | Student ID: 22443029 | Question: 4 (Abstraction)

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}
