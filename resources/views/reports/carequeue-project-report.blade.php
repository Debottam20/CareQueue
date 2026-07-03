<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CareQueue — Project Report</title>
    <style>
        @page { margin: 2cm 2.2cm; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11pt;
            line-height: 1.55;
            color: #1a1a1a;
        }
        .cover {
            text-align: center;
            padding-top: 80px;
            page-break-after: always;
        }
        .cover h1 {
            font-size: 28pt;
            color: #0f4c81;
            margin-bottom: 8px;
        }
        .cover .subtitle {
            font-size: 14pt;
            color: #444;
            margin-bottom: 40px;
        }
        .cover .meta {
            font-size: 11pt;
            color: #555;
            margin-top: 60px;
        }
        h2 {
            font-size: 16pt;
            color: #0f4c81;
            border-bottom: 2px solid #0f4c81;
            padding-bottom: 4px;
            margin-top: 22px;
            margin-bottom: 10px;
            page-break-after: avoid;
        }
        h3 {
            font-size: 12.5pt;
            color: #1e5a8a;
            margin-top: 14px;
            margin-bottom: 6px;
            page-break-after: avoid;
        }
        h4 {
            font-size: 11pt;
            color: #333;
            margin-top: 10px;
            margin-bottom: 4px;
        }
        p { margin: 0 0 8px 0; text-align: justify; }
        ul, ol { margin: 4px 0 10px 18px; }
        li { margin-bottom: 4px; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0 14px 0;
            font-size: 10pt;
        }
        th, td {
            border: 1px solid #bbb;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background: #e8f0f8;
            font-weight: bold;
        }
        .toc { page-break-after: always; }
        .toc a { color: #0f4c81; text-decoration: none; }
        .toc li { margin-bottom: 6px; }
        .page-break { page-break-before: always; }
        .figure-caption {
            font-size: 9.5pt;
            color: #555;
            font-style: italic;
            margin-top: 4px;
        }
        .highlight-box {
            background: #f5f9fc;
            border-left: 4px solid #0f4c81;
            padding: 10px 12px;
            margin: 10px 0;
        }
        code, .mono {
            font-family: DejaVu Sans Mono, monospace;
            font-size: 9.5pt;
            background: #f0f0f0;
            padding: 1px 4px;
        }
        .footer-note {
            font-size: 9pt;
            color: #666;
            margin-top: 30px;
            border-top: 1px solid #ccc;
            padding-top: 8px;
        }
    </style>
</head>
<body>

{{-- Cover Page --}}
<div class="cover">
    <h1>CareQueue</h1>
    <p class="subtitle">Patient Appointment Scheduling &amp; Queue Management System</p>
    <p><strong>Detailed Project Report</strong></p>
    <p class="meta">
        Technology Stack: Laravel 12 &bull; PHP 8.2+ &bull; MySQL/SQLite &bull; Blade &amp; Tailwind CSS<br>
        Document generated: {{ $generatedAt }}<br>
        Project path: CareQueue (Laravel Application)
    </p>
</div>

{{-- Table of Contents --}}
<div class="toc">
    <h2>Table of Contents</h2>
    <ol>
        <li>Introduction and Overview</li>
        <li>Research Objectives</li>
        <li>Proposed Idea</li>
        <li>Theoretical Foundations</li>
        <li>Methodology</li>
        <li>System Design and Implementation</li>
        <li>Results and Discussion</li>
        <li>Merits and Limitations</li>
        <li>Scope for Future Development</li>
        <li>Conclusion</li>
        <li>Appendix: Project Structure and Technical Inventory</li>
    </ol>
</div>

{{-- 1. Introduction --}}
<h2>1. Introduction and Overview</h2>

<h3>1.1 Background</h3>
<p>
    Healthcare delivery depends heavily on efficient coordination between patients, clinical staff, and administrative resources.
    In many clinics and small hospitals, appointment scheduling is still handled through phone calls, paper registers, or
    fragmented spreadsheets. These manual processes lead to double bookings, long waiting times, poor visibility of doctor
    availability, and dissatisfied patients. Digital appointment systems address these problems by centralizing schedules,
    enforcing booking rules, and notifying stakeholders automatically.
</p>
<p>
    <strong>CareQueue</strong> (also documented in the repository as <em>Patient Appointment Calendar</em>) is a web-based
    appointment scheduling application built on the Laravel framework. It provides role-based access for administrators and
    patients, allowing clinics to register doctors with recurring weekly availability, expose real-time bookable slots to
    patients through an interactive calendar, and manage the full appointment lifecycle with email notifications.
</p>

<h3>1.2 Problem Statement</h3>
<p>
    Patients often lack transparent access to doctor availability, while administrators struggle to maintain consistent
    schedules across multiple physicians. Without automated conflict detection, two patients may be assigned the same
    time slot. Cancellation workflows are frequently opaque, leaving doctors uninformed and slots unused. CareQueue was
    conceived to reduce administrative overhead, minimize scheduling errors, and improve the patient experience through
    self-service booking.
</p>

<h3>1.3 Project Overview</h3>
<p>
    CareQueue is a monolithic Laravel 12 application following the Model–View–Controller (MVC) architectural pattern.
    Authentication and user onboarding are powered by <strong>Laravel Breeze</strong>. The front end combines
    <strong>Blade templates</strong>, <strong>Tailwind CSS</strong>, <strong>Vite</strong> for asset bundling, and
    client-side JavaScript for the patient calendar and AJAX slot discovery. The back end uses <strong>Eloquent ORM</strong>
    for persistence, with migrations defining a normalized relational schema. Email delivery uses Laravel’s notification
    system, configurable for log driver (development) or SMTP (production).
</p>

<div class="highlight-box">
    <strong>Core capabilities at a glance:</strong>
    <ul>
        <li>Admin dashboard with live statistics and today’s appointment list</li>
        <li>Doctor CRUD with weekly recurring time-slot configuration</li>
        <li>Patient self-registration, profile management, and appointment booking/cancellation</li>
        <li>Dynamic slot generation with double-booking prevention and same-day past-slot filtering</li>
        <li>Multi-party email notifications on book, cancel, register, and profile events</li>
    </ul>
</div>

<h3>1.4 Target Users</h3>
<table>
    <tr><th>Role</th><th>Description</th><th>Primary Activities</th></tr>
    <tr>
        <td>Administrator</td>
        <td>Clinic or hospital staff with elevated privileges</td>
        <td>Manage doctors, view all appointments, monitor dashboard metrics, edit/delete patient records</td>
    </tr>
    <tr>
        <td>Patient</td>
        <td>Registered end user seeking medical consultation</td>
        <td>Register/login, browse calendar, book/cancel appointments, update profile</td>
    </tr>
    <tr>
        <td>Doctor (data entity)</td>
        <td>Healthcare provider profile managed by admin; receives email alerts</td>
        <td>Not a login role—availability configured by admin; notified on new/cancelled bookings</td>
    </tr>
</table>

{{-- 2. Research Objectives --}}
<h2 class="page-break">2. Research Objectives</h2>

<h3>2.1 Primary Objectives</h3>
<ol>
    <li>To design and implement a secure, role-based web application for medical appointment scheduling.</li>
    <li>To model doctor availability using recurring weekly time windows and configurable slot durations.</li>
    <li>To provide patients with an intuitive calendar interface for discovering and reserving available slots.</li>
    <li>To prevent conflicting appointments through application-level and database-level integrity rules.</li>
    <li>To automate stakeholder communication via transactional email notifications.</li>
</ol>

<h3>2.2 Secondary Objectives</h3>
<ul>
    <li>To normalize patient contact data (10-digit phone numbers) and maintain a dedicated patient profile entity linked to authentication accounts.</li>
    <li>To support administrative search and pagination across doctors, patients, and appointments.</li>
    <li>To reuse deleted primary keys where practical through a custom Eloquent trait, keeping identifier sequences compact.</li>
    <li>To deliver a maintainable codebase aligned with Laravel conventions for future extension.</li>
</ul>

<h3>2.3 Success Criteria</h3>
<p>
    The project is considered successful when administrators can onboard doctors with weekly schedules, patients can
    book only genuinely available slots, cancellations free those slots for rebooking, notifications are dispatched
    without blocking the user flow, and unauthorized access to admin routes is denied.
</p>

{{-- 3. Proposed Idea --}}
<h2>3. Proposed Idea</h2>

<h3>3.1 Concept</h3>
<p>
    CareQueue proposes a <strong>centralized digital queue and appointment hub</strong> where clinic administrators define
    the supply of clinical time (doctor profiles + recurring availability), and patients consume that supply through
    a self-service booking channel. The name <em>CareQueue</em> reflects the intent to orderly manage patient flow into
    consultations rather than ad-hoc walk-ins.
</p>

<h3>3.2 Workflow Summary</h3>
<ol>
    <li><strong>Setup phase (Admin):</strong> Create doctor records with specialization, contact details, bio, and active status. Attach one or more weekly <code>time_slots</code> (day of week, start/end time, slot duration in minutes).</li>
    <li><strong>Discovery phase (Patient):</strong> Select a date on the calendar; the system queries active doctors, computes discrete bookable slots for that calendar day, and returns only doctors with at least one free slot (JSON API).</li>
    <li><strong>Booking phase (Patient):</strong> Choose a slot, optionally add notes, submit the booking form; server validates availability, creates a <code>confirmed</code> appointment, and emails patient and doctor.</li>
    <li><strong>Management phase:</strong> Patients view/cancel their appointments; admins view global appointment lists with search; dashboard highlights today’s load.</li>
</ol>

<h3>3.3 Differentiators</h3>
<ul>
    <li><strong>Slot generation engine:</strong> Instead of pre-materializing every slot in the database, the system derives bookable intervals from weekly templates at query time, reducing storage while staying flexible.</li>
    <li><strong>Cancellation-aware availability:</strong> Cancelled appointments do not block slots, enabling efficient reuse.</li>
    <li><strong>Same-day guard:</strong> Past time slots on the current date are excluded from availability.</li>
    <li><strong>Rich notification coverage:</strong> Separate notification classes for welcome, confirmation, cancellation, profile updates, password changes, and account deletion.</li>
</ul>

{{-- 4. Theoretical Foundations --}}
<h2 class="page-break">4. Theoretical Foundations</h2>

<h3>4.1 Software Architecture — MVC</h3>
<p>
    Laravel implements the <strong>Model–View–Controller</strong> pattern. Models (<code>User</code>, <code>Doctor</code>,
    <code>Patient</code>, <code>Appointment</code>, <code>TimeSlot</code>) encapsulate data and business rules (e.g.,
    <code>Doctor::getAvailableSlotsForDate()</code>). Controllers orchestrate HTTP requests and authorization checks.
    Blade views render HTML responses. This separation improves testability and parallel development of UI and logic.
</p>

<h3>4.2 Relational Database Theory</h3>
<p>
    The schema follows <strong>third normal form (3NF)</strong> principles: users hold authentication data; patients extend
    users with domain-specific attributes; doctors and time slots are separate entities; appointments reference users and
    doctors via foreign keys with <code>ON DELETE CASCADE</code>. An initial unique constraint on
    <code>(doctor_id, appointment_date, appointment_time)</code> prevented duplicate bookings; a later migration removed
    this constraint to allow cancelled rows while application logic enforces active-booking uniqueness.
</p>

<h3>4.3 Role-Based Access Control (RBAC)</h3>
<p>
    Users carry a <code>role</code> enum (<code>admin</code> | <code>patient</code>). The custom
    <code>AdminMiddleware</code> gates all <code>/admin/*</code> routes. Patients are redirected to the calendar;
    admins to the dashboard. This implements discretionary access control at the route level, complemented by
    resource-level checks (e.g., patients may cancel only their own appointments).
</p>

<h3>4.4 Queueing and Scheduling Theory</h3>
<p>
    From an operations-research perspective, each doctor–date–time combination represents a <strong>service channel</strong>
    with capacity one. The booking algorithm is a greedy allocation: first patient to reserve a slot claims the channel.
    Weekly recurring templates approximate <strong>cyclostationary availability</strong> common in outpatient clinics.
    Slot duration parameterizes service time granularity (default 30 minutes).
</p>

<h3>4.5 Human–Computer Interaction (HCI)</h3>
<p>
    The patient calendar uses familiar month navigation, visual selection states, and modal confirmation—reducing
    cognitive load compared to form-only interfaces. Admin tables employ search and pagination to support
    <strong>information scent</strong> when record volumes grow. Tailwind CSS provides consistent spacing, color, and
    responsive layout patterns.
</p>

<h3>4.6 Security Foundations</h3>
<ul>
    <li><strong>Authentication:</strong> Session-based login via Laravel Breeze; passwords hashed with bcrypt.</li>
    <li><strong>Authorization:</strong> Middleware and ownership checks on destructive actions.</li>
    <li><strong>Validation:</strong> Server-side request validation; CSRF tokens on forms; mass-assignment protection via <code>$fillable</code>.</li>
    <li><strong>Input constraints:</strong> Centralized <code>PhoneRules</code> enforcing exactly 10 numeric digits.</li>
</ul>

{{-- 5. Methodology --}}
<h2 class="page-break">5. Methodology</h2>

<h3>5.1 Development Approach</h3>
<p>
    The project was developed using an <strong>iterative, feature-driven</strong> approach aligned with agile principles:
    core authentication and schema first, followed by admin doctor management, patient booking flow, notifications, and
  refinements (patient table restructure, phone normalization, ID reuse trait, search features).
</p>

<h3>5.2 Requirements Analysis</h3>
<h4>Functional Requirements</h4>
<table>
    <tr><th>ID</th><th>Requirement</th><th>Implementation</th></tr>
    <tr><td>FR-01</td><td>User registration and login</td><td>Laravel Breeze; patient role assigned on register</td></tr>
    <tr><td>FR-02</td><td>Admin manages doctors</td><td><code>DoctorController</code> resource routes</td></tr>
    <tr><td>FR-03</td><td>Weekly time slots per doctor</td><td><code>TimeSlot</code> model; nested form on create/edit</td></tr>
    <tr><td>FR-04</td><td>Patient calendar booking</td><td><code>AppointmentController</code> + AJAX endpoint</td></tr>
    <tr><td>FR-05</td><td>Prevent double booking</td><td>Existence check excluding cancelled status</td></tr>
    <tr><td>FR-06</td><td>Email notifications</td><td>Laravel Notification classes + Blade mail views</td></tr>
    <tr><td>FR-07</td><td>Admin dashboard statistics</td><td><code>AdminController::dashboard()</code></td></tr>
    <tr><td>FR-08</td><td>Search and pagination</td><td>Eloquent <code>when()</code> + <code>paginate()</code></td></tr>
</table>

<h4>Non-Functional Requirements</h4>
<ul>
    <li><strong>Performance:</strong> Eager loading (<code>with()</code>) on appointment listings; indexed foreign keys.</li>
    <li><strong>Maintainability:</strong> PSR-4 autoloading, thin controllers, validation classes.</li>
    <li><strong>Portability:</strong> Supports MySQL or SQLite via Laravel database abstraction.</li>
    <li><strong>Usability:</strong> Responsive Tailwind layouts; flash messages for feedback.</li>
</ul>

<h3>5.3 Technology Selection Rationale</h3>
<table>
    <tr><th>Component</th><th>Choice</th><th>Rationale</th></tr>
    <tr><td>Framework</td><td>Laravel 12</td><td>Mature ecosystem, ORM, auth, mail, migrations</td></tr>
    <tr><td>Language</td><td>PHP 8.2+</td><td>Typed properties, performance, XAMPP compatibility</td></tr>
    <tr><td>Auth scaffolding</td><td>Laravel Breeze</td><td>Lightweight Blade stack without SPA complexity</td></tr>
    <tr><td>Front-end</td><td>Blade + Tailwind + Vite</td><td>Fast builds, utility-first styling</td></tr>
    <tr><td>PDF (report)</td><td>barryvdh/laravel-dompdf</td><td>Native integration for documentation export</td></tr>
</table>

<h3>5.4 Data Collection and Testing Methodology</h3>
<p>
    Functional verification was performed through manual test scenarios: admin login, doctor CRUD, patient registration,
    booking on various weekdays, attempted double booking, cancellation and slot reappearance, and notification logging
    (<code>MAIL_MAILER=log</code>). Automated tests exist via <strong>Pest PHP</strong> for authentication and profile
    flows (<code>tests/Feature/Auth/*</code>, <code>ProfileTest.php</code>).
</p>

<h3>5.5 Deployment Methodology</h3>
<p>
    Standard Laravel deployment: <code>composer install --optimize-autoloader --no-dev</code>,
    <code>php artisan migrate --force</code>, <code>npm run build</code>, configure <code>.env</code> for database and
    SMTP, set web server document root to <code>public/</code>, and run <code>php artisan config:cache</code> in production.
</p>

{{-- 6. System Design --}}
<h2 class="page-break">6. System Design and Implementation</h2>

<h3>6.1 Database Schema</h3>
<table>
    <tr><th>Table</th><th>Key Fields</th><th>Relationships</th></tr>
    <tr>
        <td>users</td>
        <td>id, name, email, password, role</td>
        <td>Has many appointments; has one patient profile</td>
    </tr>
    <tr>
        <td>patients</td>
        <td>patient_id (PK), user_id, email, phone</td>
        <td>Belongs to user</td>
    </tr>
    <tr>
        <td>doctors</td>
        <td>id, name, email, specialization, phone, bio, is_active</td>
        <td>Has many time_slots and appointments</td>
    </tr>
    <tr>
        <td>time_slots</td>
        <td>doctor_id, day_of_week, start_time, end_time, slot_duration, is_available</td>
        <td>Belongs to doctor</td>
    </tr>
    <tr>
        <td>appointments</td>
        <td>user_id, doctor_id, appointment_date, appointment_time, status, notes</td>
        <td>Belongs to user and doctor; status: pending, confirmed, cancelled, completed</td>
    </tr>
</table>

<h3>6.2 Slot Generation Algorithm</h3>
<p>
    For a requested date, the system determines the English day name (e.g., Monday), loads matching
    <code>time_slots</code> for the doctor, and iterates from <code>start_time</code> to <code>end_time</code> in steps of
    <code>slot_duration</code> minutes. Each candidate slot is discarded if: (a) the date is today and the slot time has
    passed; or (b) a non-cancelled appointment already exists for that doctor, date, and time. The remaining slots are
    returned to the client as JSON for display and booking.
</p>

<h3>6.3 Application Layer Structure</h3>
<table>
    <tr><th>Layer</th><th>Artifacts</th></tr>
    <tr>
        <td>Controllers</td>
        <td>AdminController, DoctorController, PatientController, AppointmentController, HomeController, ProfileController, Auth controllers</td>
    </tr>
    <tr>
        <td>Models</td>
        <td>User, Patient, Doctor, TimeSlot, Appointment + ReusesDeletedIds trait</td>
    </tr>
    <tr>
        <td>Middleware</td>
        <td>AdminMiddleware (alias: admin)</td>
    </tr>
    <tr>
        <td>Notifications</td>
        <td>AppointmentConfirmation, DoctorAppointment, cancellation variants, PatientWelcome, profile/password/account events</td>
    </tr>
    <tr>
        <td>Views</td>
        <td>admin/*, patient/*, auth/*, emails/*, layouts, components (phone-input)</td>
    </tr>
</table>

<h3>6.4 Routing Architecture</h3>
<p>Public welcome page; authenticated routes for profile; patient prefix (<code>/patient/calendar</code>, appointments, book, cancel); admin prefix with <code>admin</code> middleware (<code>/admin/dashboard</code>, doctors resource, patients resource except create/store, appointments index). Post-login home route redirects by role.</p>

<h3>6.5 Notification System</h3>
<p>
    On successful booking, <code>AppointmentConfirmationNotification</code> is sent to the patient user and
    <code>DoctorAppointmentNotification</code> to the doctor’s email (doctor model uses <code>Notifiable</code>).
    Cancellation triggers paired patient and doctor cancellation notifications. Registration sends
    <code>PatientWelcomeNotification</code>. Failures are caught and logged without failing the HTTP response.
</p>

<h3>6.6 Custom Engineering: ReusesDeletedIds</h3>
<p>
    Models using the <code>ReusesDeletedIds</code> trait assign the lowest available integer primary key on create and
    sync MySQL <code>AUTO_INCREMENT</code> after deletes. This design choice favors compact identifiers in demo and
    small-clinic deployments but is atypical for high-concurrency production systems where monotonic IDs are preferred.
</p>

{{-- 7. Results --}}
<h2 class="page-break">7. Results and Discussion</h2>

<h3>7.1 Implemented Outcomes</h3>
<p>
    The CareQueue application delivers a complete minimum viable product (MVP) for clinic appointment management.
    Administrators can seed or create multiple doctors with distinct weekly patterns (as demonstrated in
    <code>DatabaseSeeder</code> with three sample specialists). Patients receive a functional calendar with month navigation,
    doctor cards showing specialization and available times, and a modal booking form with optional notes.
</p>

<h3>7.2 Admin Module Results</h3>
<ul>
    <li>Dashboard displays total doctors, active doctors, patient count, confirmed appointment totals, today’s count, and a sorted list of today’s appointments with patient and doctor names.</li>
    <li>Doctor index supports search across name, email, specialization, and phone with pagination (10 per page).</li>
    <li>Patient index lists linked user data and appointment counts; edit and delete operations cascade appropriately.</li>
    <li>Global appointments view supports multi-field search and status-prioritized ordering.</li>
</ul>

<h3>7.3 Patient Module Results</h3>
<ul>
    <li>Registration creates both <code>User</code> and <code>Patient</code> records with validated 10-digit phone.</li>
    <li>Calendar AJAX loads available doctors only when slots exist, reducing empty states.</li>
    <li>My Appointments page supports search and status-aware sorting.</li>
    <li>Cancellation updates status to <code>cancelled</code> and triggers email workflow.</li>
</ul>

<h3>7.4 Discussion</h3>
<p>
    The architecture successfully separates <strong>availability templates</strong> (weekly time slots) from
    <strong>concrete bookings</strong> (appointments), which is the correct modeling decision for outpatient scheduling.
    Excluding cancelled appointments from occupancy checks mirrors real-world practice where cancelled slots should
    re-enter the pool immediately.
</p>
<p>
    The choice not to grant doctors interactive logins simplifies the MVP but limits doctor self-service reschedule
    capabilities—discussed further under future scope. Email-asynchronous notification with try/catch logging is
    pragmatic for development; production should use queued mail (<code>ShouldQueue</code>) to improve response times
    under load.
</p>
<p>
    Removing the database unique constraint on appointment slots shifts integrity responsibility entirely to application
    code; this is acceptable when cancellation rows must coexist historically but requires careful concurrency handling
    if multiple patients book simultaneously—a known limitation for single-server deployments without row locking.
</p>

{{-- 8. Merits and Limitations --}}
<h2>8. Merits and Limitations</h2>

<h3>8.1 Merits</h3>
<ul>
    <li><strong>Open, maintainable stack:</strong> Laravel’s conventions, migrations, and Blade ecosystem lower onboarding cost for PHP developers.</li>
    <li><strong>End-to-end workflow:</strong> Covers admin setup, patient booking, cancellation, and notifications in one cohesive package.</li>
    <li><strong>Flexible scheduling:</strong> Per-doctor slot durations and multi-block daily schedules (morning/afternoon) are supported.</li>
    <li><strong>Security baseline:</strong> Breeze authentication, CSRF, password hashing, admin middleware, and ownership checks on cancellation.</li>
    <li><strong>User experience:</strong> Visual calendar, search, pagination, flash feedback, and dedicated email templates.</li>
    <li><strong>Developer ergonomics:</strong> Seed data, log mail driver, Vite hot reload, and Pest test scaffolding.</li>
</ul>

<h3>8.2 Limitations</h3>
<ul>
    <li><strong>No doctor portal:</strong> Doctors cannot log in to manage their own schedules or appointments.</li>
    <li><strong>Concurrency:</strong> Race conditions on popular slots are not addressed with database transactions or locks.</li>
    <li><strong>Single-tenant:</strong> No multi-clinic or hospital-branch isolation.</li>
    <li><strong>No payment or insurance integration.</strong></li>
    <li><strong>Limited appointment states:</strong> No automated reminders, waitlists, or telemedicine links.</li>
    <li><strong>Testing coverage:</strong> Automated tests focus on auth/profile; booking logic lacks dedicated feature tests.</li>
    <li><strong>Mobile app absence:</strong> Web-only; no native iOS/Android client.</li>
    <li><strong>Reporting:</strong> No analytics export beyond this documentation PDF generator.</li>
</ul>

{{-- 9. Future Scope --}}
<h2 class="page-break">9. Scope for Future Development</h2>

<ol>
    <li><strong>Doctor authentication portal:</strong> Allow doctors to view schedules, mark appointments completed, and block leave days.</li>
    <li><strong>SMS/WhatsApp reminders:</strong> Integrate Twilio or similar for appointment reminders 24 hours before visit.</li>
    <li><strong>Queue display:</strong> Real-time “now serving” board for waiting room TVs using Laravel Echo and WebSockets.</li>
    <li><strong>Multi-tenancy:</strong> Support multiple clinics with isolated data via tenant scopes or separate databases.</li>
    <li><strong>Payment gateway:</strong> Optional consultation fees at booking time (Razorpay, Stripe).</li>
    <li><strong>REST/JSON API:</strong> Mobile app backend with Laravel Sanctum token authentication.</li>
    <li><strong>Advanced scheduling:</strong> Holiday calendars, emergency slots, overbooking rules, and specialty-based routing.</li>
    <li><strong>Audit trail:</strong> Log all appointment state transitions for compliance (HIPAA-aligned practices if deployed in regulated markets).</li>
    <li><strong>Queued notifications:</strong> Redis + Horizon for scalable mail delivery.</li>
    <li><strong>Business intelligence:</strong> Charts for no-show rates, peak hours, and doctor utilization.</li>
</ol>

{{-- 10. Conclusion --}}
<h2>10. Conclusion</h2>
<p>
    CareQueue demonstrates that a robust patient appointment system can be engineered efficiently using modern PHP and
    Laravel tooling. By combining role-based access control, recurring availability templates, dynamic slot computation,
    and event-driven email notifications, the project addresses core pain points in manual clinic scheduling. The
    implementation is structured for clarity—distinct models, focused controllers, and a rich set of Blade views and mail
    templates—making it a suitable foundation for academic demonstration, portfolio presentation, or incremental
    commercial hardening.
</p>
<p>
    While limitations remain in concurrency safety, doctor-facing features, and enterprise multi-tenancy, the current
    system successfully meets its primary objectives: centralized administration, patient self-service booking, conflict
    reduction, and automated communication. Future iterations should prioritize queued jobs, doctor portals, and API
    layers to scale from MVP to production-grade healthcare operations software.
</p>

{{-- Appendix --}}
<h2 class="page-break">Appendix A: Project Directory Structure (Summary)</h2>
<table>
    <tr><th>Path</th><th>Purpose</th></tr>
    <tr><td>app/Http/Controllers/</td><td>HTTP request handlers (Admin, Doctor, Patient, Appointment, Auth, Profile)</td></tr>
    <tr><td>app/Models/</td><td>Eloquent domain models and ReusesDeletedIds concern</td></tr>
    <tr><td>app/Notifications/</td><td>Mail notification classes</td></tr>
    <tr><td>app/Validation/PhoneRules.php</td><td>Shared phone validation rules</td></tr>
    <tr><td>database/migrations/</td><td>Schema versioning (users, doctors, patients, time_slots, appointments)</td></tr>
    <tr><td>database/seeders/DatabaseSeeder.php</td><td>Admin user and sample doctors with time slots</td></tr>
    <tr><td>resources/views/</td><td>Blade UI and email templates</td></tr>
    <tr><td>routes/web.php</td><td>Web route definitions</td></tr>
    <tr><td>tests/</td><td>Pest feature and unit tests</td></tr>
    <tr><td>public/</td><td>Web root; compiled Vite assets in public/build</td></tr>
</table>

<h2>Appendix B: Default Setup Commands</h2>
<pre class="mono" style="white-space: pre-wrap; font-size: 9pt; background: #f5f5f5; padding: 10px;">
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
</pre>

<h2>Appendix C: Regenerating This Report</h2>
<p>Run the following Artisan command from the project root:</p>
<pre class="mono" style="white-space: pre-wrap; font-size: 9pt; background: #f5f5f5; padding: 10px;">
php artisan carequeue:project-report
</pre>
<p>Output default location: <code>docs/CareQueue_Project_Report.pdf</code></p>

<div class="footer-note">
    This document was auto-generated from the CareQueue Laravel codebase analysis.
    Generated on {{ $generatedAt }}.
</div>

</body>
</html>
