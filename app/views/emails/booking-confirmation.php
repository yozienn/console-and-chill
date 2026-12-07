<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Booking Confirmation</title>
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
        .booking-details {
            background-color: white;
            border: 1px solid #ddd;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .booking-details h3 {
            margin-top: 0;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .booking-details table {
            width: 100%;
            border-collapse: collapse;
        }
        .booking-details table td {
            padding: 8px 0;
        }
        .booking-details table td:first-child {
            font-weight: bold;
            width: 40%;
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
        <h2>Booking Confirmation</h2>
        <p>Hello <?= htmlspecialchars($user['first_name']) ?>,</p>
        <p>Thank you for booking with Console and Chill! Your reservation has been confirmed.</p>
        
        <div class="booking-details">
            <h3>Booking Details</h3>
            <table>
                <tr>
                    <td>Booking Reference:</td>
                    <td><?= htmlspecialchars($booking['booking_reference']) ?></td>
                </tr>
                <tr>
                    <td>Room:</td>
                    <td><?= htmlspecialchars($booking['room_name']) ?></td>
                </tr>
                <tr>
                    <td>Check-in Date:</td>
                    <td><?= date('F j, Y', strtotime($booking['check_in'])) ?></td>
                </tr>
                <tr>
                    <td>Check-out Date:</td>
                    <td><?= date('F j, Y', strtotime($booking['check_out'])) ?></td>
                </tr>
                <tr>
                    <td>Number of Guests:</td>
                    <td><?= $booking['adults'] ?> Adults, <?= $booking['children'] ?> Children</td>
                </tr>
                <tr>
                    <td>Total Amount:</td>
                    <td>₱<?= number_format($booking['total_price'], 2) ?></td>
                </tr>
                <tr>
                    <td>Payment Method:</td>
                    <td><?= ucfirst(str_replace('_', ' ', $booking['payment_method'])) ?></td>
                </tr>
                <tr>
                    <td>Payment Status:</td>
                    <td><?= ucfirst($booking['payment_status']) ?></td>
                </tr>
            </table>
        </div>
        
        <p>You can view your booking details and manage your reservation by logging into your account:</p>
        <p style="text-align: center;">
            <a href="<?= htmlspecialchars($loginUrl) ?>" class="button">View Booking</a>
        </p>
        
        <h3>Important Information</h3>
        <ul>
            <li>Check-in time: 2:00 PM</li>
            <li>Check-out time: 12:00 PM</li>
            <li>Please bring a valid ID for verification during check-in</li>
            <li>For any special requests, please contact us at least 24 hours before your arrival</li>
        </ul>
        
        <p>If you have any questions or need assistance, please don't hesitate to contact us at contact@example.com or call us at +63 555 123 4567.</p>
        
        <p>We look forward to providing you with an amazing gaming experience!</p>
        
        <p>Thank you,<br>The Console and Chill Team</p>
    </div>
    <div class="footer">
        <p>&copy; <?= date('Y') ?> Console and Chill. All rights reserved.</p>
        <p>This email was sent to <?= htmlspecialchars($user['email']) ?></p>
    </div>
</body>
</html>