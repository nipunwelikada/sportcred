<?php
// User Controller - Handle profile, follow/unfollow, notifications

require_once dirname(__DIR__) . '/models/User.php';
require_once dirname(__DIR__) . '/models/Follow.php';
require_once dirname(__DIR__) . '/models/Post.php';
require_once dirname(__DIR__) . '/models/Notification.php';
require_once dirname(__DIR__) . '/core/Session.php';

class UserController {
    private $userModel;
    private $followModel;
    private $postModel;
    private $notificationModel;
    
    public function __construct() {
        $this->userModel = new User();
        $this->followModel = new Follow();
        $this->postModel = new Post();
        $this->notificationModel = new Notification();
    }
    
    // Show user profile
    public function profile($userId = null) {
        if (!Session::isLoggedIn()) {
            Router::redirect('/login');
        }
        
        // If no user ID provided, show own profile
        if ($userId === null) {
            $userId = Session::getUserId();
        }
        
        $currentUserId = Session::getUserId();
        $user = $this->userModel->getUserWithStats($userId);
        
        if (!$user) {
            Session::flash('error', 'User not found');
            Router::redirect('/home');
        }
        
        // Check if current user is following this user
        $isFollowing = false;
        if ($currentUserId != $userId) {
            $isFollowing = $this->followModel->isFollowing($currentUserId, $userId);
        }
        
        // Get user's posts
        $posts = $this->postModel->getPostsByUser($userId, $currentUserId);
        
        require_once dirname(__DIR__) . '/views/profile/view.php';
    }

// Show edit profile page
    public function editProfile() {
        if (!Session::isLoggedIn()) {
            Router::redirect('/login');
        }
        
        $userId = Session::getUserId();
        $user = $this->userModel->getUserForEdit($userId);
        
        if (!$user) {
            Session::flash('error', 'User not found');
            Router::redirect('/home');
        }
        
        require_once dirname(__DIR__) . '/views/profile/edit.php';
    }
    
