# Patient Appointment Calendar

A Laravel-based appointment scheduling application with role-based authentication for administrators and patients.

## Features

### Admin
- Add doctors with details (name, email, specialization, phone, bio)
- Set recurring weekly time slots for each doctor (day of week + start/end time)
- View all appointments
- Dashboard with statistics

### Patient
- Calendar view to select dates
- View available doctors and their time slots for selected date
- Book appointments
- View and cancel own appointments

### Email Notifications
- **Patient**: Confirmation email when appointment is booked
- **Doctor**: Notification email when new appointment is scheduled

## Setup

### Requirements
- PHP 8.2+
- Composer
- Node.js & npm
- MySQL or SQLite

### Installation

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
   Update `.env` with your database credentials.

3. **Run migrations and seed**
   ```bash
   php artisan migrate --seed
   ```

4. **Build assets**
   ```bash
   npm run build
   ```

5. **Start the server**
   ```bash
   php artisan serve
   ```

### Default Login Credentials

| Role    | Email             | Password  |
|---------|-------------------|-----------|
| Admin   | admin@example.com | password  |
| Patient | patient@example.com | password |

## Email Configuration

For development, emails are logged to `storage/logs/laravel.log` (MAIL_MAILER=log).

For production, configure SMTP in `.env`:
```
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_FROM_ADDRESS=noreply@yourapp.com
MAIL_FROM_NAME="${APP_NAME}"
```

## Usage

### As Admin
1. Log in with admin credentials
2. Go to **Doctors** to add doctors and their weekly time slots
3. View **Appointments** to see all bookings
4. Dashboard shows statistics and recent appointments

### As Patient
1. Register a new account or log in with patient credentials
2. Click on a date in the **Calendar** to see available doctors
3. Click a time slot to book an appointment
4. View **My Appointments** to manage bookings

## Tech Stack

- Laravel 12
- Laravel Breeze (Authentication)
- Blade + Tailwind CSS
- MySQL/SQLite
