<?php
declare(strict_types=1);

// Name: Agbakey Jonas | Student ID: 22443029 | Question: 4 (Abstraction)

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $heading = "# {$this->title}";
        $headerRow = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return implode(PHP_EOL, [$heading, '', $headerRow, $separator]);
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return PHP_EOL . '_' . parent::formatFooter($count) . '_';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