    // Handle profile update
    public function updateProfile() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Router::redirect('/profile');
        }
        
        if (!Session::isLoggedIn()) {
            Router::redirect('/login');
        }
        
        $userId = Session::getUserId();
        $username = trim($_POST['username'] ?? '');
        $fullName = trim($_POST['full_name'] ?? '');
        $bio = trim($_POST['bio'] ?? '');
        $currentProfileImage = $_POST['current_profile_image'] ?? 'default.png';
        
        // Validate inputs
        if (empty($username) || empty($fullName)) {
            Session::flash('error', 'Username and full name are required');
            Router::redirect('/profile/edit');
        }
        
        // Check if username is taken (by another user)
        if ($this->userModel->usernameExistsExcept($username, $userId)) {
            Session::flash('error', 'Username already taken');
            Router::redirect('/profile/edit');
        }
        
        // Handle profile image upload
        $profileImage = $currentProfileImage;
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            $uploadedImage = $this->handleProfileImageUpload($_FILES['profile_image']);
            if ($uploadedImage) {
                // Delete old image if not default
                if ($currentProfileImage !== 'default.png') {
                    $oldImagePath = dirname(__DIR__, 2) . '/public/uploads/profiles/' . $currentProfileImage;
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
                $profileImage = $uploadedImage;
            }
        }
        
        // Update profile
        $updateData = [
            'username' => $username,
            'full_name' => $fullName,
            'bio' => $bio,
            'profile_image' => $profileImage
        ];
        
        if ($this->userModel->updateFullProfile($userId, $updateData)) {
            // Update session
            Session::set('username', $username);
            Session::flash('success', 'Profile updated successfully!');
        } else {
            Session::flash('error', 'Failed to update profile');
        }
        
        Router::redirect('/profile');
    }
    
    // Handle profile image upload
    private function handleProfileImageUpload($file) {
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $maxSize = 5 * 1024 * 1024; // 5MB
        
        // Validate file type
        if (!in_array($file['type'], $allowedTypes)) {
            return false;
        }
        
        // Validate file size
        if ($file['size'] > $maxSize) {
            return false;
        }
        
        // Generate unique filename
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'profile_' . uniqid() . '_' . time() . '.' . $extension;
        
        // Upload directory
        $uploadDir = dirname(__DIR__, 2) . '/public/uploads/profiles/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }
        
        $uploadPath = $uploadDir . $filename;
        
        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            return $filename;
        }
        
        return false;
    }
    
    // Follow user
    public function follow() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            exit;
        }
        
        if (!Session::isLoggedIn()) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        
        $followedId = $_POST['user_id'] ?? 0;
        $followerId = Session::getUserId();
        
        // Validate
        if (empty($followedId) || $followedId == $followerId) {
            echo json_encode(['success' => false, 'message' => 'Invalid user']);
            exit;
        }
        
        // Check if user is professional
        $user = $this->userModel->findById($followedId);
        if (!$user || $user['user_type'] !== 'professional' || !$user['is_approved']) {
            echo json_encode(['success' => false, 'message' => 'Can only follow approved professionals']);
            exit;
        }
        
        // Follow
        if ($this->followModel->follow($followerId, $followedId)) {
            // Create notification
            $this->notificationModel->notifyFollow($followedId, $followerId);
            
            $followerCount = $this->followModel->getFollowerCount($followedId);
            
            echo json_encode([
                'success' => true,
                'following' => true,
                'follower_count' => $followerCount
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Already following']);
        }
        exit;
    }
    
    // Unfollow user
    public function unfollow() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            exit;
        }
        
        if (!Session::isLoggedIn()) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        
        $followedId = $_POST['user_id'] ?? 0;
        $followerId = Session::getUserId();
        
        // Validate
        if (empty($followedId)) {
            echo json_encode(['success' => false, 'message' => 'Invalid user']);
            exit;
        }
        
        // Unfollow
        if ($this->followModel->unfollow($followerId, $followedId)) {
            $followerCount = $this->followModel->getFollowerCount($followedId);
            
            echo json_encode([
                'success' => true,
                'following' => false,
                'follower_count' => $followerCount
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to unfollow']);
        }
        exit;
    }
    
    // Get notifications
    public function getNotifications() {
        if (!Session::isLoggedIn()) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        
        $userId = Session::getUserId();
        $notifications = $this->notificationModel->getUserNotifications($userId);
        $unreadCount = $this->notificationModel->getUnreadCount($userId);
        
        echo json_encode([
            'success' => true,
            'notifications' => $notifications,
            'unread_count' => $unreadCount
        ]);
        exit;
    }
    
    // Mark notification as read
    public function markNotificationRead() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            exit;
        }
        
        if (!Session::isLoggedIn()) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        
        $notificationId = $_POST['notification_id'] ?? 0;
        
        if ($this->notificationModel->markAsRead($notificationId)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to mark as read']);
        }
        exit;
    }
    
    // Mark all notifications as read
    public function markAllNotificationsRead() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            exit;
        }
        
        if (!Session::isLoggedIn()) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        
        $userId = Session::getUserId();
        
        if ($this->notificationModel->markAllAsRead($userId)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to mark all as read']);
        }
        exit;
    }
    
    // Show home feed
        public function home() {
            if (!Session::isLoggedIn()) {
                Router::redirect('/login');
            }
            
            $userId = Session::getUserId();
            $userType = Session::getUserType();
            
            // Both fans and professionals see only posts from followed professionals
            if ($userType === 'fan' || $userType === 'professional') {
                $posts = $this->postModel->getFollowedPosts($userId);
                
                // If not following anyone, suggest professionals to follow
                if (empty($posts)) {
                    $professionals = $this->userModel->getAllProfessionals();
                }
            } else {
                // Admins see all posts
                $posts = $this->postModel->getAllPosts($userId);
            }
            
            require_once dirname(__DIR__) . '/views/home/feed.php';
        }

    // Show following list
    public function following($userId = null) {
        if (!Session::isLoggedIn()) {
            Router::redirect('/login');
        }
        
        $currentUserId = Session::getUserId();
        
        // If no user ID provided, show own following list
        if ($userId === null) {
            $userId = $currentUserId;
        }
        
        // Privacy check - only allow users to see their own following list
        if ($userId != $currentUserId) {
            Session::flash('error', 'You can only view your own following list');
            Router::redirect('/profile/' . $userId);
        }
        
        $user = $this->userModel->findById($userId);
        
        if (!$user) {
            Session::flash('error', 'User not found');
            Router::redirect('/home');
        }
        
        // Get list of users this user is following
        $followingList = $this->followModel->getFollowing($userId);
        
        require_once dirname(__DIR__) . '/views/user/following.php';
    }
    
    // Show followers list
    public function followers($userId = null) {
        if (!Session::isLoggedIn()) {
            Router::redirect('/login');
        }
        
        $currentUserId = Session::getUserId();
        
        // If no user ID provided, show own followers list
        if ($userId === null) {
            $userId = $currentUserId;
        }
        
        // Privacy check - only allow users to see their own followers list
        if ($userId != $currentUserId) {
            Session::flash('error', 'You can only view your own followers list');
            Router::redirect('/profile/' . $userId);
        }
        
        $user = $this->userModel->findById($userId);
        
        if (!$user) {
            Session::flash('error', 'User not found');
            Router::redirect('/home');
        }
        
        // Get list of followers
        $followersList = $this->followModel->getFollowers($userId);
        
        require_once dirname(__DIR__) . '/views/user/followers.php';
    }
}