Okantey Naa Okailey (22488471)
https://github.com/naaokaileyjuly1-cpu/dcit201-assignment2-php--22488471-
How to run each question
cd <folder name>
php index.php
d)
Q1-
Student: Ama Mensah (ID: 10987654)
bool(true)
bool(true)
bool(true)
bool(false)
bool(false)
bool(false)
Courses: 3
Average: 72.5
DCIT 201 Grade: A
DCIT 203 Grade: B
STAT 201 Grade: N/A
Name error: Student name cannot be empty.
Scores access error: Cannot access private property StudentRecord::$scores
Student ID mutation error: Cannot modify readonly property StudentRecord::$studentId

Q2-
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-15
Fresh Milk 1L (FD-002) - GHS 28.50 | Expires: 2026-10-01
Desk LED Lamp (EL-010) - GHS 210.00 | Warranty: 12 months
Campus Phone X (SP-101) - GHS 3400.00 | Warranty: 24 months | Storage: 256GB

Rice expired on 2026-12-28: no
Milk expired on 2026-12-28: yes

After 10% discount: Campus Phone X (SP-101) - GHS 3060.00 | Warranty: 24 months | Storage: 256GB

bool(true)
bool(true)
bool(true)
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
Parent of Product: false

Q3-
Method: Mobile Money (MTN - 0241234567) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Method: Card ending in 4829 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Method: Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Method: Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid mobile money rejected: Mobile money number must be 10 digits starting with 0.

Q4-
=== CSV OUTPUT ===
student,id,score
"Ama Mensah",10987654,88.5
"Kwame Boateng",10987655,74
"Efua Adjei",10987656,92
Records,3,"Generated on 2026-12-28"

=== MARKDOWN OUTPUT ===
# Lab 1 Scores

| student | id | score |
| --- | --- | --- |
| Ama Mensah | 10987654 | 88.5 |
| Kwame Boateng | 10987655 | 74 |
| Efua Adjei | 10987656 | 92 |

_3 records — Generated on 2026-12-28_

Saved CSV: /path/to/project/output/lab1-scores.csv
Saved Markdown: /path/to/project/output/lab1-scores.md
Instantiation error: Cannot instantiate abstract class ReportExporter

e)Q1-Enacapsulation
  private controls only methods inside StudentRecord can read or write the property while 
 Read only controls mutability after initialization that is, once assigned (typically in the constructor), the property cannot be reassigned regardless of visibility.
 
 $StudentID is publicly read only because,anyone can read the student ID directly, and PHP blocks changing it after the object is created. No getter method is needed.
 $scores is private because, scores can change and must be checked first.
 Keeping $scores private forces all changes through addScore(), so bad formats, scores outside 0–100, and duplicates cannot slip in.

 Q2-Inheritance
 SmartPhone can use $this->name but not $this->sku because  $name is protected, so child classes can use it. 
 $sku is private, so only Product can touch it directly.

 Fatal error: Cannot override final method Product::getSku()
An error is shown because 'final' blocks a child class from replacing a parent method.

Q3-Polymorphism
Checkout() calls $method->getName() and $method->getFee($amount), and PHP picks the matching method on each object at runtime.
Adding a new payment type (like GiftVoucher):
Add: A GiftVoucher class that implements PaymentMethod.
Do not change: PaymentMethod, checkout(), or the other payment classes.

Q4-Abstraction
export() locks the fixed header >rows > footer order. 
formatHeader() and formatRow() are abstract so each format writes its own layout.
Interface : Lists the required methods any exporter must have.
Abstract class : Holds shared fields, the locked export() flow, and cannot be instantiated directly.
Trait : Shares reusable helper code for example, like stamp()across classes.

Claude.ai was used to construct the workflow and explain some of the instructions of the assignment.
