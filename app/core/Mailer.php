<?php
namespace App\Core;

// Add these require statements at the top
require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer {
    private $mailer;
    private $config;
    
    public function __construct() {
        // Load configuration
        $this->config = require __DIR__ . '/../config/mail.php';
        
        // Initialize PHPMailer
        $this->mailer = new PHPMailer(true);
        
        // Server settings
        $this->mailer->isSMTP();
        $this->mailer->Host = $this->config['host'];
        $this->mailer->SMTPAuth = true;
        $this->mailer->Username = $this->config['username'];
        $this->mailer->Password = $this->config['password'];
        $this->mailer->SMTPSecure = $this->config['encryption'];
        $this->mailer->Port = $this->config['port'];
        
        // Default settings
        $this->mailer->isHTML(true);
        $this->mailer->setFrom($this->config['from_address'], $this->config['from_name']);
        
        // Set default charset
        $this->mailer->CharSet = 'UTF-8';
    }
    
    /**
     * Send an email
     * 
     * @param string|array $to Recipient email address(es)
     * @param string $subject Email subject
     * @param string $body Email body (HTML)
     * @param string $altBody Plain text alternative body
     * @param array $attachments Optional array of attachments
     * @return bool Whether the email was sent successfully
     */
    public function send($to, $subject, $body, $altBody = '', $attachments = []) {
        try {
            // Clear all recipients and attachments
            $this->mailer->clearAllRecipients();
            $this->mailer->clearAttachments();
            
            // Add recipients
            if (is_array($to)) {
                foreach ($to as $address) {
                    $this->mailer->addAddress($address);
                }
            } else {
                $this->mailer->addAddress($to);
            }
            
            // Set email content
            $this->mailer->Subject = $subject;
            $this->mailer->Body = $body;
            $this->mailer->AltBody = $altBody ?: strip_tags($body);
            
            // Add attachments if any
            if (!empty($attachments)) {
                foreach ($attachments as $attachment) {
                    if (isset($attachment['path']) && isset($attachment['name'])) {
                        $this->mailer->addAttachment($attachment['path'], $attachment['name']);
                    } elseif (is_string($attachment)) {
                        $this->mailer->addAttachment($attachment);
                    }
                }
            }
            
            // Send the email
            $this->mailer->send();
            return true;
        } catch (Exception $e) {
            // Log the error
            error_log('Mailer Error: ' . $this->mailer->ErrorInfo);
            return false;
        }
    }
    
    /**
     * Load an email template and replace placeholders
     * 
     * @param string $template Template name
     * @param array $data Data to replace placeholders
     * @return string Processed template
     */
    public function getTemplate($template, $data = []) {
        $templatePath = __DIR__ . '/../views/emails/' . $template . '.php';
        
        if (!file_exists($templatePath)) {
            throw new \Exception("Email template not found: $template");
        }
        
        // Start output buffering
        ob_start();
        
        // Extract data to make variables available in the template
        extract($data);
        
        // Include the template
        include $templatePath;
        
        // Get the contents and clean the buffer
        $content = ob_get_clean();
        
        return $content;
    }
}