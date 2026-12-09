# CampusPulse

## About

CampusPulse is a native PHP web application for campus engagement and student well-being. It provides students with AI-assisted conversations and mood tracking, while allowing counselors to manage student concerns, review consented crisis alerts, and schedule counseling appointments. Administrators can manage student and counselor accounts, configure their account settings, and invite new counselors.

The application uses PostgreSQL for persistent data storage and integrates with Google services for AI conversations, email delivery, and calendar management. It is developed with consideration for **RA 10173 (Data Privacy Act of 2012)** and the responsible handling of student information.

## Features

### Authentication and Account Management
- Student, counselor, and administrator authentication
- Session-based authentication and CSRF protection
- Role-based access to student, counselor, and admin portals
- Administrator account management
- Student and counselor account status management
- Administrator email and password settings
- Email-based counselor invitations
- Token-based counselor registration
- Invitation expiration and single-use invitation tokens

### Student Features
- AI-assisted conversations powered by Google Gemini
- Persistent chat sessions and message history using PostgreSQL
- Context retrieval using PostgreSQL Full-Text Search
- Student mood tracking
- Aggregated campus mood analytics
- Consent-based crisis alert requests
- Counseling appointment scheduling

### Counselor Features
- Counselor dashboard
- Crisis alert management
- Crisis alert claiming and resolution
- Email notifications for consented crisis alerts
- Counseling appointment management
- Google Calendar integration
- Counselor working schedule management

### Integrations
- Gmail API integration for email delivery
- Google Calendar event creation and schedule conflict checking
- Google Gemini API integration for AI-assisted conversations

### Backend
- Native PHP backend using PDO
- PostgreSQL database
- REST-style API endpoints
- Shared request validation and API response handling

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | Native PHP 8.2+ |
| Database | PostgreSQL 18 |
| Database Access | PDO |
| Dependency Manager | Composer |
| Frontend | HTML, CSS, Tailwind CSS, jQuery |
| AI Integration | Google Gemini API |
| Email Integration | Google Gmail API |
| Calendar Integration | Google Calendar API |
| Testing | Postman and manual testing |
| Version Control | Git / GitHub |

## Getting Started

### Prerequisites

Install the following before setting up CampusPulse:

- PHP 8.2 or later
- PHP PDO PostgreSQL extension (`pdo_pgsql`)
- PostgreSQL 18
- Composer
- Git
- PowerShell (for database initialization and seeding)

Make sure PHP, Composer, Git, and PostgreSQL command-line tools are accessible through your system's PATH.

### 1. Clone the Repository

```bash
git clone https://github.com/LeeJnsn27/campuspulse.git
cd campuspulse
```

### 2. Install PHP Dependencies

Install the project's Composer dependencies:

```bash
composer install
```

### 3. Configure Environment Variables

Create your own `.env` file using the provided template.

**Windows PowerShell:**

```powershell
Copy-Item .env.example .env
```

**Linux/macOS:**

```bash
cp .env.example .env
```

Open `.env` and configure the values for your local environment.

#### Environment Configuration

The `.env.example` file should contain the following configuration template:

```env
APP_NAME=CampusPulse
APP_ENV=local
APP_DEBUG=true
APP_TIMEZONE=Asia/Manila
APP_URL=http://localhost:8000

DB_HOST=localhost
DB_PORT=5432
DB_NAME=campuspulse
DB_USER=postgres
DB_PASSWORD=YOUR_POSTGRES_PASSWORD_HERE

# Google Gemini API
GEMINI_API_KEY=your_actual_api_key_here
GEMINI_MODEL=gemini-3.5-flash-lite
```

#### Configure PostgreSQL

Update the database credentials to match your local PostgreSQL installation.

| Variable | Description |
|---|---|
| `DB_HOST` | PostgreSQL server address |
| `DB_PORT` | PostgreSQL server port |
| `DB_NAME` | Database name. Keep this as `campuspulse`. |
| `DB_USER` | Your PostgreSQL username |
| `DB_PASSWORD` | Password for your PostgreSQL user |

