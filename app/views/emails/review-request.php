<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>How was your stay?</title>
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
        .booking-summary {
            background-color: white;
            border: 1px solid #ddd;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .booking-summary h3 {
            margin-top: 0;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .button {
            display: inline-block;
            background-color: #6200ea;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 4px;
            margin: 20px 0;
        }
        .stars {
            text-align: center;
            margin: 20px 0;
        }
        .stars a {
            display: inline-block;
            margin: 0 5px;
            font-size: 24px;
            color: #ffc107;
            text-decoration: none;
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
        <h2>How was your stay with us?</h2>
        <p>Hello <?= htmlspecialchars($user['first_name']) ?>,</p>
        <p>Thank you for choosing Console and Chill for your recent stay. We hope you had an amazing gaming experience!</p>
        
        <div class="booking-summary">
            <h3>Your Recent Stay</h3>
            <p><strong>Room:</strong> <?= htmlspecialchars($booking['room_name']) ?></p>
            <p><strong>Dates:</strong> <?= date('F j, Y', strtotime($booking['check_in'])) ?> to <?= date('F j, Y', strtotime($booking['check_out'])) ?></p>
        </div>
        
        <p>We'd love to hear about your experience. Your feedback helps us improve our services and provide even better experiences for future guests.</p>
        
        <p style="text-align: center;">
            <a href="<?= htmlspecialchars($reviewUrl) ?>" class="button">Write a Review</a>
        </p>
        
        <div class="stars">
            <p>Or rate your experience quickly:</p>
            <a href="<?= htmlspecialchars($reviewUrl . '&rating=5') ?>">★★★★★</a>
            <a href="<?= htmlspecialchars($reviewUrl . '&rating=4') ?>">★★★★☆</a>
            <a href="<?= htmlspecialchars($reviewUrl . '&rating=3') ?>">★★★☆☆</a>
            <a href="<?= htmlspecialchars($reviewUrl . '&rating=2') ?>">★★☆☆☆</a>
            <a href="<?= htmlspecialchars($reviewUrl . '&rating=1') ?>">★☆☆☆☆</a>
        </div>
        
        <p>Thank you for taking the time to share your thoughts with us.</p>
        
        <p>Best regards,<br>The Console and Chill Team</p>
    </div>
    <div class="footer">
        <p>&copy; <?= date('Y') ?> Console and Chill. All rights reserved.</p>
        <p>This email was sent to <?= htmlspecialchars($user['email']) ?></p>
    </div>
</body>
</html>