<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #dc2626; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f9fafb; padding: 30px; border: 1px solid #e5e7eb; border-top: none; border-radius: 0 0 8px 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Account Deleted</h1>
    </div>
    <div class="content">
        <p>Dear {{ $user->name }},</p>
        <p>Your patient account has been permanently deleted as requested. All associated appointments and data have been removed from our system.</p>
        <p>If you did not request this deletion, please contact us immediately.</p>
        <p>We hope to serve you again in the future.</p>
    </div>
</body>
</html>
