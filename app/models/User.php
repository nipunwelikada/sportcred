<?php
// User Model - Handle all user database operations

class User {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Create new user
    public function create($data) {
        $sql = "INSERT INTO users (username, email, password, user_type, full_name, bio, profile_image, is_approved) 
                VALUES (:username, :email, :password, :user_type, :full_name, :bio, :profile_image, :is_approved)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':username' => $data['username'],
            ':email' => $data['email'],
            ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
            ':user_type' => $data['user_type'],
            ':full_name' => $data['full_name'] ?? null,
            ':bio' => $data['bio'] ?? null,
            ':profile_image' => $data['profile_image'] ?? 'default.png',
            ':is_approved' => $data['user_type'] === 'fan' ? 1 : 0
        ]);
    }
    
    // Find user by email
    public function findByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }
    
    // Find user by username
    public function findByUsername($username) {
        $sql = "SELECT * FROM users WHERE username = :username";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':username' => $username]);
        return $stmt->fetch();
    }
    
    // Find user by ID
    public function findById($id) {
        $sql = "SELECT * FROM users WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    // Verify user password
    public function verifyPassword($email, $password) {
        $user = $this->findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
    
    // Check if user is approved (for professionals)
    public function isApproved($userId) {
        $sql = "SELECT is_approved FROM users WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $userId]);
        $result = $stmt->fetch();
        return $result ? (bool)$result['is_approved'] : false;
    }
    
    // Get all pending professionals
    public function getPendingProfessionals() {
        $sql = "SELECT * FROM users WHERE user_type = 'professional' AND is_approved = 0 ORDER BY created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    // Approve professional
    public function approveProfessional($userId) {
        $sql = "UPDATE users SET is_approved = 1 WHERE id = :id AND user_type = 'professional'";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $userId]);
    }
    
    // Reject professional
    public function rejectProfessional($userId) {
        $sql = "DELETE FROM users WHERE id = :id AND user_type = 'professional' AND is_approved = 0";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $userId]);
    }
    
    // Get all approved professionals
    public function getAllProfessionals() {
        $sql = "SELECT * FROM users WHERE user_type = 'professional' AND is_approved = 1 ORDER BY created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    // Update user profile
    public function updateProfile($userId, $data) {
        $sql = "UPDATE users SET full_name = :full_name, bio = :bio, profile_image = :profile_image 
                WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $userId,
            ':full_name' => $data['full_name'],
            ':bio' => $data['bio'],
            ':profile_image' => $data['profile_image']
        ]);
    }

    // Get user for editing
    public function getUserForEdit($userId) {
        $sql = "SELECT id, username, email, full_name, bio, profile_image, user_type FROM users WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $userId]);
        return $stmt->fetch();
    }
    
    // Update user profile (full update)
    public function updateFullProfile($userId, $data) {
        $sql = "UPDATE users SET 
                full_name = :full_name, 
                bio = :bio, 
                profile_image = :profile_image,
                username = :username
                WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $userId,
            ':full_name' => $data['full_name'],
            ':bio' => $data['bio'],
            ':profile_image' => $data['profile_image'],
            ':username' => $data['username']
        ]);
    }
    
    // Check if username exists (excluding current user)
    public function usernameExistsExcept($username, $userId) {
        $sql = "SELECT COUNT(*) as count FROM users WHERE username = :username AND id != :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':username' => $username,
            ':id' => $userId
        ]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
    
    // Get user with follower count
    public function getUserWithStats($userId) {
        $sql = "SELECT u.*, 
                (SELECT COUNT(*) FROM follows WHERE followed_id = u.id) as follower_count,
                (SELECT COUNT(*) FROM follows WHERE follower_id = u.id) as following_count,
                (SELECT COUNT(*) FROM posts WHERE user_id = u.id) as post_count
                FROM users u WHERE u.id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $userId]);
        return $stmt->fetch();
    }
}