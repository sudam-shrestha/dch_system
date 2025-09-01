<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Message</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #e0e0e0;
            background-color: #f9f9f9;
        }
        .header {
            background-color: #007BFF;
            color: white;
            text-align: center;
            padding: 10px;
        }
        .content {
            margin-top: 20px;
        }
        .footer {
            text-align: center;
            font-size: 12px;
            color: #777;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>New Contact Message</h2>
        </div>
        <div class="content">
            <p><strong>From:</strong> {{ $mailData['first_name'] }} {{ $mailData['last_name'] }} ({{ $mailData['email'] }})</p>
            <p><strong>Message:</strong></p>
            <p>{{ $mailData['message'] }}</p>
            <p><strong>Date Received:</strong> {{ now()->timezone('Asia/Kathmandu')->format('F d, Y h:i A') }}</p>
        </div>
        <div class="footer">
            <p>This is an automated message from {{ config('app.name') }}. Please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>