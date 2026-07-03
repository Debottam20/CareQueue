<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CareQueue — API &amp; HTTP Endpoints Reference</title>
    <style>
        @page { margin: 1.8cm 2cm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9.5pt; line-height: 1.45; color: #1a1a1a; }
        .cover { text-align: center; padding-top: 100px; page-break-after: always; }
        .cover h1 { font-size: 24pt; color: #0f4c81; margin-bottom: 6px; }
        .cover .sub { font-size: 13pt; color: #444; }
        .cover .meta { font-size: 10pt; color: #555; margin-top: 50px; }
        h2 { font-size: 14pt; color: #0f4c81; border-bottom: 2px solid #0f4c81; padding-bottom: 3px; margin: 18px 0 8px 0; page-break-after: avoid; }
        h3 { font-size: 11pt; color: #1e5a8a; margin: 12px 0 6px 0; }
        p { margin: 0 0 6px 0; }
        table { width: 100%; border-collapse: collapse; margin: 6px 0 12px 0; font-size: 8.5pt; }
        th, td { border: 1px solid #aaa; padding: 4px 5px; vertical-align: top; text-align: left; }
        th { background: #e8f0f8; font-weight: bold; }
        code, .mono { font-family: DejaVu Sans Mono, monospace; font-size: 8pt; background: #f2f2f2; }
        .badge { display: inline-block; padding: 1px 5px; border-radius: 3px; font-size: 7.5pt; font-weight: bold; color: #fff; }
        .get { background: #2e7d32; }
        .post { background: #1565c0; }
        .put { background: #ef6c00; }
        .patch { background: #7b1fa2; }
        .delete { background: #c62828; }
        .json { background: #00695c; }
        .html { background: #455a64; }
        .redirect { background: #5d4037; }
        .endpoint-block { page-break-inside: avoid; margin-bottom: 10px; border: 1px solid #ccc; padding: 8px; background: #fafafa; }
        .endpoint-title { font-size: 10pt; font-weight: bold; margin-bottom: 4px; }
        pre { font-family: DejaVu Sans Mono, monospace; font-size: 7.5pt; background: #f0f0f0; padding: 6px; white-space: pre-wrap; margin: 4px 0; }
        .note { background: #fff8e1; border-left: 3px solid #f9a825; padding: 6px 8px; margin: 8px 0; font-size: 9pt; }
        .toc { page-break-after: always; }
        .toc li { margin-bottom: 3px; }
    </style>
</head>
<body>

<div class="cover">
    <h1>CareQueue</h1>
    <p class="sub">HTTP Endpoints &amp; API Reference</p>
    <p class="meta">
        Base URL: <strong>{{ $baseUrl }}</strong><br>
        Total application routes: <strong>41</strong> (documented below)<br>
        Generated: {{ $generatedAt }}
    </p>
</div>

<div class="toc">
    <h2>Table of Contents</h2>
    <ol>
        <li>Overview &amp; Authentication</li>
        <li>Public Routes</li>
        <li>Authentication Routes (Guest)</li>
        <li>Authentication Routes (Authenticated)</li>
        <li>Profile Routes</li>
        <li>Patient Routes</li>
        <li>Admin Routes</li>
        <li>System Routes</li>
        <li>Quick Reference Table (All Endpoints)</li>
    </ol>
</div>

<h2>1. Overview &amp; Authentication</h2>

<div class="note">
    <strong>Important:</strong> CareQueue does not expose a separate <code>routes/api.php</code> REST API.
    All endpoints are <strong>web routes</strong> using session-based authentication (Laravel Breeze).
    Most responses are <span class="badge html">HTML</span> views or <span class="badge redirect">302 Redirects</span>.
    Only <strong>GET /patient/available-doctors</strong> returns <span class="badge json">JSON</span> for AJAX.
</div>

<h3>1.1 Global Conventions</h3>
<table>
    <tr><th>Item</th><th>Detail</th></tr>
    <tr><td>Base URL</td><td><code>{{ $baseUrl }}</code> (from <code>APP_URL</code> in <code>.env</code>)</td></tr>
    <tr><td>Content-Type (forms)</td><td><code>application/x-www-form-urlencoded</code> or <code>multipart/form-data</code></td></tr>
    <tr><td>CSRF</td><td>Required on POST, PUT, PATCH, DELETE — include <code>_token</code> field or <code>X-XSRF-TOKEN</code> header (from cookie)</td></tr>
    <tr><td>Session cookie</td><td><code>laravel_session</code> — set after successful login</td></tr>
    <tr><td>Roles</td><td><code>admin</code> | <code>patient</code> (stored on <code>users.role</code>)</td></tr>
    <tr><td>Admin access</td><td>Routes under <code>/admin/*</code> require <code>auth</code> + <code>admin</code> middleware</td></tr>
</table>

<h3>1.2 Middleware Legend</h3>
<table>
    <tr><th>Middleware</th><th>Meaning</th></tr>
    <tr><td><em>(none)</em></td><td>Public — no login required</td></tr>
    <tr><td>guest</td><td>Only for unauthenticated users</td></tr>
    <tr><td>auth</td><td>Must be logged in</td></tr>
    <tr><td>verified</td><td>Email must be verified (used on <code>/home</code>)</td></tr>
    <tr><td>admin</td><td>User role must be <code>admin</code></td></tr>
    <tr><td>signed</td><td>Signed URL validation (email verification link)</td></tr>
    <tr><td>throttle:6,1</td><td>Max 6 requests per minute</td></tr>
</table>

<h2 class="page-break">2. Public Routes</h2>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge get">GET</span> / &nbsp; <code>welcome</code></div>
    <table>
        <tr><th>Controller</th><td>Closure — returns <code>welcome</code> Blade view</td></tr>
        <tr><th>Auth</th><td>None</td></tr>
        <tr><th>Response</th><td>200 HTML — landing page</td></tr>
    </table>
</div>

<h2>3. Authentication Routes (Guest)</h2>
<p>Middleware: <code>guest</code> — redirects authenticated users away.</p>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge get">GET</span> /register &nbsp; <code>register</code></div>
    <table>
        <tr><th>Controller</th><td><code>RegisteredUserController@create</code></td></tr>
        <tr><th>Response</th><td>200 HTML — registration form</td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge post">POST</span> /register</div>
    <table>
        <tr><th>Controller</th><td><code>RegisteredUserController@store</code></td></tr>
        <tr><th>Body parameters</th><td>
            <code>name</code> (required, string, max 255)<br>
            <code>email</code> (required, unique, email)<br>
            <code>phone</code> (required, exactly 10 digits)<br>
            <code>password</code> (required, confirmed, Laravel default rules)<br>
            <code>password_confirmation</code>
        </td></tr>
        <tr><th>Side effects</th><td>Creates <code>User</code> (role: patient) + <code>Patient</code> record; sends welcome email; logs user in</td></tr>
        <tr><th>Success</th><td>302 redirect to <code>/home</code></td></tr>
        <tr><th>Errors</th><td>422 validation errors (HTML form)</td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge get">GET</span> /login &nbsp; <code>login</code></div>
    <table>
        <tr><th>Controller</th><td><code>AuthenticatedSessionController@create</code></td></tr>
        <tr><th>Response</th><td>200 HTML — login form</td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge post">POST</span> /login</div>
    <table>
        <tr><th>Controller</th><td><code>AuthenticatedSessionController@store</code></td></tr>
        <tr><th>Body parameters</th><td>
            <code>email</code> (required, email)<br>
            <code>password</code> (required)<br>
            <code>remember</code> (optional, boolean checkbox)
        </td></tr>
        <tr><th>Rate limit</th><td>5 failed attempts per email+IP, then throttled</td></tr>
        <tr><th>Success</th><td>302 redirect to intended URL or <code>/home</code></td></tr>
        <tr><th>Errors</th><td>422 — invalid credentials message on <code>email</code></td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge get">GET</span> /forgot-password &nbsp; <code>password.request</code></div>
    <table>
        <tr><th>Controller</th><td><code>PasswordResetLinkController@create</code></td></tr>
        <tr><th>Response</th><td>200 HTML</td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge post">POST</span> /forgot-password &nbsp; <code>password.email</code></div>
    <table>
        <tr><th>Controller</th><td><code>PasswordResetLinkController@store</code></td></tr>
        <tr><th>Body</th><td><code>email</code> (required, email)</td></tr>
        <tr><th>Success</th><td>302 back with status flash message</td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge get">GET</span> /reset-password/{token} &nbsp; <code>password.reset</code></div>
    <table>
        <tr><th>URI params</th><td><code>token</code> — password reset token from email</td></tr>
        <tr><th>Query</th><td><code>email</code> (typically passed as query string)</td></tr>
        <tr><th>Controller</th><td><code>NewPasswordController@create</code></td></tr>
        <tr><th>Response</th><td>200 HTML — reset password form</td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge post">POST</span> /reset-password &nbsp; <code>password.store</code></div>
    <table>
        <tr><th>Controller</th><td><code>NewPasswordController@store</code></td></tr>
        <tr><th>Body</th><td>
            <code>token</code> (required)<br>
            <code>email</code> (required, email)<br>
            <code>password</code> (required, confirmed)<br>
            <code>password_confirmation</code>
        </td></tr>
        <tr><th>Success</th><td>302 redirect to <code>/login</code> with status</td></tr>
    </table>
</div>

<h2 class="page-break">4. Authentication Routes (Authenticated)</h2>
<p>Middleware: <code>auth</code></p>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge post">POST</span> /logout &nbsp; <code>logout</code></div>
    <table>
        <tr><th>Controller</th><td><code>AuthenticatedSessionController@destroy</code></td></tr>
        <tr><th>Success</th><td>302 redirect to <code>/</code></td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge get">GET</span> /verify-email &nbsp; <code>verification.notice</code></div>
    <table>
        <tr><th>Controller</th><td><code>EmailVerificationPromptController</code></td></tr>
        <tr><th>Response</th><td>HTML prompt or redirect if already verified</td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge get">GET</span> /verify-email/{id}/{hash} &nbsp; <code>verification.verify</code></div>
    <table>
        <tr><th>Middleware</th><td>auth, signed, throttle:6,1</td></tr>
        <tr><th>URI params</th><td><code>id</code> (user ID), <code>hash</code> (email hash)</td></tr>
        <tr><th>Controller</th><td><code>VerifyEmailController</code></td></tr>
        <tr><th>Success</th><td>302 redirect to <code>/home</code> with <code>verified=1</code></td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge post">POST</span> /email/verification-notification &nbsp; <code>verification.send</code></div>
    <table>
        <tr><th>Middleware</th><td>auth, throttle:6,1</td></tr>
        <tr><th>Controller</th><td><code>EmailVerificationNotificationController@store</code></td></tr>
        <tr><th>Success</th><td>302 back with status</td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge get">GET</span> /confirm-password &nbsp; <code>password.confirm</code></div>
    <table>
        <tr><th>Controller</th><td><code>ConfirmablePasswordController@show</code></td></tr>
        <tr><th>Response</th><td>200 HTML</td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge post">POST</span> /confirm-password</div>
    <table>
        <tr><th>Controller</th><td><code>ConfirmablePasswordController@store</code></td></tr>
        <tr><th>Body</th><td><code>password</code> (required, must match current password)</td></tr>
        <tr><th>Success</th><td>302 redirect to intended URL</td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge put">PUT</span> /password &nbsp; <code>password.update</code></div>
    <table>
        <tr><th>Controller</th><td><code>PasswordController@update</code></td></tr>
        <tr><th>Body</th><td>
            <code>current_password</code> (required)<br>
            <code>password</code> (required, confirmed, default rules)<br>
            <code>password_confirmation</code>
        </td></tr>
        <tr><th>Success</th><td>302 back with <code>password-updated</code> status; patient gets email notification</td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge get">GET</span> /home &nbsp; <code>home</code></div>
    <table>
        <tr><th>Middleware</th><td>auth, verified</td></tr>
        <tr><th>Controller</th><td><code>HomeController@index</code></td></tr>
        <tr><th>Success</th><td>302 — admin → <code>/admin/dashboard</code>; patient → <code>/patient/calendar</code></td></tr>
    </table>
</div>

<h2 class="page-break">5. Profile Routes</h2>
<p>Middleware: <code>auth</code></p>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge get">GET</span> /profile &nbsp; <code>profile.edit</code></div>
    <table>
        <tr><th>Controller</th><td><code>ProfileController@edit</code></td></tr>
        <tr><th>Response</th><td>200 HTML — profile edit form (includes phone for patients)</td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge patch">PATCH</span> /profile &nbsp; <code>profile.update</code></div>
    <table>
        <tr><th>Controller</th><td><code>ProfileController@update</code></td></tr>
        <tr><th>Body</th><td>
            <code>name</code> (required)<br>
            <code>email</code> (required, unique except current user)<br>
            <code>phone</code> (required for patients — 10 digits)
        </td></tr>
        <tr><th>Success</th><td>302 to <code>/profile</code> with <code>profile-updated</code> status</td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge delete">DELETE</span> /profile &nbsp; <code>profile.destroy</code></div>
    <table>
        <tr><th>Controller</th><td><code>ProfileController@destroy</code></td></tr>
        <tr><th>Body</th><td><code>password</code> (required, current_password)</td></tr>
        <tr><th>Success</th><td>Logs out, deletes user, 302 to <code>/</code></td></tr>
    </table>
</div>

<h2>6. Patient Routes</h2>
<p>Middleware: <code>auth</code> — intended for users with role <code>patient</code> (no extra middleware enforced).</p>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge get">GET</span> /patient/calendar &nbsp; <code>patient.calendar</code></div>
    <table>
        <tr><th>Controller</th><td><code>AppointmentController@calendar</code></td></tr>
        <tr><th>Response</th><td>200 HTML — interactive appointment calendar</td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge get">GET</span> /patient/available-doctors &nbsp; <code>patient.available-doctors</code> &nbsp; <span class="badge json">JSON</span></div>
    <table>
        <tr><th>Controller</th><td><code>AppointmentController@getAvailableDoctors</code></td></tr>
        <tr><th>Query parameters</th><td><code>date</code> (required) — format <code>YYYY-MM-DD</code></td></tr>
        <tr><th>Headers</th><td>Accept: application/json recommended; requires session auth + CSRF for browser AJAX</td></tr>
        <tr><th>Success 200</th><td>JSON array of doctors with available slots</td></tr>
        <tr><th>Error 400</th><td><code>{"error": "Date is required"}</code> if <code>date</code> missing</td></tr>
    </table>
    <p><strong>Example request:</strong></p>
    <pre>GET {{ $baseUrl }}/patient/available-doctors?date=2026-06-15</pre>
    <p><strong>Example response (200):</strong></p>
    <pre>[
  {
    "id": 1,
    "name": "Sunita Ghosh",
    "specialization": "Cardiologist",
    "email": "sunita.ghosh@hospital.com",
    "phone": "9876543210",
    "bio": "Experienced cardiologist...",
    "available_slots": ["09:00:00", "09:30:00", "10:00:00"]
  }
]</pre>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge post">POST</span> /patient/book-appointment &nbsp; <code>patient.book-appointment</code></div>
    <table>
        <tr><th>Controller</th><td><code>AppointmentController@book</code></td></tr>
        <tr><th>Body</th><td>
            <code>doctor_id</code> (required, exists:doctors,id)<br>
            <code>appointment_date</code> (required, date, &gt;= today)<br>
            <code>appointment_time</code> (required, time e.g. 09:00:00)<br>
            <code>notes</code> (optional, string)
        </td></tr>
        <tr><th>Business rules</th><td>Rejects if slot already booked (non-cancelled); creates appointment with status <code>confirmed</code></td></tr>
        <tr><th>Notifications</th><td>Patient confirmation email + doctor notification email</td></tr>
        <tr><th>Success</th><td>302 to <code>/patient/appointments</code> with success flash</td></tr>
        <tr><th>Conflict</th><td>302 back with error: slot no longer available</td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge get">GET</span> /patient/appointments &nbsp; <code>patient.appointments</code></div>
    <table>
        <tr><th>Controller</th><td><code>AppointmentController@myAppointments</code></td></tr>
        <tr><th>Query</th><td><code>search</code> (optional) — filters status, notes, doctor name/specialization</td></tr>
        <tr><th>Response</th><td>200 HTML — paginated list (10 per page)</td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge post">POST</span> /patient/appointments/{appointment}/cancel &nbsp; <code>patient.cancel-appointment</code></div>
    <table>
        <tr><th>URI params</th><td><code>appointment</code> — appointment ID (route model binding)</td></tr>
        <tr><th>Controller</th><td><code>AppointmentController@cancel</code></td></tr>
        <tr><th>Authorization</th><td>403 if appointment does not belong to authenticated user</td></tr>
        <tr><th>Action</th><td>Sets <code>status</code> to <code>cancelled</code>; emails patient and doctor</td></tr>
        <tr><th>Success</th><td>302 back with success flash</td></tr>
    </table>
</div>

<h2 class="page-break">7. Admin Routes</h2>
<p>Middleware: <code>auth</code> + <code>admin</code> — returns <strong>403 Unauthorized</strong> for non-admin users.</p>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge get">GET</span> /admin/dashboard &nbsp; <code>admin.dashboard</code></div>
    <table>
        <tr><th>Controller</th><td><code>AdminController@dashboard</code></td></tr>
        <tr><th>Response</th><td>200 HTML — stats: doctors, patients, appointments, today’s schedule</td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge get">GET</span> /admin/appointments &nbsp; <code>admin.appointments</code></div>
    <table>
        <tr><th>Controller</th><td><code>AdminController@appointments</code></td></tr>
        <tr><th>Query</th><td><code>search</code> (optional), <code>page</code> (pagination, 20 per page)</td></tr>
        <tr><th>Response</th><td>200 HTML — all appointments with user &amp; doctor</td></tr>
    </table>
</div>

<h3>7.1 Doctors Resource — <code>admin.doctors.*</code></h3>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge get">GET</span> /admin/doctors &nbsp; <code>admin.doctors.index</code></div>
    <table>
        <tr><th>Query</th><td><code>search</code>, <code>page</code> (10 per page)</td></tr>
        <tr><th>Controller</th><td><code>DoctorController@index</code></td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge get">GET</span> /admin/doctors/create &nbsp; <code>admin.doctors.create</code></div>
    <table><tr><th>Response</th><td>200 HTML — create doctor + time slots form</td></tr></table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge post">POST</span> /admin/doctors &nbsp; <code>admin.doctors.store</code></div>
    <table>
        <tr><th>Controller</th><td><code>DoctorController@store</code></td></tr>
        <tr><th>Body</th><td>
            <code>name</code>, <code>email</code> (unique), <code>specialization</code> (required)<br>
            <code>phone</code> (optional, 10 digits), <code>bio</code> (optional)<br>
            <code>is_active</code> (boolean, default true)<br>
            <code>time_slots[]</code> — array of: <code>day_of_week</code>, <code>start_time</code>, <code>end_time</code>, <code>slot_duration</code> (default 30)
        </td></tr>
        <tr><th>Success</th><td>302 to <code>/admin/doctors</code></td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge get">GET</span> /admin/doctors/{doctor} &nbsp; <code>admin.doctors.show</code></div>
    <table><tr><th>Action</th><td>302 redirect to <code>admin.doctors.edit</code></td></tr></table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge get">GET</span> /admin/doctors/{doctor}/edit &nbsp; <code>admin.doctors.edit</code></div>
    <table><tr><th>Controller</th><td><code>DoctorController@edit</code> — HTML form with existing time slots</td></tr></table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge put">PUT</span> / <span class="badge patch">PATCH</span> /admin/doctors/{doctor} &nbsp; <code>admin.doctors.update</code></div>
    <table>
        <tr><th>Controller</th><td><code>DoctorController@update</code></td></tr>
        <tr><th>Body</th><td>Same as store; <code>email</code> unique except current doctor; replaces all time slots</td></tr>
        <tr><th>Method spoofing</th><td>HTML forms use <code>_method=PUT</code> hidden field</td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge delete">DELETE</span> /admin/doctors/{doctor} &nbsp; <code>admin.doctors.destroy</code></div>
    <table>
        <tr><th>Controller</th><td><code>DoctorController@destroy</code></td></tr>
        <tr><th>Success</th><td>302 to doctors index; cascades related time slots/appointments per FK</td></tr>
    </table>
</div>

<h3>7.2 Patients Resource — <code>admin.patients.*</code> (no create/store)</h3>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge get">GET</span> /admin/patients &nbsp; <code>admin.patients.index</code></div>
    <table>
        <tr><th>Query</th><td><code>search</code> (name, email, phone), <code>page</code></td></tr>
        <tr><th>Controller</th><td><code>PatientController@index</code></td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge get">GET</span> /admin/patients/{patient} &nbsp; <code>admin.patients.show</code></div>
    <table><tr><th>Action</th><td>302 redirect to edit (<code>patient</code> = patient_id)</td></tr></table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge get">GET</span> /admin/patients/{patient}/edit &nbsp; <code>admin.patients.edit</code></div>
    <table><tr><th>Controller</th><td><code>PatientController@edit</code></td></tr></table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge put">PUT</span> / <span class="badge patch">PATCH</span> /admin/patients/{patient} &nbsp; <code>admin.patients.update</code></div>
    <table>
        <tr><th>Body</th><td><code>name</code>, <code>email</code> (unique on users), <code>phone</code> (10 digits, required)</td></tr>
        <tr><th>Controller</th><td><code>PatientController@update</code></td></tr>
    </table>
</div>

<div class="endpoint-block">
    <div class="endpoint-title"><span class="badge delete">DELETE</span> /admin/patients/{patient} &nbsp; <code>admin.patients.destroy</code></div>
    <table>
        <tr><th>Controller</th><td><code>PatientController@destroy</code> — deletes linked user (cascades patient)</td></tr>
    </table>
</div>

<h2 class="page-break">8. System Routes</h2>

<table>
    <tr><th>Method</th><th>URI</th><th>Description</th></tr>
    <tr><td><span class="badge get">GET</span></td><td>/up</td><td>Laravel health check — returns 200 if application is bootable</td></tr>
    <tr><td><span class="badge get">GET</span></td><td>/storage/{path}</td><td>Serves files from storage (if linked) — <code>storage.local</code></td></tr>
</table>

<h2>9. Quick Reference — All Endpoints</h2>

<table>
    <tr>
        <th style="width:8%">Method</th>
        <th style="width:32%">URI</th>
        <th style="width:22%">Route Name</th>
        <th style="width:18%">Middleware</th>
        <th style="width:20%">Response</th>
    </tr>
    <tr><td>GET</td><td>/</td><td>welcome</td><td>—</td><td>HTML</td></tr>
    <tr><td>GET</td><td>/home</td><td>home</td><td>auth, verified</td><td>Redirect</td></tr>
    <tr><td>GET</td><td>/register</td><td>register</td><td>guest</td><td>HTML</td></tr>
    <tr><td>POST</td><td>/register</td><td>—</td><td>guest</td><td>Redirect</td></tr>
    <tr><td>GET</td><td>/login</td><td>login</td><td>guest</td><td>HTML</td></tr>
    <tr><td>POST</td><td>/login</td><td>—</td><td>guest</td><td>Redirect</td></tr>
    <tr><td>POST</td><td>/logout</td><td>logout</td><td>auth</td><td>Redirect</td></tr>
    <tr><td>GET</td><td>/forgot-password</td><td>password.request</td><td>guest</td><td>HTML</td></tr>
    <tr><td>POST</td><td>/forgot-password</td><td>password.email</td><td>guest</td><td>Redirect</td></tr>
    <tr><td>GET</td><td>/reset-password/{token}</td><td>password.reset</td><td>guest</td><td>HTML</td></tr>
    <tr><td>POST</td><td>/reset-password</td><td>password.store</td><td>guest</td><td>Redirect</td></tr>
    <tr><td>GET</td><td>/verify-email</td><td>verification.notice</td><td>auth</td><td>HTML</td></tr>
    <tr><td>GET</td><td>/verify-email/{id}/{hash}</td><td>verification.verify</td><td>auth, signed</td><td>Redirect</td></tr>
    <tr><td>POST</td><td>/email/verification-notification</td><td>verification.send</td><td>auth, throttle</td><td>Redirect</td></tr>
    <tr><td>GET</td><td>/confirm-password</td><td>password.confirm</td><td>auth</td><td>HTML</td></tr>
    <tr><td>POST</td><td>/confirm-password</td><td>—</td><td>auth</td><td>Redirect</td></tr>
    <tr><td>PUT</td><td>/password</td><td>password.update</td><td>auth</td><td>Redirect</td></tr>
    <tr><td>GET</td><td>/profile</td><td>profile.edit</td><td>auth</td><td>HTML</td></tr>
    <tr><td>PATCH</td><td>/profile</td><td>profile.update</td><td>auth</td><td>Redirect</td></tr>
    <tr><td>DELETE</td><td>/profile</td><td>profile.destroy</td><td>auth</td><td>Redirect</td></tr>
    <tr><td>GET</td><td>/patient/calendar</td><td>patient.calendar</td><td>auth</td><td>HTML</td></tr>
    <tr><td>GET</td><td>/patient/appointments</td><td>patient.appointments</td><td>auth</td><td>HTML</td></tr>
    <tr><td>GET</td><td>/patient/available-doctors</td><td>patient.available-doctors</td><td>auth</td><td><strong>JSON</strong></td></tr>
    <tr><td>POST</td><td>/patient/book-appointment</td><td>patient.book-appointment</td><td>auth</td><td>Redirect</td></tr>
    <tr><td>POST</td><td>/patient/appointments/{id}/cancel</td><td>patient.cancel-appointment</td><td>auth</td><td>Redirect</td></tr>
    <tr><td>GET</td><td>/admin/dashboard</td><td>admin.dashboard</td><td>auth, admin</td><td>HTML</td></tr>
    <tr><td>GET</td><td>/admin/appointments</td><td>admin.appointments</td><td>auth, admin</td><td>HTML</td></tr>
    <tr><td>GET</td><td>/admin/doctors</td><td>admin.doctors.index</td><td>auth, admin</td><td>HTML</td></tr>
    <tr><td>GET</td><td>/admin/doctors/create</td><td>admin.doctors.create</td><td>auth, admin</td><td>HTML</td></tr>
    <tr><td>POST</td><td>/admin/doctors</td><td>admin.doctors.store</td><td>auth, admin</td><td>Redirect</td></tr>
    <tr><td>GET</td><td>/admin/doctors/{doctor}</td><td>admin.doctors.show</td><td>auth, admin</td><td>Redirect</td></tr>
    <tr><td>GET</td><td>/admin/doctors/{doctor}/edit</td><td>admin.doctors.edit</td><td>auth, admin</td><td>HTML</td></tr>
    <tr><td>PUT/PATCH</td><td>/admin/doctors/{doctor}</td><td>admin.doctors.update</td><td>auth, admin</td><td>Redirect</td></tr>
    <tr><td>DELETE</td><td>/admin/doctors/{doctor}</td><td>admin.doctors.destroy</td><td>auth, admin</td><td>Redirect</td></tr>
    <tr><td>GET</td><td>/admin/patients</td><td>admin.patients.index</td><td>auth, admin</td><td>HTML</td></tr>
    <tr><td>GET</td><td>/admin/patients/{patient}</td><td>admin.patients.show</td><td>auth, admin</td><td>Redirect</td></tr>
    <tr><td>GET</td><td>/admin/patients/{patient}/edit</td><td>admin.patients.edit</td><td>auth, admin</td><td>HTML</td></tr>
    <tr><td>PUT/PATCH</td><td>/admin/patients/{patient}</td><td>admin.patients.update</td><td>auth, admin</td><td>Redirect</td></tr>
    <tr><td>DELETE</td><td>/admin/patients/{patient}</td><td>admin.patients.destroy</td><td>auth, admin</td><td>Redirect</td></tr>
    <tr><td>GET</td><td>/up</td><td>—</td><td>—</td><td>Health JSON/HTML</td></tr>
    <tr><td>GET</td><td>/storage/{path}</td><td>storage.local</td><td>—</td><td>File</td></tr>
</table>

<p style="margin-top:20px; font-size:8.5pt; color:#666; border-top:1px solid #ccc; padding-top:8px;">
    Regenerate: <code>php artisan carequeue:api-endpoints-pdf</code> &nbsp;|&nbsp; Generated: {{ $generatedAt }}
</p>

</body>
</html>
