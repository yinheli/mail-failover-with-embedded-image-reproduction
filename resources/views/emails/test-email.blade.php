<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Email with Embedded Image</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #4CAF50;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background-color: #f9f9f9;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 0 0 5px 5px;
        }
        .image-container {
            text-align: center;
            margin: 20px 0;
        }
        .embedded-image {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Test Email with Embedded Image</h1>
    </div>

    <div class="content">
        <p>Hello!</p>

        <p>This is a test email to verify the <strong>failover behavior</strong> when using embedded images in Laravel mail system.</p>

        <p>The email configuration is set to use:</p>
        <ul>
            <li><strong>Primary mailer:</strong> Mailgun (with intentionally wrong credentials)</li>
            <li><strong>Backup mailer:</strong> Mailtrap</li>
        </ul>

        <div class="image-container">
            <p><strong>Embedded Image (CID):</strong></p>
            <img src="{{ $message->embed(resource_path('images/test-logo.svg')) }}"
                 alt="Test Logo"
                 class="embedded-image">
        </div>

        <p>If you receive this email and can see the image above, it means the failover mechanism is working correctly!</p>

        <p>Best regards,<br>Laravel Mail Failover Test</p>
    </div>

    <div class="footer">
        <p>Sent at: {{ now()->format('Y-m-d H:i:s') }}</p>
    </div>
</body>
</html>
