<?php
// Password Reset Model

class PasswordReset {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Create password reset token
    public function createToken($email) {
        // Generate random token
        $token = bin2hex(random_bytes(32));
        
        // Set expiration (1 hour from now)
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        // Delete any existing tokens for this email
        $this->deleteByEmail($email);
        
        // Insert new token
        $sql = "INSERT INTO password_resets (email, token, expires_at) VALUES (:email, :token, :expires_at)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':email' => $email,
            ':token' => $token,
            ':expires_at' => $expiresAt
        ]);
        
        return $token;
    }
    
    // Verify token and get email
    public function verifyToken($token) {
        $sql = "SELECT email, expires_at FROM password_resets WHERE token = :token";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':token' => $token]);
        $result = $stmt->fetch();
        
        if (!$result) {
            return false;
        }
        
        // Check if token has expired
        if (strtotime($result['expires_at']) < time()) {
            $this->deleteToken($token);
            return false;
        }
        
        return $result['email'];
    }
    
    // Delete token after use
    public function deleteToken($token) {
        $sql = "DELETE FROM password_resets WHERE token = :token";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':token' => $token]);
    }
    
    // Delete all tokens for an email
    public function deleteByEmail($email) {
        $sql = "DELETE FROM password_resets WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
    }
    
    // Clean up expired tokens
    public function cleanupExpired() {
        $sql = "DELETE FROM password_resets WHERE expires_at < NOW()";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
    }
}