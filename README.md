# Laravel Senior Developer Assessment

This repository contains the complete implementation for the Laravel Senior Developer Assessment.
The solution covers bulk data import, chunked file uploads, and a reusable Laravel package with
full automated test coverage.

---

## Task A — Bulk Import & Chunked Image Upload

### Overview
Task A focuses on implementing a scalable bulk CSV import system along with a chunked,
resumable image upload workflow. The solution is designed to handle large datasets safely,
ensure data integrity, and remain idempotent and concurrency-safe.

---

### Features
- Bulk CSV import supporting 10,000+ rows
- Upsert users by unique email
- Invalid and duplicate row detection without stopping the import
- Chunked and resumable image uploads
- Checksum validation to prevent corrupted uploads
- Automatic image variant generation:
  - 256px
  - 512px
  - 1024px
- Aspect ratio preserved during resizing
- Image-to-user linking using CSV image reference
- One primary image enforced per user
- Idempotent and concurrency-safe logic
- Unit test validating upsert behavior

---

### CSV Format
```csv
name,email,profile_image_ref
John Doe,john@test.com,john.jpg
Jane Smith,jane@test.com,jane.png

---

## Task B — Laravel Package: User Discounts

### Overview
Task B is implemented as a reusable Laravel Composer package that provides a
deterministic, configurable, and concurrency-safe discount system at the user level.

The package is fully decoupled from the main application and can be reused
across multiple Laravel projects.

---

### Package Location

---

### Features
- Assign discounts to users
- Revoke discounts from users
- Check if a user is eligible for discounts
- Apply discounts deterministically
- Ignore inactive or expired discounts
- Enforce per-user usage limits
- Deterministic discount stacking order
- Global maximum percentage cap
- Configurable rounding precision
- Audit logging for all actions:
  - assigned
  - revoked
  - applied
- Domain events fired for:
  - DiscountAssigned
  - DiscountRevoked
  - DiscountApplied
- Concurrency-safe discount application using database transactions
- Unit test validating discount cap and usage logic

---

### Installation (Local Path)
```bash
composer require kinjal/user-discounts:@dev

config('user-discounts.max_percentage_cap');
config('user-discounts.rounding');

All package-related tests are included and can be run with:
php artisan test


---

Database Tables

discounts
user_discounts
discount_audits

Setup & Run
composer install
php artisan migrate
php artisan serve

Testing
php artisan test

Design Notes

Controllers are kept thin; business logic is handled in service classes
Package logic is isolated and reusable
Database transactions ensure consistency and concurrency safety
Input normalization prevents CSV-related edge cases
The solution prioritizes correctness, scalability, and maintainability

Author

Kinjal Koshti
Laravel Developer

