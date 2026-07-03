<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #dc2626; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f9fafb; padding: 30px; border: 1px solid #e5e7eb; border-top: none; border-radius: 0 0 8px 8px; }
        .detail { margin: 15px 0; padding: 10px; background: white; border-radius: 4px; }
        .label { font-weight: bold; color: #6b7280; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Appointment Cancelled</h1>
    </div>
    <div class="content">
        <p>Dear Dr. {{ $appointment->doctor->name }},</p>
        <p>A patient has cancelled their appointment with you. Here are the details of the cancelled appointment:</p>

        <div class="detail">
            <span class="label">Patient:</span> {{ $appointment->user->name }}
        </div>
        <div class="detail">
            <span class="label">Patient Email:</span> {{ $appointment->user->email }}
        </div>
        <div class="detail">
            <span class="label">Date:</span> {{ $appointment->appointment_date->format('l, F j, Y') }}
        </div>
        <div class="detail">
            <span class="label">Time:</span> {{ date('h:i A', strtotime($appointment->appointment_time)) }}
        </div>
        @if($appointment->notes)
        <div class="detail">
            <span class="label">Patient Notes:</span> {{ $appointment->notes }}
        </div>
        @endif

        <p>This time slot is now available for other patients.</p>
    </div>
</body>
</html>
