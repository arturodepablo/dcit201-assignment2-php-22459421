<?php

declare(strict_types=1);

// Name: Your Name | Student ID: 12345678 | Question: Q2

class Product
{
  public function __construct(
    protected string $name,
    protected float $price,
    private string $sku
  ) {}

  final public function getSku(): string
  {
    return $this->sku;
  }

  final public function getPrice(): float
  {
    return $this->price;
  }

  final public function getSummary(): string
  {
    return sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price);
  }

  public function applyDiscount(float $percent): void
  {
    $this->price = $this->price * (1 - ($percent / 100));
  }
}

class FoodItem extends Product
{
  public function __construct(
    string $name,
    float $price,
    string $sku,
    private string $expiryDate
  ) {
    parent::__construct($name, $price, $sku);
  }

  public function isExpired(string $today): bool
  {
    return $today > $this->expiryDate;
  }

  public function getFoodSummary(): string
  {
    return parent::getSummary() . " | Expires: {$this->expiryDate}";
  }
}

class ElectronicItem extends Product
{
  public function __construct(
    string $name,
    float $price,
    string $sku,
    protected int $warrantyMonths
  ) {
    parent::__construct($name, $price, $sku);
  }

  public function getWarrantySummary(): string
  {
    return parent::getSummary() . " | Warranty: {$this->warrantyMonths} months";
  }
}

class SmartPhone extends ElectronicItem
{
  public function __construct(
    string $name,
    float $price,
    string $sku,
    int $warrantyMonths,
    private int $storageGb
  ) {
    parent::__construct($name, $price, $sku, $warrantyMonths);
  }

  public function getPhoneSummary(): string
  {
    return parent::getWarrantySummary() . " | Storage: {$this->storageGb}GB";
  }
}

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2025-01-01');
$milk = new FoodItem('Fresh Milk 1L', 25.00, 'FD-002', '2027-06-01');
$cable = new ElectronicItem('USB-C Hub', 180.00, 'EL-010', 12);
$phone = new SmartPhone('Galaxy A55', 4500.00, 'SP-100', 24, 256);

echo $rice->getFoodSummary() . "\n";
echo $milk->getFoodSummary() . "\n";
echo $cable->getWarrantySummary() . "\n";
echo $phone->getPhoneSummary() . "\n";

$today = '2026-12-25';
var_dump($rice->isExpired($today)); // true
var_dump($milk->isExpired($today)); // false

$phone->applyDiscount(10);
echo "After 10% discount: " . $phone->getPhoneSummary() . "\n";

var_dump($phone instanceof Product); // true
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
