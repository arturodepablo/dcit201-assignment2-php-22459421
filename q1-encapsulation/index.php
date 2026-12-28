<?php

declare(strict_types=1);

// Name: Your Name | Student ID: 12345678 | Question: Q1

class StudentRecord
{
  private array $scores = [];

  public function __construct(
    public readonly string $studentId,
    private string $name
  ) {
    if (!preg_match('/^\d{8}$/', $studentId)) {
      throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
    }
    $this->setName($name);
  }

  public function setName(string $name): void
  {
    $trimmed = trim($name);
    if ($trimmed === '') {
      throw new InvalidArgumentException('Name cannot be empty.');
    }
    $this->name = $trimmed;
  }

  public function getName(): string
  {
    return $this->name;
  }

  public function addScore(string $courseCode, float $score): bool
  {
    if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) {
      return false;
    }
    if ($score < 0 || $score > 100) {
      return false;
    }
    if (array_key_exists($courseCode, $this->scores)) {
      return false;
    }

    $this->scores[$courseCode] = $score;
    return true;
  }

  public function getScore(string $courseCode): ?float
  {
    return $this->scores[$courseCode] ?? null;
  }

  public function getCourseCount(): int
  {
    return count($this->scores);
  }

  public function getAverage(): float
  {
    if ($this->scores === []) {
      return 0.0;
    }
    return round(array_sum($this->scores) / count($this->scores), 2);
  }

  public function getGrade(string $courseCode): string
  {
    if (!array_key_exists($courseCode, $this->scores)) {
      return 'N/A';
    }

    $bucket = (int) floor($this->scores[$courseCode]);
    return match (true) {
      $bucket >= 80 => 'A',
      $bucket >= 75 => 'B+',
      $bucket >= 70 => 'B',
      $bucket >= 65 => 'C+',
      $bucket >= 60 => 'C',
      $bucket >= 55 => 'D+',
      $bucket >= 50 => 'D',
      $bucket >= 45 => 'E',
      default => 'F',
    };
  }
}

$record = new StudentRecord('10987654', '  Ama Mensah  ');
echo "Student: {$record->getName()} ({$record->studentId})\n";

var_dump($record->addScore('DCIT 201', 84.5)); // true
var_dump($record->addScore('DCIT 203', 72.0)); // true
var_dump($record->addScore('DCIT 201', 105));  // false (above 100 & duplicate)
var_dump($record->addScore('DCIT 201', 90));   // false (duplicate)
var_dump($record->addScore('dcit201', 80));    // false (bad format)

echo "Courses: {$record->getCourseCount()}, Average: {$record->getAverage()}\n";
echo "DCIT 201 Grade: {$record->getGrade('DCIT 201')}\n";
echo "MATH 223 Grade: {$record->getGrade('MATH 223')}\n";

try {
  $record->setName('   ');
} catch (InvalidArgumentException $e) {
  echo "Empty name rejected: {$e->getMessage()}\n";
}

try {
  /** @phpstan-ignore-next-line */
  $scores = $record->scores;
} catch (Error $e) {
  echo "Private \$scores blocked: {$e->getMessage()}\n";
}

try {
  /** @phpstan-ignore-next-line */
  $record->studentId = '99999999';
} catch (Error $e) {
  echo "Readonly \$studentId blocked: {$e->getMessage()}\n";
}
