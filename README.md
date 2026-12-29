# DCIT 201 Assignment 2 – Object-Oriented Programming Principles in PHP

- **Full Name:** Agbakey Jonas
- **Student ID:** `22443029`
- **Public Repository:** `https://github.com/jonasagbakey-sketch/dcit201-assignment2-php-22443029`

---

## How to Run Each Question

Make sure PHP 8.1+ is installed, then run each folder's `index.php` from the command line:

```bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

---

## Program Outputs

### Question 1: Encapsulation (`php q1-encapsulation/index.php`)
```text
=== Question 1: Encapsulation (StudentRecord) ===

Created record for: Agbakey Jonas (ID: 10987654)
Adding DCIT 201 (85): Added
Adding DCIT 203 (76): Added
Adding MATH 223 (68): Added
Adding STAT 221 (42): Added
Adding score > 100 (DCIT 205, 105): Rejected
Adding duplicate course (DCIT 201, 90): Rejected
Adding bad course code (dcit201, 80): Rejected

Course count: 4
Average score: 67.75
Grade for DCIT 201: A
Grade for DCIT 203: B+
Grade for MATH 223: C+
Grade for STAT 221: F
Grade for DCIT 299 (not added): N/A

--- Error / Restriction Tests ---
Empty name rejected: Student name cannot be empty.
Invalid ID rejected: Student ID must be exactly 8 digits. Got: '1234'
Private $scores access blocked: Cannot access private property StudentRecord::$scores
Readonly $studentId modification blocked: Cannot modify readonly property StudentRecord::$studentId
```

### Question 2: Inheritance (`php q2-inheritance/index.php`)
```text
=== Question 2: Inheritance (Campus Shop Products) ===

Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Ideal Milk 170g (FD-002) - GHS 18.50 | Expires: 2026-10-01
Electric Kettle 1.7L (EL-101) - GHS 250.00 | Warranty: 12 months
Galaxy A15 (SP-201) - GHS 1800.00 | Warranty: 24 months | Storage: 128GB

--- Expiry Checks (Today: 2026-12-28) ---
Jasmine Rice expired? No
Ideal Milk expired? Yes

--- Discount Check ---
Galaxy A15 after 15% discount: Galaxy A15 (SP-201) - GHS 1530.00 | Warranty: 24 months | Storage: 128GB

--- Inheritance Hierarchy Checks ---
SmartPhone instanceof ElectronicItem: true
SmartPhone instanceof Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Question 3: Polymorphism (`php q3-polymorphism/index.php`)
```text
=== Question 3: Polymorphism (Checkout Payment Methods) ===

Method: Mobile Money (MTN - 0241234567) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Method: Card Payment (**** 4444) | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Method: Cash Payment | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Method: Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

--- Validation Test ---
Invalid MobileMoney rejected: Invalid mobile money number '12345'. Must be 10 digits starting with 0.
```

### Question 4: Abstraction (`php q4-abstraction/index.php`)
```text
=== Question 4: Abstraction (Report Exporters) ===

--- CSV Output ---
StudentID,Name,Course,Score
10987654,Agbakey Jonas,DCIT 201,88
10987655,Ama Mensah,DCIT 201,76
10987656,Kofi Boateng,DCIT 201,92
Total records: 3 | Generated on 2026-12-28

--- Markdown Output ---
# DCIT 201 Lab Scores

| StudentID | Name | Course | Score |
| --- | --- | --- | --- |
| 10987654 | Agbakey Jonas | DCIT 201 | 88 |
| 10987655 | Ama Mensah | DCIT 201 | 76 |
| 10987656 | Kofi Boateng | DCIT 201 | 92 |

_Total records: 3 | Generated on 2026-12-28_

Saved CSV report to: q4-abstraction/output/lab_scores.csv
Saved Markdown report to: q4-abstraction/output/lab_scores.md

--- Abstract Instantiation Test ---
Cannot instantiate ReportExporter: Cannot instantiate abstract class ReportExporter
```

---

## Answers to "In your README" Questions

### Question 1: Encapsulation
**Explain the difference between `private` and `readonly`, and why `$studentId` is `public` and `readonly` while `$scores` is `private`.**

- `private` controls **visibility** (who can access the property). Only methods inside the declaring class can read or modify a `private` property.
- `readonly` controls **mutability** (whether the property can be reassigned). A `readonly` property can be initialized once (typically in the constructor) and cannot be changed afterward—even from inside the class itself.
- `$studentId` is `public readonly` because external code needs to read a student's ID directly, and an ID must never change once the record is created.
- `$scores` is `private` because scores must be **mutable** over time as new courses are added, yet strictly **validated** via `addScore()` so invalid course codes, out-of-range values, or duplicate courses cannot corrupt the array.

### Question 2: Inheritance
**Explain why `SmartPhone` can use `$this->name` but not `$this->sku`. Then try to override `getSku()` in `FoodItem`, paste the error, and explain it.**

- `$name` is declared `protected` in `Product`, which makes it accessible within `Product` and all subclasses (`ElectronicItem`, `SmartPhone`, `FoodItem`).
- `$sku` is declared `private` in `Product`, which restricts access strictly to `Product` itself. Subclasses must use the public getter `getSku()` to read it.
- Attempting to override `getSku()` in `FoodItem` produces:
  ```text
  Fatal error: Cannot override final method Product::getSku() in FoodItem.php
  ```
- This happens because `getSku()` is marked `final` in `Product`, preventing any subclass from altering how the SKU is returned.

### Question 3: Polymorphism
**Explain how `checkout()` gives a different result for each object although its code never changes. Say what you would need to add, and what you would not need to change, to support a new payment type such as a gift voucher.**

- `checkout()` accepts any object implementing the `PaymentMethod` interface. At runtime, PHP uses **polymorphic dispatch** to call the specific object's own `getName()` and `getFee()` implementations, so `checkout()` produces different outputs without any `if`, `switch`, or `instanceof` checks.
- **To add a gift voucher:** create a new class `GiftVoucher implements PaymentMethod` with `getName()` and `getFee()`.
- **What you would NOT need to change:** `PaymentMethod`, `checkout()`, and all existing payment classes (`MobileMoney`, `CardPayment`, `CashPayment`, `BankTransfer`).

### Question 4: Abstraction
**Explain why `export()` is `final` while `formatHeader()` and `formatRow()` are `abstract`. Compare the roles of the interface, the abstract class and the trait in your solution.**

- `export()` is `final` to enforce the **Template Method** pattern: the overall export algorithm (header → rows → footer) stays consistent and cannot be broken or bypassed by subclasses. `formatHeader()` and `formatRow()` are `abstract` because each output format (CSV vs. Markdown) must supply its own formatting logic.
- **Interface (`Exportable`):** defines the public contract (`export()` and `getFileExtension()`) that any exporter must fulfill so `saveReport()` can treat them interchangeably.
- **Abstract class (`ReportExporter`):** holds shared state (`$title`, `$date`), implements the fixed workflow in `export()`, and delegates format-specific steps to subclasses.
- **Trait (`Timestampable`):** provides reusable helper behavior (`stamp()`) that can be mixed into `ReportExporter` (or other unrelated classes) without using up the single inheritance slot.

---

## AI Tool Usage Statement

AI tools (Gemini) were used for step-by-step Git/GitHub workflow guidance, documentation formatting, and reviewing PHO object-oriented programming concepts. All code and final repository submissions were verified and tested by me.