#### Configure Application URL

`APP_URL` specifies the application's base URL.

It is used when generating links in counselor invitation emails and counselor crisis alert notifications.

For local development:

```env
APP_URL=http://localhost:8000
```

For deployment, replace this with the publicly accessible application URL.

#### Configure Google Gemini API

CampusPulse uses Google Gemini to provide AI-assisted conversations.

1. Visit [Google AI Studio](https://aistudio.google.com/).
2. Sign in with your Google account.
3. Generate an API key.
4. Set the generated key as `GEMINI_API_KEY` in your `.env` file.
5. Keep `GEMINI_MODEL` set to the model specified in the environment template unless you intentionally want to use another supported model.

#### Protect Your Environment File

Your `.env` file contains private credentials and API keys.

- Never commit your actual `.env` file.
- Do not share your API keys or database password.
- Use `.env.example` as the configuration template instead of sharing your local credentials.

### 4. Configure Google APIs

CampusPulse integrates with Google services for email delivery and calendar management.

| API | Purpose |
|---|---|
| Gmail API | Sends counselor invitations, crisis notifications, and application emails |
| Google Calendar API | Creates and manages counseling appointment events and checks calendar conflicts |

#### Google Cloud Configuration

1. Visit the [Google Cloud Console](https://console.cloud.google.com/).
2. Create or select a Google Cloud project.
3. Enable the Gmail API and Google Calendar API.
4. Configure the OAuth consent screen.
5. Create OAuth client credentials appropriate for the application.
6. Configure the credentials and OAuth token files according to the Google service configuration in the project.

The Google Calendar service currently uses the following storage directory:

```text
storage/
└── google-calendar/
    ├── client-secret.json
    └── token.json
```

Complete the OAuth authorization process before using features that require Google API access.

For Gmail API testing, the seed data includes a counselor account using a real Gmail address.

**Note:** Google API access depends on the OAuth account, enabled APIs, configured scopes, and authorization status.

### 5. Initialize and Seed the Database

CampusPulse uses PostgreSQL 18. The project includes:

- `db/init.sql` — Creates the database and required tables.
- `db/seed.sql` — Inserts sample accounts and test data.
- `php/scripts/clear-google-calendar.php` — Clears previously synchronized CampusPulse events from Google Calendar.

After configuring PostgreSQL and Google Calendar OAuth, open **PowerShell in the CampusPulse project root**.

Run the entire script below directly in PowerShell:

```powershell
# ==========================================================
# CampusPulse — Database Reset and Seeding
# ==========================================================

# Check whether the database exists
Write-Host "`n[1/5] Checking CampusPulse database..." -ForegroundColor Cyan

$databaseExists = psql -U postgres -d postgres -tAc "SELECT EXISTS (SELECT 1 FROM pg_database WHERE datname = 'campuspulse');"

if ($LASTEXITCODE -ne 0) {
    throw "Failed to check database existence."
}

$databaseExists = $databaseExists.Trim() -eq "t"

# Check whether the database contains tables
$tablesExist = $false

if ($databaseExists) {
    Write-Host "CampusPulse database exists." -ForegroundColor Green

    $tableCount = psql -U postgres -d campuspulse -tAc "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = 'public' AND table_type = 'BASE TABLE';"

    if ($LASTEXITCODE -ne 0) {
        throw "Failed to check existing database tables."
    }

    $tablesExist = [int]$tableCount.Trim() -gt 0
}
else {
    Write-Host "CampusPulse database does not exist. Skipping cleanup." -ForegroundColor Yellow
}

# Clear existing Google Calendar events if tables exist
if ($tablesExist) {
    Write-Host "`n[2/5] Clearing Google Calendar events..." -ForegroundColor Cyan

    php php/scripts/clear-google-calendar.php

    if ($LASTEXITCODE -ne 0) {
        throw "Google Calendar cleanup failed. Database reset was cancelled."
    }
}
else {
    Write-Host "`n[2/5] No existing tables found. Skipping Google Calendar cleanup." -ForegroundColor Yellow
}

# Generate password hashes using PHP
Write-Host "`n[3/5] Generating password hashes..." -ForegroundColor Cyan

$passwordHash = php -r "echo password_hash('password123', PASSWORD_DEFAULT);"

if ($LASTEXITCODE -ne 0 -or !$passwordHash) {
    throw "Failed to generate student password hash."
}

$adminPasswordHash = php -r "echo password_hash('admin@password123', PASSWORD_DEFAULT);"

if ($LASTEXITCODE -ne 0 -or !$adminPasswordHash) {
    throw "Failed to generate admin password hash."
}

# Reset CampusPulse database
Write-Host "`n[4/5] Initializing CampusPulse database..." -ForegroundColor Cyan

psql -U postgres -d postgres -v ON_ERROR_STOP=1 -f db/init.sql

if ($LASTEXITCODE -ne 0) {
    throw "Database initialization failed. Seed was not executed."
}

# Seed test accounts and sample data
Write-Host "`n[5/5] Seeding CampusPulse database..." -ForegroundColor Cyan

psql -U postgres -d campuspulse `
    -v ON_ERROR_STOP=1 `
    -v password_hash="$passwordHash" `
    -v admin_password_hash="$adminPasswordHash" `
    -f db/seed.sql

if ($LASTEXITCODE -ne 0) {
    throw "Database seeding failed."
}

Write-Host "`nCampusPulse database reset and seeding completed successfully." -ForegroundColor Green
```

This procedure performs four operations:

1. Deletes previously synchronized CampusPulse events from Google Calendar.
2. Generates password hashes for the seeded student, counselor, and administrator accounts.
3. Reinitializes the PostgreSQL database using `db/init.sql`.
4. Inserts sample accounts and data using `db/seed.sql`.

**Important:**

- This procedure resets the CampusPulse database and deletes existing database records.
- Only Google Calendar events recorded in `calendar_syncs` as successfully synchronized are targeted for cleanup.
- Events that have already been deleted are treated as successfully cleared.
- Make sure your Google Calendar OAuth credentials and token are configured before running the procedure.
- The database reset does not preserve existing application records.

### 6. Run the Application

From the project root, start PHP's built-in development server:

```powershell
php -S localhost:8000
```

Open the application in your browser:

[http://localhost:8000](http://localhost:8000)

The student, counselor, administrator, and authentication pages are located under:

```text
public/pages/
```

## Seeded Test Accounts

The following accounts are created by `db/seed.sql`.

### Administrator Account

| Role | Email | Password |
|---|---|---|
| Administrator | `admin@campuspulse.test` | `admin@password123` |

The administrator account can access the admin dashboard to manage student and counselor accounts, update account settings, and send counselor invitations.

### Counselor Accounts

**Password for all seeded counselor accounts:**

```text
password123
```

| Counselor | Email |
|---|---|
| Demo Email Counselor | `jrcofreros22@gmail.com` |
| Dr. Amara Reyes | `counselor.amara@campuspulse.test` |
| Dr. Miguel Santos | `counselor.miguel@campuspulse.test` |
| Ms. Sofia Navarro | `counselor.sofia@campuspulse.test` |
| Mr. Daniel Cruz | `counselor.daniel@campuspulse.test` |

The `jrcofreros22@gmail.com` account is retained for testing email functionality with the Gmail API. It uses the same seeded password as the other counselor accounts.

### Student Accounts

The seed creates 50 student accounts:

```text
student01@campuspulse.test
student02@campuspulse.test
student03@campuspulse.test
student04@campuspulse.test
student05@campuspulse.test
student06@campuspulse.test
student07@campuspulse.test
student08@campuspulse.test
student09@campuspulse.test
student10@campuspulse.test
student11@campuspulse.test
student12@campuspulse.test
student13@campuspulse.test
student14@campuspulse.test
student15@campuspulse.test
student16@campuspulse.test
student17@campuspulse.test
student18@campuspulse.test
student19@campuspulse.test
student20@campuspulse.test
student21@campuspulse.test
student22@campuspulse.test
student23@campuspulse.test
student24@campuspulse.test
student25@campuspulse.test
student26@campuspulse.test
student27@campuspulse.test
student28@campuspulse.test
student29@campuspulse.test
student30@campuspulse.test
student31@campuspulse.test
student32@campuspulse.test
student33@campuspulse.test
student34@campuspulse.test
student35@campuspulse.test
student36@campuspulse.test
student37@campuspulse.test
student38@campuspulse.test
student39@campuspulse.test
student40@campuspulse.test
student41@campuspulse.test
student42@campuspulse.test
student43@campuspulse.test
student44@campuspulse.test
student45@campuspulse.test
student46@campuspulse.test
student47@campuspulse.test
student48@campuspulse.test
student49@campuspulse.test
student50@campuspulse.test
```

All student accounts use:

```text
password123
```

These are synthetic test accounts intended for local development and testing.

## Counselor Invitations

Administrators can invite new counselors through the admin dashboard.

The invitation workflow is as follows:

1. The administrator enters the intended counselor's email address.
2. The application verifies the administrator's password before sending the invitation.
3. CampusPulse generates a secure, random invitation token.
4. The token is hashed and stored in `counselor_invitations`.
5. An invitation email is sent through the Gmail API.
6. The recipient opens the registration link and completes their counselor account details.
7. The backend validates the invitation token and creates a counselor account.
8. The invitation is marked as used so it cannot be reused.

**Invitation details:**

- Invitations expire after 24 hours.
- Each invitation token can only be used once.
- The invited email address is displayed as a read-only field during registration.
- The counselor provides their full name and creates their password.
- Invalid, expired, or previously used invitations redirect to the invitation-expired page.
- The backend assigns the `counselor` role during account creation.

The administrator can send invitations from the **Counselors** section of the admin dashboard.

## Testing

### Database Connection

Test the PostgreSQL connection:

```powershell
php config/test-connection.php
```

### API Testing

Use [Postman](https://www.postman.com/) to test the application's API endpoints.

Authentication, admin account management, counselor invitations, chat, counselor alerts, appointment scheduling, and other backend endpoints can be tested independently through HTTP requests.

### Suggested Testing Flow

1. Log in using a seeded student account.
2. Test AI-assisted conversations and chat history.
3. Submit mood entries and verify their storage.
4. Test the student consent and crisis alert workflow.
5. Verify that eligible counselors receive crisis notification emails.
6. Log in using a counselor account.
7. Review and claim an active crisis alert.
8. Schedule an emergency counseling appointment.
9. Verify the appointment in PostgreSQL and the connected Google Calendar.
10. Log in using the administrator account.
11. Test student and counselor account management.
12. Update administrator account settings.
13. Send a counselor invitation and complete registration using the emailed link.

## Project Structure

```text
campuspulse/
├── config/
│   ├── app.php
│   ├── database.php
│   └── test-connection.php
├── db/
│   ├── init.sql
│   └── seed.sql
├── docs/
├── php/
│   ├── api/
│   │   ├── admin/
│   │   │   ├── account-settings.php
│   │   │   ├── account-status.php
│   │   │   ├── accounts.php
│   │   │   └── invite-counselor.php
│   │   ├── appointments/
│   │   ├── auth/
│   │   │   ├── complete-counselor-registration.php
│   │   │   ├── csrf.php
│   │   │   ├── login.php
│   │   │   ├── logout.php
│   │   │   ├── me.php
│   │   │   └── register.php
│   │   ├── chat/
│   │   ├── counselor/
│   │   ├── crisis/
│   │   ├── mood/
│   │   └── preferences/
│   ├── app/
│   │   ├── api-bootstrap.php
│   │   ├── api-response.php
│   │   ├── auth.php
│   │   ├── page-auth.php
│   │   ├── request.php
│   │   ├── test-api.php
│   │   └── validation.php
│   ├── scripts/
│   │   └── clear-google-calendar.php
│   └── services/
│       ├── crisis/
│       │   └── crisis-detection.php
│       ├── email/
│       │   └── email-service.php
│       ├── gemini/
│       └── google-calendar/
├── public/
│   ├── assets/
│   │   ├── css/
│   │   └── javascript/
│   │       ├── admin.js
│   │       ├── auth.js
│   │       ├── counselor-register.js
│   │       └── jquery.js
│   ├── components/
│   ├── pages/
│   │   ├── admin/
│   │   │   └── dashboard.php
│   │   ├── auth/
│   │   │   ├── counselor-invite-expired.php
│   │   │   ├── counselor-register.php
│   │   │   ├── login.php
│   │   │   └── register.php
│   │   ├── counselor/
│   │   └── student/
│   └── index.php
├── storage/
│   └── google-calendar/
├── .env.example
├── composer.json
├── composer.lock
├── index.php
└── README.md
```

### Directory Overview

| Directory / File | Purpose |
|---|---|
| `config/` | Application and database configuration |
| `db/` | Database initialization and seed scripts |
| `docs/` | Project documentation |
| `php/api/admin/` | Administrator account management and invitation endpoints |
| `php/api/appointments/` | Appointment-related API endpoints |
| `php/api/auth/` | Authentication and counselor registration endpoints |
| `php/api/chat/` | Chat and conversation API endpoints |
| `php/api/counselor/` | Counselor-related API endpoints |
| `php/api/crisis/` | Crisis alert and consent API endpoints |
| `php/api/mood/` | Mood tracking and analytics API endpoints |
| `php/api/preferences/` | User preference API endpoints |
| `php/app/` | Shared backend application logic, authentication, validation, and API handling |
| `php/scripts/` | Utility and maintenance scripts |
| `php/services/` | External API and service integrations |
| `public/` | Public-facing application files |
| `public/assets/` | CSS and JavaScript frontend assets |
| `public/components/` | Reusable frontend PHP components |
| `public/pages/admin/` | Administrator dashboard |
| `public/pages/auth/` | Login, registration, and invitation pages |
| `public/pages/counselor/` | Counselor portal pages |
| `public/pages/student/` | Student portal pages |
| `storage/` | Local application storage, including OAuth credentials and tokens |
| `config/app.php` | Application configuration, including the base application URL |
| `config/database.php` | PostgreSQL connection configuration |
| `config/test-connection.php` | Database connection test |
| `db/init.sql` | Database initialization script |
| `db/seed.sql` | Sample account and data seeding script |
| `php/services/email/email-service.php` | Gmail API email delivery service |
| `php/services/crisis/crisis-detection.php` | AI-assisted crisis detection |
| `php/scripts/clear-google-calendar.php` | Clears previously synchronized CampusPulse calendar events |
| `public/assets/javascript/admin.js` | Admin dashboard interactions and account management |
| `public/assets/javascript/auth.js` | Authentication page interactions |
| `public/assets/javascript/counselor-register.js` | Counselor invitation registration form handling |
| `.env.example` | Environment configuration template |
| `composer.json` | PHP dependency definitions |
| `composer.lock` | Locked Composer dependency versions |
| `index.php` | Application entry point |
| `README.md` | Project documentation |

## Data Privacy (RA 10173)

CampusPulse is developed with consideration for the principles of the Data Privacy Act of 2012.

- Collect and process only information necessary for the application's intended purpose.
- Handle student information responsibly.
- Restrict student, counselor, and administrator functionality according to authenticated roles.
- Protect credentials, API keys, and OAuth tokens through local environment and storage configuration.
- Use consent-based handling for crisis alerts.
- Store invitation tokens as hashes rather than storing their raw values.
- Avoid treating pseudonymization as complete anonymization.

## License

MIT