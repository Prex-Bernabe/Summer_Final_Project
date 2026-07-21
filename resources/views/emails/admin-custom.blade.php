<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $emailSubject }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 700px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 3px solid #4f46e5;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #4f46e5;
            margin: 0 0 10px 0;
            font-size: 32px;
        }
        .content {
            padding: 20px 0;
        }
        .message {
            background-color: #f9fafb;
            border-left: 4px solid #4f46e5;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
            white-space: pre-wrap;
            word-wrap: break-word;
        }
        .footer {
            text-align: center;
            padding-top: 30px;
            margin-top: 30px;
            border-top: 2px solid #e5e7eb;
            color: #6b7280;
            font-size: 14px;
        }
        .greeting {
            font-size: 18px;
            color: #1f2937;
            margin-bottom: 15px;
        }
        .signature {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏨 SUBO Hotel</h1>
        </div>
        
        <div class="content">
            <p class="greeting">Hello {{ $recipientName }},</p>
            
            <div class="message">{{ $emailMessage }}</div>
            
            <div class="signature">
                <p><strong>Best regards,</strong></p>
                <p>{{ $adminName }}</p>
                <p>SUBO Hotel Management Team</p>
            </div>
        </div>
        
        <div class="footer">
            <p><strong>SUBO Hotel</strong></p>
            <p>📧 {{ config('mail.from.address') }}</p>
            <p>&copy; {{ date('Y') }} SUBO Hotel. All rights reserved.</p>
            <p style="margin-top: 15px; font-size: 12px;">This email was sent from SUBO Hotel administration.</p>
        </div>
    </div>
</body>
</html>
