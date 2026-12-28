<?php

declare(strict_types=1);

// Name: Your Name | Student ID: 12345678 | Question: Q4

interface Exportable
{
  public function export(array $rows): string;
  public function getFileExtension(): string;
}

trait Timestampable
{
  public function stamp(string $date): string
  {
    return "Generated on {$date}";
  }
}

abstract class ReportExporter implements Exportable
{
  use Timestampable;

  public function __construct(
    protected string $title,
    protected string $date
  ) {}

  abstract protected function formatHeader(array $columns): string;
  abstract protected function formatRow(array $row): string;

  protected function formatFooter(int $count): string
  {
    return "Records: {$count} | " . $this->stamp($this->date);
  }

  final public function export(array $rows): string
  {
    $lines = [];
    if ($rows !== []) {
      $lines[] = $this->formatHeader(array_keys($rows[0]));
      foreach ($rows as $row) {
        $lines[] = $this->formatRow($row);
      }
    }
    $lines[] = $this->formatFooter(count($rows));
    return implode("\n", $lines);
  }
}

class CsvExporter extends ReportExporter
{
  public function getFileExtension(): string
  {
    return 'csv';
  }

  protected function formatHeader(array $columns): string
  {
    return implode(',', $columns);
  }

  protected function formatRow(array $row): string
  {
    return implode(',', array_values($row));
  }
}

class MarkdownExporter extends ReportExporter
{
  public function getFileExtension(): string
  {
    return 'md';
  }

  protected function formatHeader(array $columns): string
  {
    $header = '| ' . implode(' | ', $columns) . ' |';
    $divider = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
    return "# {$this->title}\n\n{$header}\n{$divider}";
  }

  protected function formatRow(array $row): string
  {
    return '| ' . implode(' | ', array_values($row)) . ' |';
  }

  protected function formatFooter(int $count): string
  {
    return "\n" . parent::formatFooter($count);
  }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
  $dir = __DIR__ . '/output';
  if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
  }
  $path = $dir . '/' . $basename . '.' . $e->getFileExtension();
  file_put_contents($path, $e->export($rows) . "\n");
  return $path;
}

$rows = [
  ['student' => 'Ama', 'score' => 88],
  ['student' => 'Kwame', 'score' => 76],
  ['student' => 'Esi', 'score' => 92],
];

$csv = new CsvExporter('Lab 1 Scores', '2026-12-25');
$md = new MarkdownExporter('Lab 1 Scores', '2026-12-25');

echo $csv->export($rows) . "\n\n";
echo $md->export($rows) . "\n\n";

echo "Saved CSV: " . saveReport($csv, $rows, 'lab1') . "\n";
echo "Saved MD:  " . saveReport($md, $rows, 'lab1') . "\n";

try {
  /** @phpstan-ignore-next-line */
  new ReportExporter('Test', '2026-12-25');
} catch (Error $e) {
  echo "Cannot instantiate ReportExporter: {$e->getMessage()}\n";
}
