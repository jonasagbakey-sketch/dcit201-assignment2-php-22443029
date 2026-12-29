<?php
declare(strict_types=1);

// Name: Agbakey Jonas | Student ID: 22443029 | Question: 1 (Encapsulation)

require_once __DIR__ . '/StudentRecord.php';

echo "=== Question 1: Encapsulation (StudentRecord) ===" . PHP_EOL . PHP_EOL;

$record = new StudentRecord('10987654', '  Agbakey Jonas  ');
echo "Created record for: {$record->getName()} (ID: {$record->studentId})" . PHP_EOL;

// Valid scores
echo "Adding DCIT 201 (85): " . ($record->addScore('DCIT 201', 85) ? 'Added' : 'Rejected') . PHP_EOL;
echo "Adding DCIT 203 (76): " . ($record->addScore('DCIT 203', 76) ? 'Added' : 'Rejected') . PHP_EOL;
echo "Adding MATH 223 (68): " . ($record->addScore('MATH 223', 68) ? 'Added' : 'Rejected') . PHP_EOL;
echo "Adding STAT 221 (42): " . ($record->addScore('STAT 221', 42) ? 'Added' : 'Rejected') . PHP_EOL;

// Rejected scores
echo "Adding score > 100 (DCIT 205, 105): " . ($record->addScore('DCIT 205', 105) ? 'Added' : 'Rejected') . PHP_EOL;
echo "Adding duplicate course (DCIT 201, 90): " . ($record->addScore('DCIT 201', 90) ? 'Added' : 'Rejected') . PHP_EOL;
echo "Adding bad course code (dcit201, 80): " . ($record->addScore('dcit201', 80) ? 'Added' : 'Rejected') . PHP_EOL;

echo PHP_EOL;
echo "Course count: " . $record->getCourseCount() . PHP_EOL;
echo "Average score: " . $record->getAverage() . PHP_EOL;
echo "Grade for DCIT 201: " . $record->getGrade('DCIT 201') . PHP_EOL;
echo "Grade for DCIT 203: " . $record->getGrade('DCIT 203') . PHP_EOL;
echo "Grade for MATH 223: " . $record->getGrade('MATH 223') . PHP_EOL;
echo "Grade for STAT 221: " . $record->getGrade('STAT 221') . PHP_EOL;
echo "Grade for DCIT 299 (not added): " . $record->getGrade('DCIT 299') . PHP_EOL;

echo PHP_EOL . "--- Error / Restriction Tests ---" . PHP_EOL;

// 1. Empty name rejected
try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . PHP_EOL;
}

// 2. Invalid student ID rejected
try {
    $bad = new StudentRecord('1234', 'Test Student');
} catch (InvalidArgumentException $e) {
    echo "Invalid ID rejected: " . $e->getMessage() . PHP_EOL;
}

// 3. Cannot access private $scores from outside
try {
    $s = $record->scores;
} catch (Error $e) {
    echo "Private \$scores access blocked: " . $e->getMessage() . PHP_EOL;
}

// 4. Cannot modify readonly $studentId
try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo "Readonly \$studentId modification blocked: " . $e->getMessage() . PHP_EOL;
}
