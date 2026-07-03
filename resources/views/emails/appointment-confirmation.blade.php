<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #2563eb; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f9fafb; padding: 30px; border: 1px solid #e5e7eb; border-top: none; border-radius: 0 0 8px 8px; }
        .detail { margin: 15px 0; padding: 10px; background: white; border-radius: 4px; }
        .label { font-weight: bold; color: #6b7280; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Appointment Confirmed</h1>
    </div>
    <div class="content">
        <p>Dear {{ $appointment->user->name }},</p>
        <p>Your appointment has been successfully booked. Here are the details:</p>

        <div class="detail">
            <span class="label">Doctor:</span> Dr. {{ $appointment->doctor->name }}
        </div>
        <div class="detail">
            <span class="label">Specialization:</span> {{ $appointment->doctor->specialization }}
        </div>
        <div class="detail">
            <span class="label">Date:</span> {{ $appointment->appointment_date->format('l, F j, Y') }}
        </div>
        <div class="detail">
            <span class="label">Time:</span> {{ date('h:i A', strtotime($appointment->appointment_time)) }}
        </div>
        @if($appointment->notes)
        <div class="detail">
            <span class="label">Notes:</span> {{ $appointment->notes }}
        </div>
        @endif

        <p>Please arrive 10 minutes before your scheduled time.</p>
        <p>Thank you for choosing our medical center.</p>
    </div>
</body>
</html>
