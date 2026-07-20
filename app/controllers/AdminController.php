<?php
// Admin Controller - Handle professional account approvals

require_once dirname(__DIR__) . '/models/User.php';
require_once dirname(__DIR__) . '/core/Session.php';

class AdminController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    // Show admin dashboard
    public function dashboard() {
        if (!Session::isLoggedIn()) {
            Router::redirect('/login');
        }
        
        // Check if user is admin
        if (!Session::isAdmin()) {
            Session::flash('error', 'Unauthorized access');
            Router::redirect('/home');
        }
        
        // Get pending professionals
        $pendingProfessionals = $this->userModel->getPendingProfessionals();
        
        require_once dirname(__DIR__) . '/views/admin/dashboard.php';
    }
    
    // Approve professional
    public function approveProfessional() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Router::redirect('/admin/dashboard');
        }
        
        if (!Session::isLoggedIn() || !Session::isAdmin()) {
            Session::flash('error', 'Unauthorized access');
            Router::redirect('/login');
        }
        
        $userId = $_POST['user_id'] ?? 0;
        
        if (empty($userId)) {
            Session::flash('error', 'Invalid user');
            Router::redirect('/admin/dashboard');
        }
        
        if ($this->userModel->approveProfessional($userId)) {
            Session::flash('success', 'Professional account approved successfully');
        } else {
            Session::flash('error', 'Failed to approve professional');
        }
        
        Router::redirect('/admin/dashboard');
    }
    
    // Reject professional
    public function rejectProfessional() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Router::redirect('/admin/dashboard');
        }
        
        if (!Session::isLoggedIn() || !Session::isAdmin()) {
            Session::flash('error', 'Unauthorized access');
            Router::redirect('/login');
        }
        
        $userId = $_POST['user_id'] ?? 0;
        
        if (empty($userId)) {
            Session::flash('error', 'Invalid user');
            Router::redirect('/admin/dashboard');
        }
        
        if ($this->userModel->rejectProfessional($userId)) {
            Session::flash('success', 'Professional account rejected and removed');
        } else {
            Session::flash('error', 'Failed to reject professional');
        }
        
        Router::redirect('/admin/dashboard');
    }
}