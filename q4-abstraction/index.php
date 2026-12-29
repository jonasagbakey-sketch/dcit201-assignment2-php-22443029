<?php
declare(strict_types=1);

// Name: Agbakey Jonas | Student ID: 22443029 | Question: 4 (Abstraction)

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDir = __DIR__ . '/output';
    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0777, true);
    }

    $filePath = $outputDir . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($filePath, $e->export($rows));

    return $filePath;
}

echo "=== Question 4: Abstraction (Report Exporters) ===" . PHP_EOL . PHP_EOL;

$rows = [
    ['StudentID' => '10987654', 'Name' => 'Agbakey Jonas', 'Course' => 'DCIT 201', 'Score' => 88],
    ['StudentID' => '10987655', 'Name' => 'Ama Mensah', 'Course' => 'DCIT 201', 'Score' => 76],
    ['StudentID' => '10987656', 'Name' => 'Kofi Boateng', 'Course' => 'DCIT 201', 'Score' => 92],
];

$csvExporter = new CsvExporter('DCIT 201 Lab Scores', '2026-12-28');
$mdExporter = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-28');

echo "--- CSV Output ---" . PHP_EOL;
echo $csvExporter->export($rows) . PHP_EOL;

echo "--- Markdown Output ---" . PHP_EOL;
echo $mdExporter->export($rows) . PHP_EOL;

$csvPath = saveReport($csvExporter, $rows, 'lab_scores');
$mdPath = saveReport($mdExporter, $rows, 'lab_scores');

echo "Saved CSV report to: {$csvPath}" . PHP_EOL;
echo "Saved Markdown report to: {$mdPath}" . PHP_EOL;

echo PHP_EOL . "--- Abstract Instantiation Test ---" . PHP_EOL;
try {
    $abstract = new ReportExporter('Test', '2026-12-28');
} catch (Error $e) {
    echo "Cannot instantiate ReportExporter: " . $e->getMessage() . PHP_EOL;
}
