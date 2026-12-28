//Okantey Naa Okailey - 22488471 Q4-Abstraction
<?php

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return $this->encodeCsvRow($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->encodeCsvRow(array_values($row));
    }

    protected function formatFooter(int $count): string
    {
        return $this->encodeCsvRow([
            'Records',
            (string) $count,
            $this->stamp($this->date),
        ]);
    }

    /** @param array<int, mixed> $fields */
    private function encodeCsvRow(array $fields): string
    {
        $stream = fopen('php://temp', 'r+');
        if ($stream === false) {
            throw new RuntimeException('Unable to open temporary memory stream.');
        }

        fputcsv($stream, array_map(static fn(mixed $v): string => (string) $v, $fields));
        rewind($stream);
        $line = stream_get_contents($stream);
        fclose($stream);

        return rtrim($line === false ? '' : $line, "\r\n");
    }
}
