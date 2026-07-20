<?php
// Authentication Controller - Handle login, register, logout

require_once dirname(__DIR__) . '/models/User.php';
require_once dirname(__DIR__) . '/core/Session.php';

class AuthController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    // Show login page
    public function showLogin() {
        // Redirect if already logged in
        if (Session::isLoggedIn()) {
            Router::redirect('/home');
        }
        
        require_once dirname(__DIR__) . '/views/auth/login.php';
    }
    
    // Handle login
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Router::redirect('/login');
        }
        
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        // Validate inputs
        if (empty($email) || empty($password)) {
            Session::flash('error', 'Please fill in all fields');
            Router::redirect('/login');
        }
        
        // Verify credentials
        $user = $this->userModel->verifyPassword($email, $password);
        
        if (!$user) {
            Session::flash('error', 'Invalid email or password');
            Router::redirect('/login');
        }
        
        // Check if professional is approved
        if ($user['user_type'] === 'professional' && !$user['is_approved']) {
            Session::flash('error', 'Your account is pending approval');
            Router::redirect('/login');
        }
        
        // Set session
        Session::set('user_id', $user['id']);
        Session::set('username', $user['username']);
        Session::set('user_type', $user['user_type']);
        Session::set('email', $user['email']);
        
        Session::flash('success', 'Welcome back, ' . $user['username'] . '!');
        
        // Redirect based on user type
        if ($user['user_type'] === 'admin') {
            Router::redirect('/admin/dashboard');
        } else {
            Router::redirect('/home');
        }
    }
    
    // Show register page
    public function showRegister() {
        // Redirect if already logged in
        if (Session::isLoggedIn()) {
            Router::redirect('/home');
        }
        
        require_once dirname(__DIR__) . '/views/auth/register.php';
    }
    
    // Handle registration
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Router::redirect('/register');
        }
        
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $userType = $_POST['user_type'] ?? 'fan';
        $fullName = trim($_POST['full_name'] ?? '');
        $bio = trim($_POST['bio'] ?? '');
        
        // Validate inputs
        if (empty($username) || empty($email) || empty($password) || empty($fullName)) {
            Session::flash('error', 'Please fill in all required fields');
            Router::redirect('/register');
        }
        
        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('error', 'Invalid email format');
            Router::redirect('/register');
        }
        
        // Validate password length
        if (strlen($password) < 6) {
            Session::flash('error', 'Password must be at least 6 characters');
            Router::redirect('/register');
        }
        
        // Check password confirmation
        if ($password !== $confirmPassword) {
            Session::flash('error', 'Passwords do not match');
            Router::redirect('/register');
        }
        
        // Validate user type
        if (!in_array($userType, ['fan', 'professional'])) {
            Session::flash('error', 'Invalid account type');
            Router::redirect('/register');
        }
        
        // Check if username exists
        if ($this->userModel->findByUsername($username)) {
            Session::flash('error', 'Username already taken');
            Router::redirect('/register');
        }
        
        // Check if email exists
        if ($this->userModel->findByEmail($email)) {
            Session::flash('error', 'Email already registered');
            Router::redirect('/register');
        }
        
        // Create user
        $userData = [
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'user_type' => $userType,
            'full_name' => $fullName,
            'bio' => $bio
        ];
        
        if ($this->userModel->create($userData)) {
            if ($userType === 'professional') {
                Session::flash('success', 'Registration successful! Your account is pending admin approval.');
            } else {
                Session::flash('success', 'Registration successful! Please login.');
            }
            Router::redirect('/login');
        } else {
            Session::flash('error', 'Registration failed. Please try again.');
            Router::redirect('/register');
        }
    }
    
    // Handle logout
    public function logout() {
        Session::destroy();
        Router::redirect('/login');
    }

// Show forgot password page
    public function forgotPassword() {
        if (Session::isLoggedIn()) {
            Router::redirect('/home');
        }
        
        require_once dirname(__DIR__) . '/views/auth/forgot-password.php';
    }
    
    // Handle forgot password form submission
    public function sendResetLink() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Router::redirect('/forgot-password');
        }
        
        $email = trim($_POST['email'] ?? '');
        
        // Validate email
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('error', 'Please enter a valid email address');
            Router::redirect('/forgot-password');
        }
        
        // Check if user exists
        $user = $this->userModel->findByEmail($email);
        
        if (!$user) {
            // Don't reveal if email exists or not (security)
            Session::flash('success', 'If an account exists with that email, you will receive a password reset link.');
            Router::redirect('/forgot-password');
        }
        
        try {
            // Create reset token
            require_once dirname(__DIR__) . '/models/PasswordReset.php';
            $resetModel = new PasswordReset();
            $token = $resetModel->createToken($email);
            
            // Send reset email
            require_once dirname(__DIR__) . '/core/Mail.php';
            $mail = new Mail('reset');
            $sent = $mail->sendPasswordReset($email, $user['full_name'], $token);
            
            if ($sent) {
                Session::flash('success', 'Password reset link has been sent to your email.');
            } else {
                Session::flash('error', 'Failed to send reset email. Please try again later.');
            }
            
        } catch (Exception $e) {
            error_log('Password reset error: ' . $e->getMessage());
            Session::flash('error', 'An error occurred. Please try again later.');
        }
        
        Router::redirect('/forgot-password');
    }
    
    // Show reset password page
    public function resetPassword() {
        if (Session::isLoggedIn()) {
            Router::redirect('/home');
        }
        
        $token = $_GET['token'] ?? '';
        
        if (empty($token)) {
            Session::flash('error', 'Invalid reset link');
            Router::redirect('/login');
        }
        
        // Verify token
        require_once dirname(__DIR__) . '/models/PasswordReset.php';
        $resetModel = new PasswordReset();
        $email = $resetModel->verifyToken($token);
        
        if (!$email) {
            Session::flash('error', 'Invalid or expired reset link');
            Router::redirect('/forgot-password');
        }
        
        require_once dirname(__DIR__) . '/views/auth/reset-password.php';
    }
    
    // Handle password reset form submission
    public function updatePassword() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Router::redirect('/login');
        }
        
        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        // Validate inputs
        if (empty($token) || empty($password) || empty($confirmPassword)) {
            Session::flash('error', 'All fields are required');
            Router::redirect('/reset-password?token=' . urlencode($token));
        }
        
        if ($password !== $confirmPassword) {
            Session::flash('error', 'Passwords do not match');
            Router::redirect('/reset-password?token=' . urlencode($token));
        }
        
        if (strlen($password) < 6) {
            Session::flash('error', 'Password must be at least 6 characters');
            Router::redirect('/reset-password?token=' . urlencode($token));
        }
        
        // Verify token
        require_once dirname(__DIR__) . '/models/PasswordReset.php';
        $resetModel = new PasswordReset();
        $email = $resetModel->verifyToken($token);
        
        if (!$email) {
            Session::flash('error', 'Invalid or expired reset link');
            Router::redirect('/forgot-password');
        }
        
        // Update password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET password = :password WHERE email = :email";
        $stmt = Database::getInstance()->getConnection()->prepare($sql);
        $success = $stmt->execute([
            ':password' => $hashedPassword,
            ':email' => $email
        ]);
        
        if ($success) {
            // Delete used token
            $resetModel->deleteToken($token);
            
            Session::flash('success', 'Password updated successfully! You can now login with your new password.');
            Router::redirect('/login');
        } else {
            Session::flash('error', 'Failed to update password. Please try again.');
            Router::redirect('/reset-password?token=' . urlencode($token));
        }
    }
}