# CareQueue

**Your Health, Your Schedule**

CareQueue is a Laravel-based healthcare appointment scheduling application with role-based access for administrators and patients. Administrators manage doctors, patients, and appointments; patients browse availability on a calendar, book time slots, and manage their own bookings. Doctors do not log in—they receive email notifications when appointments are booked or cancelled.

## Features

### Administrator

- **Dashboard** — Overview of total/active doctors, registered patients, confirmed appointments, and today’s schedule
- **Doctor management** — Create, edit, and delete doctors (name, email, specialization, 10-digit phone, bio, active/inactive status)
- **Weekly time slots** — Configure recurring availability per doctor (day of week, start/end time, slot duration in minutes)
- **Patient management** — View, search, edit, and delete registered patients
- **Appointments** — View and search all appointments across patients and doctors, sorted by status and date

### Patient

- **Registration** — Self-service sign-up with name, email, 10-digit phone, and password
- **Calendar** — Select a date to see available doctors and open time slots (past slots on the current day are hidden)
- **Booking** — Book appointments with optional notes; cancelled slots become available again
- **My Appointments** — View, search, and cancel own appointments
- **Profile** — Update name, email, and phone; change password; delete account

### System

- **Appointment lifecycle** — Statuses: `pending`, `confirmed`, `cancelled`, `completed`
- **Auto-completion** — Past confirmed/pending appointments are marked `completed` every five minutes via the scheduler
- **Conflict prevention** — Application-level checks prevent double-booking of the same doctor, date, and time
- **ID reuse** — Deleted record IDs can be reclaimed (`ids:sync` artisan command)
- **Health check** — Laravel health endpoint at `/up`

## Email Notifications

| Event | Recipient |
|-------|-----------|
| Patient registers | Patient (welcome) |
| Appointment booked | Patient (confirmation), Doctor (new appointment) |
| Appointment cancelled | Patient, Doctor |
| Profile updated | Patient |
| Password changed | Patient |
| Account deleted | Patient |

For local development, emails are written to `storage/logs/laravel.log` when `MAIL_MAILER=log` (the default in `.env.example`).

## Tech Stack

- **Backend:** Laravel 12, PHP 8.2+
- **Auth:** Laravel Breeze (registration, login, password reset, email verification, profile)
- **Frontend:** Blade, Tailwind CSS, Alpine.js, Vite
- **Database:** MySQL (default) or SQLite
- **PDF reports:** barryvdh/laravel-dompdf
- **Testing:** Pest PHP

## Requirements

- PHP 8.2+
- Composer
- Node.js and npm
- MySQL (recommended) or SQLite

## Installation

### Quick setup

```bash
composer setup
```

This runs `composer install`, creates `.env` if missing, generates the app key, runs migrations, installs npm packages, and builds frontend assets.

### Manual setup

1. **Install dependencies**

   ```bash
   composer install
   npm install
   ```

2. **Configure environment**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Update `.env` with your database credentials. The example database name is `patient_appointment_calendar`. Default timezone is `Asia/Kolkata`.

3. **Run migrations and seed sample data**

   ```bash
   php artisan migrate --seed
   ```

   The seeder creates one admin user and three sample doctors with weekly time slots.

4. **Build assets**

   ```bash
   npm run build
   ```

5. **Start the application**

   ```bash
   php artisan serve
   ```

   Visit [http://localhost:8000](http://localhost:8000).

### Development mode

Run the web server, queue worker, and Vite dev server together:

```bash
composer dev
```

For scheduled tasks (auto-completing past appointments), run the scheduler in a separate terminal:

```bash
php artisan schedule:work
```

## Default Login Credentials

| Role  | Email             | Password        |
|-------|-------------------|-----------------|
| Admin | admin@example.com | password@admin  |

Patients register their own accounts; no default patient account is seeded.

### Sample doctors (seeded)

| Name              | Specialization | Email                          |
|-------------------|----------------|--------------------------------|
| Sunita Ghosh      | Cardiologist   | sunita.ghosh@hospital.com      |
| Vikram Das        | Pediatrician   | vikram.das@hospital.com        |
| Anjali Mukherjee  | Dermatologist  | anjali.mukherjee@hospital.com  |

## Email Configuration

Development (emails logged, no SMTP required):

```
MAIL_MAILER=log
```

Production (example SMTP settings):

```
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_FROM_ADDRESS=noreply@yourapp.com
MAIL_FROM_NAME="${APP_NAME}"
```

## Artisan Commands

| Command | Description |
|---------|-------------|
| `php artisan appointments:complete-past` | Mark past confirmed/pending appointments as completed |
| `php artisan carequeue:project-report` | Generate the CareQueue project report PDF (default: `docs/CareQueue_Project_Report.pdf`) |
| `php artisan carequeue:api-endpoints-pdf` | Generate the HTTP endpoints reference PDF (default: `docs/CareQueue_API_Endpoints.pdf`) |
| `php artisan ids:sync` | Sync table auto-increment values to reuse deleted ID gaps |

Use `--output=path/to/file.pdf` with the PDF commands to specify a custom output path.

## Testing

```bash
composer test
```

Or:

```bash
php artisan test
```

Tests cover authentication, registration, profile management, and password flows using Pest.

## Usage

### As administrator

1. Log in with the admin credentials above.
2. Open **Doctors** to add or edit doctors and their weekly schedules.
3. Open **Patients** to review or update registered patients.
4. Open **Appointments** to monitor all bookings.
5. Use the **Admin Dashboard** for statistics and today’s appointment list.

### As patient

1. Register a new account or log in.
2. Open **Calendar**, pick a date, and choose an available doctor and time slot.
3. Open **My Appointments** to view or cancel bookings.
4. Use **Profile** to update personal details or change your password.

## Project Structure (overview)

```
app/
├── Console/Commands/     # Scheduled tasks and PDF generators
├── Http/Controllers/     # Admin, patient, appointment, and auth logic
├── Models/               # User, Patient, Doctor, TimeSlot, Appointment
├── Notifications/        # Email notifications for patients and doctors
└── Validation/           # Shared validation rules (e.g. phone)

resources/views/
├── admin/                # Dashboard, doctors, patients, appointments
├── patient/              # Calendar and appointment views
├── emails/               # Notification email templates
└── reports/              # PDF report Blade templates

routes/
├── web.php               # Application routes
└── auth.php              # Breeze authentication routes
```

## License

MIT
