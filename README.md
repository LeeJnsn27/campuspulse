# CampusPulse

## About

CampusPulse is a native PHP web application for campus engagement and student well-being. It is designed with **RA 10173 (Data Privacy Act of 2012)** in mind, minimizing the storage of personally identifiable information (PII). Student emails are represented in the database using HMAC-SHA256 digests keyed with a secret environment variable.

## Features

- Privacy-first student identity (HMAC-SHA256 hashed emails, avoiding raw email storage in user records)
- Deterministic, normalized hashing for lookups and uniqueness checks
- Constant-time hash verification
- Native PHP backend with PDO and PostgreSQL
- Spec-driven (SDD) and test-driven (TDD) development with PHPUnit

## Tech Stack

| Layer           | Technology                       |
| --------------- | -------------------------------- |
| Backend         | Native PHP 8.2+                  |
| Database        | PostgreSQL 18                    |
| Database Access | PDO                              |
| Dependency Mgr  | Composer                         |
| Frontend        | HTML, Tailwind CSS, jQuery       |
| Testing         | PHPUnit                          |
| Privacy         | `hash_hmac('sha256')` + secret environment key |
| Version Control | Git / GitHub                     |

## Getting Started

### Prerequisites

- PHP >= 8.2 with PDO PostgreSQL extension
- PostgreSQL 18
- Composer
- Git

### Installation

```bash
git clone https://github.com/LeeJnsn27/campuspulse.git
cd campuspulse
cp .env.example .env
```

Configure your local environment variables in `.env`.

### Configuration

Set your database credentials and privacy secret in `.env`:

```env
APP_ENV=local
APP_TIMEZONE=Asia/Manila

DB_HOST=127.0.0.1
DB_PORT=5432
DB_NAME=campuspulse
DB_USER=postgres
DB_PASSWORD=

PRIVACY_HASH_SECRET=<random secret, minimum 32 characters>
```

Generate a secret:

```bash
php -r "echo bin2hex(random_bytes(32));"
```

Never commit your actual `.env` file or secret. Never rotate the privacy secret without a migration plan for existing hashes.

### Database Setup

Initialize the PostgreSQL database and its tables:

```bash
psql -U postgres -d postgres -f db/init.sql
```

**Warning:** Running `init.sql` again drops and recreates the CampusPulse tables, deleting their existing data.

### Run

The PHP backend can be tested independently through PHP CLI. API endpoints will be accessible through the local web server as they are implemented.

### Test

Database connection test:

```bash
php config/test-connection.php
```

## Project Structure

CampusPulse uses native PHP with PostgreSQL. The backend is organized into configuration files, database scripts, application logic, reusable components, and external service integrations.

```text
campuspulse/
├── config/
├── db/
├── docs/
├── php/
│   ├── app/
│   │   ├── auth/
│   │   ├── chat/
│   │   ├── appointments/
│   │   └── dashboard/
│   │
│   ├── components/
│   │
│   └── services/
│       ├── database/
│       ├── gemini/
│       ├── google-calendar/
│       ├── microsoft/
│       └── email/
│
├── public/
│   ├── assets/
│   │   ├── css/
│   │   ├── images/
│   │   ├── javascript/
│   │   └── vendor/
│   │
│   └── index.php
│
├── .env
├── .env.example
├── .gitignore
├── composer.json
└── index.php
```

### Directory Overview

| Directory / File | Purpose |
|---|---|
| `config/` | Application and database configuration |
| `db/` | Database initialization and seed scripts |
| `docs/` | Project documentation |
| `php/app/` | Core backend application logic |
| `php/components/` | Reusable PHP components |
| `php/services/` | Database and external API integrations |
| `public/` | Public-facing application files and assets |
| `.env` | Local environment variables and credentials |
| `.env.example` | Environment configuration template |
| `composer.json` | PHP dependency management |

## Data Privacy (RA 10173)

- Store `email_hash` instead of raw student emails in user records.
- Keep the HMAC secret in the environment, separate from the database.
- Collect only data necessary for the declared purpose (proportionality).
- HMAC pseudonymization does not constitute complete anonymization.

## License

MIT