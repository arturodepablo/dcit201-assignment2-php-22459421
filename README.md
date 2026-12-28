# DCIT 201 Assignment 2 — Object-Oriented Programming in PHP

- **Full Name:** Paul Arthur
- **Student ID:** 22459421
- **Repository:** https://github.com/arturodepablo/dcit201-assignment2-php-22459421

## How to Run Each Question

1. Open a terminal (PowerShell, Command Prompt, or Git Bash) in the root folder of this repository.
2. Run each file with PHP:

```bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Outputs

### Question 1 (`q1-encapsulation/index.php`)
```text
Student: Ama Mensah (10987654)
bool(true)
bool(true)
bool(false)
bool(false)
bool(false)
Courses: 2, Average: 78.25
DCIT 201 Grade: A
MATH 223 Grade: N/A
Empty name rejected: Name cannot be empty.
Private $scores blocked: Cannot access private property StudentRecord::$scores
Readonly $studentId blocked: Cannot modify readonly property StudentRecord::$studentId
```

### Question 2 (`q2-inheritance/index.php`)
```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2025-01-01
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2027-06-01
USB-C Hub (EL-010) - GHS 180.00 | Warranty: 12 months
Galaxy A55 (SP-100) - GHS 4500.00 | Warranty: 24 months | Storage: 256GB
bool(true)
bool(false)
After 10% discount: Galaxy A55 (SP-100) - GHS 4050.00 | Warranty: 24 months | Storage: 256GB
bool(true)
Parent of SmartPhone: ElectronicItem
```

### Question 3 (`q3-polymorphism/index.php`)
```text
Mobile Money (MTN - 0241234567) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Card ending in 4242 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid phone rejected: Phone must be 10 digits starting with 0.
```

### Question 4 (`q4-abstraction/index.php`)
```text
student,score
Ama,88
Kwame,76
Esi,92
Records: 3 | Generated on 2026-12-25

# Lab 1 Scores

| student | score |
| --- | --- |
| Ama | 88 |
| Kwame | 76 |
| Esi | 92 |

Records: 3 | Generated on 2026-12-25

Saved CSV: C:\Users\pp\Desktop\B n B\Level200\1st Sem\DCIT201\Assignment\dcit201-assignment2-php-22459421\q4-abstraction/output/lab1.csv
Saved MD:  C:\Users\pp\Desktop\B n B\Level200\1st Sem\DCIT201\Assignment\dcit201-assignment2-php-22459421\q4-abstraction/output/lab1.md
Cannot instantiate ReportExporter: Cannot instantiate abstract class ReportExporter
```

## Answers (Q1–Q4)

### Question 1 — Encapsulation
- Making properties `private` stops outside code from changing data directly or entering wrong values.
- All checks happen inside the class methods, so bad inputs are rejected right away instead of breaking the object's data.

### Question 2 — Inheritance
- Putting shared properties and methods inside `Product` means `FoodItem`, `ElectronicItem`, and `SmartPhone` can reuse them without repeating code.
- If a child class tries to override a `final` method like `getSku()`, PHP stops it with a fatal error (`Cannot override final method Product::getSku()`).

### Question 3 — Polymorphism
- Every payment class implements the same `PaymentMethod` interface, so the checkout loop can run all of them the exact same way.
- To add a new payment method later, I only need to create a new class that implements the interface—I don't have to change the existing checkout code.

### Question 4 — Abstraction
- The abstract `ReportExporter` class holds the shared steps for exporting reports and forces every child class to write its own format (like CSV or Markdown).
- This keeps the common file-saving logic separate from the formatting details and puts all saved files neatly inside `q4-abstraction/output/`.

## AI Usage Disclosure

I used an AI assistant to help clarify OOP concepts, troubleshoot terminal and Git commands, and organize the structure of this `README.md`. All PHP code, terminal outputs, and final repository verification were run, reviewed, and submitted by me.