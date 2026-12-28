//Okantey Naa OKailey - 22488471 Q1-Encapsulation
<?php

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('10987654', '  Ama Mensah  ');
echo "Student: {$record->getName()} (ID: {$record->studentId})\n";

// Valid scores
var_dump($record->addScore('DCIT 201', 84.5)); // true
var_dump($record->addScore('DCIT 203', 72.0)); // true
var_dump($record->addScore('MATH 205', 61.0)); // true

// Rejected scores (return false)
var_dump($record->addScore('DCIT 205', 105.0)); // false (> 100)
var_dump($record->addScore('DCIT 201', 90.0));  // false (duplicate)
var_dump($record->addScore('dcit201', 80.0));   // false (bad format)

echo 'Courses: ' . $record->getCourseCount() . "\n";
echo 'Average: ' . $record->getAverage() . "\n";
echo 'DCIT 201 Grade: ' . $record->getGrade('DCIT 201') . "\n";
echo 'DCIT 203 Grade: ' . $record->getGrade('DCIT 203') . "\n";
echo 'STAT 201 Grade: ' . $record->getGrade('STAT 201') . "\n";

// 1. Empty name rejected
try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Name error: ' . $e->getMessage() . "\n";
}

// 2. $scores cannot be accessed from outside
try {
    $scores = $record->scores; // This will throw an error because $scores is private
} catch (Error $e) {
    echo 'Scores access error: ' . $e->getMessage() . "\n";
}

// 3. $studentId cannot be changed
try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo 'Student ID mutation error: ' . $e->getMessage() . "\n";
}
