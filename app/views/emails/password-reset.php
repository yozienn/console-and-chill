<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reset Your Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .container {
            background-color: #f9f9f9;
            border-radius: 5px;
            padding: 20px;
            border: 1px solid #ddd;
        }
        .header {
            text-align: center;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
            margin-bottom: 20px;
        }
        .otp {
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            letter-spacing: 5px;
            margin: 20px 0;
            padding: 10px;
            background-color: #f1f1f1;
            border-radius: 5px;
        }
        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #777;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Password Reset Request</h2>
        </div>
        
        <p>Hello<?php echo !empty($user['first_name']) ? ' ' . $user['first_name'] : ''; ?>,</p>
        
        <p>We received a request to reset your password for your Console and Chill account. Please use the following One-Time Password (OTP) to verify your identity:</p>
        
        <div class="otp"><?php echo $token; ?></div>
        
        <p>This OTP will expire in <?php echo $expiryTime; ?>.</p>
        
        <p>If you did not request a password reset, please ignore this email or contact our support team if you have concerns.</p>
        
        <p>Thank you,<br>
        The Console and Chill Team</p>
        
        <div class="footer">
            <p>This is an automated email. Please do not reply to this message.</p>
        </div>
    </div>
</body>
</html>