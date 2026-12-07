<?php
namespace App\Services;

// Add explicit require for Mailer class
require_once __DIR__ . '/../core/Mailer.php';
use App\Core\Mailer;

class EmailService {
    private $mailer;
    
    public function __construct() {
        $this->mailer = new Mailer();
    }
    
    /**
     * Send password reset email with OTP
     * 
     * @param array $user User data
     * @param string $token OTP token
     * @return bool Whether the email was sent successfully
     */
    public function sendPasswordResetEmail($user, $token) {
        $data = [
            'user' => $user,
            'token' => $token,
            'expiryTime' => '15 minutes'
        ];
        
        $subject = 'Reset Your Console and Chill Password';
        $body = $this->mailer->getTemplate('password-reset', $data);
        
        return $this->mailer->send($user['email'], $subject, $body);
    }
    
    /**
     * Send account verification email with OTP
     * 
     * @param array $user User data
     * @param string $token Verification token
     * @return bool Whether the email was sent successfully
     */
    public function sendVerificationEmail($user, $token) {
        $data = [
            'user' => $user,
            'token' => $token,
            'expiryTime' => '24 hours'
        ];
        
        $subject = 'Verify Your Console and Chill Account';
        $body = $this->mailer->getTemplate('email-verification', $data);
        
        return $this->mailer->send($user['email'], $subject, $body);
    }
    
    /**
     * Send booking confirmation email
     * 
     * @param array $booking Booking data
     * @param array $user User data
     * @return bool Whether the email was sent successfully
     */
    public function sendBookingConfirmationEmail($booking, $user) {
        $loginUrl = 'http://' . $_SERVER['HTTP_HOST'] . '/CAC/app/views/auth/login.php';
        
        $data = [
            'user' => $user,
            'booking' => $booking,
            'loginUrl' => $loginUrl
        ];
        
        $subject = 'Your Console and Chill Booking Confirmation - ' . $booking['booking_reference'];
        $body = $this->mailer->getTemplate('booking-confirmation', $data);
        
        return $this->mailer->send($user['email'], $subject, $body);
    }
    
    /**
     * Send booking cancellation notification to admin
     * 
     * @param array $booking Booking data
     * @param array $user User data
     * @return bool Whether the email was sent successfully
     */
    public function sendCancellationNotificationToAdmin($booking, $user) {
        $adminEmail = 'contact@example.com'; // Change to your admin email
        $adminUrl = 'http://' . $_SERVER['HTTP_HOST'] . '/CAC/app/views/admin/bookings.php?id=' . $booking['id'];
        
        $data = [
            'user' => $user,
            'booking' => $booking,
            'adminUrl' => $adminUrl
        ];
        
        $subject = 'Booking Cancellation Notification - ' . $booking['booking_reference'];
        $body = $this->mailer->getTemplate('admin-cancellation', $data);
        
        return $this->mailer->send($adminEmail, $subject, $body);
    }
    
    /**
     * Send review request email after stay
     * 
     * @param array $booking Booking data
     * @param array $user User data
     * @return bool Whether the email was sent successfully
     */
    public function sendReviewRequestEmail($booking, $user) {
        $reviewUrl = 'http://' . $_SERVER['HTTP_HOST'] . '/CAC/app/views/reviews/create.php?booking_id=' . $booking['id'] . '&token=' . md5($booking['id'] . $user['email']);
        
        $data = [
            'user' => $user,
            'booking' => $booking,
            'reviewUrl' => $reviewUrl
        ];
        
        $subject = 'How was your stay at Console and Chill?';
        $body = $this->mailer->getTemplate('review-request', $data);
        
        return $this->mailer->send($user['email'], $subject, $body);
    }
    
    /**
     * Send contact form submission email
     * 
     * @param array $formData Contact form data
     * @return bool Whether the email was sent successfully
     */
    public function sendContactFormEmail($formData) {
        $adminEmail = 'contact@example.com'; // Change to your contact email
        
        $data = [
            'name' => $formData['name'],
            'email' => $formData['email'],
            'subject' => $formData['subject'],
            'message' => $formData['message'],
            'submittedAt' => date('Y-m-d H:i:s')
        ];
        
        $subject = 'New Contact Form Submission: ' . $formData['subject'];
        $body = $this->mailer->getTemplate('contact-form', $data);
        
        // Send to admin
        $adminSent = $this->mailer->send($adminEmail, $subject, $body);
        
        // Send confirmation to user
        $userSubject = 'We received your message - Console and Chill';
        $userData = [
            'name' => $formData['name'],
            'subject' => $formData['subject']
        ];
        $userBody = $this->mailer->getTemplate('contact-confirmation', $userData);
        $userSent = $this->mailer->send($formData['email'], $userSubject, $userBody);
        
        return $adminSent && $userSent;
    }
}
