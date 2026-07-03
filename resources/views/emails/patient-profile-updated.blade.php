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
        <h1>Profile Updated</h1>
    </div>
    <div class="content">
        <p>Dear {{ $user->name }},</p>
        <p>Your profile information has been updated successfully. Here are your current details:</p>

        <div class="detail">
            <span class="label">Name:</span> {{ $user->name }}
        </div>
        <div class="detail">
            <span class="label">Email:</span> {{ $user->email }}
        </div>
        @if($user->patient)
        <div class="detail">
            <span class="label">Phone:</span> {{ $user->patient->phone }}
        </div>
        @endif

        <p>If you did not make these changes, please contact us immediately.</p>
    </div>
</body>
</html>
