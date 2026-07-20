<?php
// Session Management Helper Class

class Session {
    
    // Start session
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    // Set session variable
    public static function set($key, $value) {
        self::start();
        $_SESSION[$key] = $value;
    }
    
    // Get session variable
    public static function get($key, $default = null) {
        self::start();
        return $_SESSION[$key] ?? $default;
    }
    
    // Check if session variable exists
    public static function has($key) {
        self::start();
        return isset($_SESSION[$key]);
    }
    
    // Remove session variable
    public static function remove($key) {
        self::start();
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }
    
    // Destroy session
    public static function destroy() {
        self::start();
        session_unset();
        session_destroy();
    }
    
    // Set flash message
    public static function flash($key, $message) {
        self::start();
        $_SESSION['flash'][$key] = $message;
    }
    
    // Get and remove flash message
    public static function getFlash($key) {
        self::start();
        $message = $_SESSION['flash'][$key] ?? null;
        if ($message) {
            unset($_SESSION['flash'][$key]);
        }
        return $message;
    }
    
    // Check if user is logged in
    public static function isLoggedIn() {
        return self::has('user_id');
    }
    
    // Get logged in user ID
    public static function getUserId() {
        return self::get('user_id');
    }
    
    // Get logged in user type
    public static function getUserType() {
        return self::get('user_type');
    }
    
    // Check if user is admin
    public static function isAdmin() {
        return self::get('user_type') === 'admin';
    }
    
    // Check if user is professional
    public static function isProfessional() {
        return self::get('user_type') === 'professional';
    }
    
    // Check if user is fan
    public static function isFan() {
        return self::get('user_type') === 'fan';
    }
}