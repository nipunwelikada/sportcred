<?php
// Follow Model - Handle follow/unfollow operations

class Follow {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Follow a professional
    public function follow($followerId, $followedId) {
        // Check if already following
        if ($this->isFollowing($followerId, $followedId)) {
            return false;
        }
        
        $sql = "INSERT INTO follows (follower_id, followed_id) VALUES (:follower_id, :followed_id)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':follower_id' => $followerId,
            ':followed_id' => $followedId
        ]);
    }
    
    // Unfollow a professional
    public function unfollow($followerId, $followedId) {
        $sql = "DELETE FROM follows WHERE follower_id = :follower_id AND followed_id = :followed_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':follower_id' => $followerId,
            ':followed_id' => $followedId
        ]);
    }
    
    // Check if user is following another user
    public function isFollowing($followerId, $followedId) {
        $sql = "SELECT COUNT(*) as count FROM follows WHERE follower_id = :follower_id AND followed_id = :followed_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':follower_id' => $followerId,
            ':followed_id' => $followedId
        ]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
    
    // Get all users that a user is following
    public function getFollowing($userId) {
        $sql = "SELECT u.* FROM users u
                INNER JOIN follows f ON u.id = f.followed_id
                WHERE f.follower_id = :user_id
                ORDER BY f.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }
    
    // Get all followers of a user
    public function getFollowers($userId) {
        $sql = "SELECT u.* FROM users u
                INNER JOIN follows f ON u.id = f.follower_id
                WHERE f.followed_id = :user_id
                ORDER BY f.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }
    
    // Get follower count
    public function getFollowerCount($userId) {
        $sql = "SELECT COUNT(*) as count FROM follows WHERE followed_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        $result = $stmt->fetch();
        return $result['count'];
    }
    
    // Get following count
    public function getFollowingCount($userId) {
        $sql = "SELECT COUNT(*) as count FROM follows WHERE follower_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        $result = $stmt->fetch();
        return $result['count'];
    }
    
    // Get IDs of professionals that user is following
    public function getFollowedProfessionalIds($userId) {
        $sql = "SELECT f.followed_id FROM follows f
                INNER JOIN users u ON f.followed_id = u.id
                WHERE f.follower_id = :user_id AND u.user_type = 'professional' AND u.is_approved = 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        $results = $stmt->fetchAll();
        
        return array_column($results, 'followed_id');
    }
}