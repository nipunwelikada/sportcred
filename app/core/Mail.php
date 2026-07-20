<?php
// Mail Helper Class using PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mail {
    private $mailer;
    private $smtpHost;
    private $smtpPort;
    private $smtpUsername;
    private $smtpPassword;
    private $fromEmail;
    private $fromName;
    
    public function __construct($type = 'contact') {
        // Load PHPMailer
        require_once dirname(__DIR__, 2) . '/config/mail_alerts/vendor/autoload.php';
        
        // Load environment variables
        $this->loadEnvConfig($type);
        
        // Create PHPMailer instance
        $this->mailer = new PHPMailer(true);
        $this->setupSMTP();
    }
    
    // Load configuration based on type (contact, notifications, etc.)
    private function loadEnvConfig($type) {
        $envPath = dirname(__DIR__, 2) . '/.env';
        
        if (!file_exists($envPath)) {
            throw new Exception('Environment file not found');
        }
        
        $env = parse_ini_file($envPath);
        
        if ($type === 'contact') {
            $this->smtpHost = $env['CONTACT_SMTP_HOST'] ?? '';
            $this->smtpPort = $env['CONTACT_SMTP_PORT'] ?? 587;
            $this->smtpUsername = $env['CONTACT_SMTP_USERNAME'] ?? '';
            $this->smtpPassword = $env['CONTACT_SMTP_PASSWORD'] ?? '';
            $this->fromEmail = $env['CONTACT_SMTP_FROM_EMAIL'] ?? '';
            $this->fromName = $env['CONTACT_SMTP_FROM_NAME'] ?? 'SportCred';
        } elseif ($type === 'reset') {
            $this->smtpHost = $env['RESET_SMTP_HOST'] ?? '';
            $this->smtpPort = $env['RESET_SMTP_PORT'] ?? 587;
            $this->smtpUsername = $env['RESET_SMTP_USERNAME'] ?? '';
            $this->smtpPassword = $env['RESET_SMTP_PASSWORD'] ?? '';
            $this->fromEmail = $env['RESET_SMTP_FROM_EMAIL'] ?? '';
            $this->fromName = $env['RESET_SMTP_FROM_NAME'] ?? 'SportCred Security';
        }
    }
    
    // Setup SMTP configuration
    private function setupSMTP() {
        $this->mailer->isSMTP();
        $this->mailer->Host = $this->smtpHost;
        $this->mailer->SMTPAuth = true;
        $this->mailer->Username = $this->smtpUsername;
        $this->mailer->Password = $this->smtpPassword;
        $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->mailer->Port = $this->smtpPort;
        $this->mailer->setFrom($this->fromEmail, $this->fromName);
        $this->mailer->isHTML(true);
    }
    
    // Send contact form email
    public function sendContactForm($name, $email, $subject, $message) {
        try {
            // Load recipient from env
            $envPath = dirname(__DIR__, 2) . '/.env';
            $env = parse_ini_file($envPath);
            $recipientEmail = $env['CONTACT_RECIPIENT_EMAIL'] ?? 'admin@sportcred.com';
            
            // Set recipient
            $this->mailer->addAddress($recipientEmail);
            
            // Set reply-to as the sender's email
            $this->mailer->addReplyTo($email, $name);
            
            // Email subject
            $this->mailer->Subject = 'Contact Form: ' . $subject;
            
            // Email body
            $body = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background-color: #3B82F6; color: white; padding: 20px; text-align: center; }
                    .content { background-color: #f9f9f9; padding: 20px; border: 1px solid #ddd; }
                    .field { margin-bottom: 15px; }
                    .label { font-weight: bold; color: #555; }
                    .value { margin-top: 5px; }
                    .footer { text-align: center; padding: 20px; color: #777; font-size: 12px; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1>New Contact Form Submission</h1>
                    </div>
                    <div class='content'>
                        <div class='field'>
                            <div class='label'>From:</div>
                            <div class='value'>{$name} ({$email})</div>
                        </div>
                        <div class='field'>
                            <div class='label'>Subject:</div>
                            <div class='value'>{$subject}</div>
                        </div>
                        <div class='field'>
                            <div class='label'>Message:</div>
                            <div class='value'>" . nl2br(htmlspecialchars($message)) . "</div>
                        </div>
                    </div>
                    <div class='footer'>
                        <p>This email was sent from the SportCred contact form</p>
                        <p>&copy; " . date('Y') . " SportCred. All rights reserved.</p>
                    </div>
                </div>
            </body>
            </html>
            ";
            
            $this->mailer->Body = $body;
            
            // Send email
            $this->mailer->send();
            return true;
            
        } catch (Exception $e) {
            error_log("Mail Error: " . $this->mailer->ErrorInfo);
            return false;
        }
    }
    
    // Send confirmation email to user
    public function sendContactConfirmation($name, $email) {
        try {
            // Clear previous recipients
            $this->mailer->clearAddresses();
            
            // Send to the user
            $this->mailer->addAddress($email, $name);
            
            // Email subject
            $this->mailer->Subject = 'Thank you for contacting SportCred';
            
            // Email body
            $body = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background-color: #3B82F6; color: white; padding: 20px; text-align: center; }
                    .content { background-color: #f9f9f9; padding: 20px; border: 1px solid #ddd; }
                    .footer { text-align: center; padding: 20px; color: #777; font-size: 12px; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1>Thank You for Contacting Us!</h1>
                    </div>
                    <div class='content'>
                        <p>Hi {$name},</p>
                        <p>Thank you for reaching out to SportCred. We've received your message and will get back to you within 24-48 hours.</p>
                        <p>Our team is committed to providing you with the best support possible.</p>
                        <p>If your inquiry is urgent, please mark your subject line with \"URGENT\" in your next message.</p>
                        <br>
                        <p>Best regards,<br>The SportCred Team</p>
                    </div>
                    <div class='footer'>
                        <p>&copy; " . date('Y') . " SportCred. All rights reserved.</p>
                    </div>
                </div>
            </body>
            </html>
            ";
            
            $this->mailer->Body = $body;
            
            // Send email
            $this->mailer->send();
            return true;
            
        } catch (Exception $e) {
            error_log("Mail Error: " . $this->mailer->ErrorInfo);
            return false;
        }
    }

    // Send password reset email
    public function sendPasswordReset($email, $name, $resetToken) {
        try {
            // Clear previous recipients
            $this->mailer->clearAddresses();
            
            // Send to the user
            $this->mailer->addAddress($email, $name);
            
            // Email subject
            $this->mailer->Subject = 'Password Reset Request - SportCred';
            
            // Get app URL from env
            $envPath = dirname(__DIR__, 2) . '/.env';
            $env = parse_ini_file($envPath);
            $appUrl = $env['APP_URL'] ?? 'http://localhost:8080';
            
            // Create reset link
            $resetLink = $appUrl . '/reset-password?token=' . $resetToken;
            
            // Email body
            $body = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background-color: #3B82F6; color: white; padding: 20px; text-align: center; }
                    .content { background-color: #f9f9f9; padding: 30px; border: 1px solid #ddd; }
                    .button { display: inline-block; padding: 12px 30px; background-color: #3B82F6; color: white; text-decoration: none; border-radius: 5px; margin: 20px 0; }
                    .warning { background-color: #FEF3C7; border-left: 4px solid #F59E0B; padding: 15px; margin: 20px 0; }
                    .footer { text-align: center; padding: 20px; color: #777; font-size: 12px; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1>Password Reset Request</h1>
                    </div>
                    <div class='content'>
                        <p>Hi {$name},</p>
                        <p>We received a request to reset your password for your SportCred account. If you didn't make this request, you can safely ignore this email.</p>
                        <p>To reset your password, click the button below:</p>
                        <div style='text-align: center;'>
                            <a href='{$resetLink}' class='button'>Reset Password</a>
                        </div>
                        <p>Or copy and paste this link into your browser:</p>
                        <p style='word-break: break-all; color: #3B82F6;'>{$resetLink}</p>
                        <div class='warning'>
                            <strong>⚠️ Important:</strong> This link will expire in 1 hour for security reasons.
                        </div>
                        <p>If you didn't request a password reset, please ignore this email or contact support if you have concerns.</p>
                        <br>
                        <p>Best regards,<br>The SportCred Security Team</p>
                    </div>
                    <div class='footer'>
                        <p>This is an automated security email from SportCred</p>
                        <p>&copy; " . date('Y') . " SportCred. All rights reserved.</p>
                        <p>Developed by Nipun Welikada</p>
                    </div>
                </div>
            </body>
            </html>
            ";
            
            $this->mailer->Body = $body;
            
            // Send email
            $this->mailer->send();
            return true;
            
        } catch (Exception $e) {
            error_log("Password Reset Mail Error: " . $this->mailer->ErrorInfo);
            return false;
        }
    }   
}