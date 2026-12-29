<?php
declare(strict_types=1);

// Name: Agbakey Jonas | Student ID: 22443029 | Question: 4 (Abstraction)

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
