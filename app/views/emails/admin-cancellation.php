<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Booking Cancellation Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
        }
        .header {
            background-color: #d32f2f;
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
            color: #d32f2f;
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
            background-color: #d32f2f;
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
        <h1>Console and Chill - Admin Alert</h1>
    </div>
    <div class="content">
        <h2>Booking Cancellation Notification</h2>
        <p>A booking has been cancelled by a customer.</p>
        
        <div class="booking-details">
            <h3>Cancelled Booking Details</h3>
            <table>
                <tr>
                    <td>Booking Reference:</td>
                    <td><?= htmlspecialchars($booking['booking_reference']) ?></td>
                </tr>
                <tr>
                    <td>Customer:</td>
                    <td><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?> (<?= htmlspecialchars($user['email']) ?>)</td>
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
                    <td>Total Amount:</td>
                    <td>₱<?= number_format($booking['total_price'], 2) ?></td>
                </tr>
                <tr>
                    <td>Cancellation Reason:</td>
                    <td><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $booking['cancellation_reason']))) ?></td>
                </tr>
                <?php if (!empty($booking['cancellation_comments'])): ?>
                <tr>
                    <td>Comments:</td>
                    <td><?= htmlspecialchars($booking['cancellation_comments']) ?></td>
                </tr>
                <?php endif; ?>
                <tr>
                    <td>Cancelled At:</td>
                    <td><?= date('F j, Y g:i A', strtotime($booking['cancelled_at'])) ?></td>
                </tr>
            </table>
        </div>
        
        <p>You can view the full booking details in the admin panel:</p>
        <p style="text-align: center;">
            <a href="<?= htmlspecialchars($adminUrl) ?>" class="button">View in Admin Panel</a>
        </p>
        
        <p>This room is now available for booking again.</p>
    </div>
    <div class="footer">
        <p>&copy; <?= date('Y') ?> Console and Chill. All rights reserved.</p>
        <p>This is an automated admin notification.</p>
    </div>
</body>
</html>