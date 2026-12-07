<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>We received your message</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
        }
        .header {
            background-color: #6200ea;
            padding: 20px;
            text-align: center;
        }
        .header h1 {
            color: white;
            margin: 0;
        }
        .content {
            padding: 20px;
            background-color: #f9f9f9;
        }
        .footer {
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Console and Chill</h1>
    </div>
    <div class="content">
        <h2>We've Received Your Message</h2>
        <p>Hello <?= htmlspecialchars($name) ?>,</p>
        <p>Thank you for contacting Console and Chill. This email confirms that we've received your message regarding "<?= htmlspecialchars($subject) ?>".</p>
        <p>Our team will review your inquiry and get back to you as soon as possible, usually within 24-48 hours.</p>
        <p>If your matter is urgent, please call us directly at +63 555 123 4567.</p>
        <p>Thank you for your patience and for choosing Console and Chill.</p>
        <p>Best regards,<br>The Console and Chill Team</p>
    </div>
    <div class="footer">
        <p>&copy; <?= date('Y') ?> Console and Chill. All rights reserved.</p>
        <p>This is an automated response. Please do not reply to this email.</p>
    </div>
</body>
</html>