<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Contact Form Submission</title>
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
        .message-details {
            background-color: white;
            border: 1px solid #ddd;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .message-details h3 {
            margin-top: 0;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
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
        <h1>Console and Chill - Contact Form</h1>
    </div>
    <div class="content">
        <h2>New Contact Form Submission</h2>
        
        <div class="message-details">
            <h3>Message Details</h3>
            <p><strong>From:</strong> <?= htmlspecialchars($name) ?> (<?= htmlspecialchars($email) ?>)</p>
            <p><strong>Subject:</strong> <?= htmlspecialchars($subject) ?></p>
            <p><strong>Submitted:</strong> <?= date('F j, Y g:i A', strtotime($submittedAt)) ?></p>
            <p><strong>Message:</strong></p>
            <div style="background-color: #f5f5f5; padding: 15px; border-radius: 4px;">
                <?= nl2br(htmlspecialchars($message)) ?>
            </div>
        </div>
        
        <p>Please respond to this inquiry as soon as possible.</p>
    </div>
    <div class="footer">
        <p>&copy; <?= date('Y') ?> Console and Chill. All rights reserved.</p>
        <p>This is an automated notification from your website contact form.</p>
    </div>
</body>
</html>