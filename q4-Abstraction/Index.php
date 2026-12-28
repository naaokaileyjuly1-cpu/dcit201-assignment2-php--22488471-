//Okantey Naa Okailey - 22488471 Q4-Abstraction
<?php

declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['student' => 'Ama Mensah', 'id' => '10987654', 'score' => 88.5],
    ['student' => 'Kwame Boateng', 'id' => '10987655', 'score' => 74.0],
    ['student' => 'Efua Adjei', 'id' => '10987656', 'score' => 92.0],
];

$date = '2026-12-28';
$title = 'Lab 1 Scores';

$csv = new CsvExporter($title, $date);
$md = new MarkdownExporter($title, $date);

echo "=== CSV OUTPUT ===\n";
echo $csv->export($rows) . "\n";

echo "=== MARKDOWN OUTPUT ===\n";
echo $md->export($rows) . "\n";

$csvPath = saveReport($csv, $rows, 'lab1-scores');
$mdPath = saveReport($md, $rows, 'lab1-scores');

echo "Saved CSV: {$csvPath}\n";
echo "Saved Markdown: {$mdPath}\n";

// Verify ReportExporter cannot be instantiated directly
try {
    new ReportExporter($title, $date);// This should throw an error since ReportExporter is abstract
} catch (Error $e) {
    echo 'Instantiation error: ' . $e->getMessage() . "\n";
}
