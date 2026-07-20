<?php
// Pages Controller - Handle static pages

require_once dirname(__DIR__) . '/core/Mail.php';
require_once dirname(__DIR__) . '/core/Session.php';

class PagesController {
    
    // Show About page
    public function about() {
        require_once dirname(__DIR__) . '/views/pages/about.php';
    }
    
    // Show Privacy page
    public function privacy() {
        require_once dirname(__DIR__) . '/views/pages/privacy.php';
    }
    
    // Show Terms page
    public function terms() {
        require_once dirname(__DIR__) . '/views/pages/terms.php';
    }
    
    // Show Contact page
    public function contact() {
        require_once dirname(__DIR__) . '/views/pages/contact.php';
    }
    
    // Handle contact form submission
    public function submitContact() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Router::redirect('/contact');
        }
        
        // Get form data
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');
        
        // Validate inputs
        if (empty($name) || empty($email) || empty($subject) || empty($message)) {
            Session::flash('error', 'All fields are required');
            Router::redirect('/contact');
        }
        
        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('error', 'Please enter a valid email address');
            Router::redirect('/contact');
        }
        
        try {
            // Create mail instance
            $mail = new Mail('contact');
            
            // Send email to admin
            $adminSent = $mail->sendContactForm($name, $email, $subject, $message);
            
            // Send confirmation email to user
            $userSent = $mail->sendContactConfirmation($name, $email);
            
            if ($adminSent && $userSent) {
                Session::flash('success', 'Thank you for contacting us! We\'ll get back to you soon.');
            } elseif ($adminSent) {
                Session::flash('success', 'Message sent! However, we couldn\'t send you a confirmation email.');
            } else {
                Session::flash('error', 'Failed to send message. Please try again later.');
            }
            
        } catch (Exception $e) {
            error_log('Contact form error: ' . $e->getMessage());
            Session::flash('error', 'An error occurred. Please try again later.');
        }
        
        Router::redirect('/contact');
    }
}