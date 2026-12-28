//Okantey Naa Okailey - 22488471 Q4-Abstraction
<?php

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

/** @param array<int, array<string, mixed>> $rows */
function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDir = __DIR__ . '/output';

    if (!is_dir($outputDir) && !mkdir($outputDir, 0775, true) && !is_dir($outputDir)) {
        throw new RuntimeException('Failed to create output directory.');
    }

    $safeBasename = basename($basename);
    $extension = ltrim($e->getFileExtension(), '.');
    $path = $outputDir . '/' . $safeBasename . '.' . $extension;

    $content = $e->export($rows);
    if (file_put_contents($path, $content) === false) {
        throw new RuntimeException("Failed to write report to {$path}.");
    }

    return $path;
}
