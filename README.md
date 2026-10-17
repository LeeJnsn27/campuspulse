# CampusPulse

## About

CampusPulse is a Laravel web application for campus engagement and student feedback. It is built to comply with **RA 10173 (Data Privacy Act of 2012)**: no raw personally identifiable information (PII) is stored. Student emails are persisted only as SHA-256 HMAC digests keyed with a secret environment salt.

## Features

- Privacy-first student identity (HMAC-SHA256 hashed emails, no raw PII at rest)
- Deterministic, normalized hashing for lookups and uniqueness checks
- Constant-time hash verification
- Laravel MVC structure with Eloquent models and migrations
- Spec-driven (SDD) and test-driven (TDD) development with PHPUnit

## Tech Stack

| Layer           | Technology                       |
| --------------- | -------------------------------- |
| Framework       | Laravel (PHP 8.2+)               |
| Database        | MySQL 8                          |
| Dependency Mgr  | Composer                         |
| Testing         | PHPUnit                          |
| Privacy         | `hash_hmac('sha256')` + env salt |
| Version Control | Git / GitHub                     |

## Getting Started

### Prerequisites

- PHP >= 8.2, Composer, MySQL 8

### Installation

```bash
git clone https://github.com/LeeJnsn27/campuspulse.git
cd campuspulse
composer install
cp .env.example .env
php artisan key:generate
```

### Configuration

Set database credentials and a privacy salt in `.env`:

```env
DB_CONNECTION=mysql
DB_DATABASE=campuspulse
PRIVACY_HASH_SALT=<random string, min 32 chars>
```

Generate a salt: `php -r "echo bin2hex(random_bytes(32));"`. Never commit it, and never rotate it without a re-hash migration (existing hashes would no longer match).

### Run

```bash
php artisan migrate
php artisan serve
```

### Test

```bash
php artisan test
```

## Project Structure

> Status: planning phase. Only `docs/` exists; the Laravel app will be generated at the repo root once the architecture is approved.

```
campuspulse/
├── docs/        # architecture, specs (SDD), ADRs, data-privacy notes
└── README.md
```

Planned layout after Laravel scaffolding:

```
campuspulse/
├── app/         # Models, Http, Helpers (PrivacyHelper)
├── database/    # migrations, seeders
├── resources/   # views
├── routes/
├── tests/       # Unit, Feature
├── docs/
├── .env.example
└── composer.json
```

## Data Privacy (RA 10173)

- Store `email_hash` only; never store raw emails, in the database or in logs.
- Salt is held in the environment, separate from the database.
- Collect only data necessary for the declared purpose (proportionality).

## License

MIT
