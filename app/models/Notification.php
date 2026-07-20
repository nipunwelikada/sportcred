<?php
// Notification Model - Handle notification operations

class Notification {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Create notification
    public function create($userId, $type, $content, $postId = null, $fromUserId = null) {
        $sql = "INSERT INTO notifications (user_id, type, content, post_id, from_user_id) 
                VALUES (:user_id, :type, :content, :post_id, :from_user_id)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':user_id' => $userId,
            ':type' => $type,
            ':content' => $content,
            ':post_id' => $postId,
            ':from_user_id' => $fromUserId
        ]);
    }
    
    // Get user notifications
    public function getUserNotifications($userId, $limit = 20) {
        $sql = "SELECT n.*, u.username, u.full_name, u.profile_image
                FROM notifications n
                LEFT JOIN users u ON n.from_user_id = u.id
                WHERE n.user_id = :user_id
                ORDER BY n.created_at DESC
                LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // Get unread notification count
    public function getUnreadCount($userId) {
        $sql = "SELECT COUNT(*) as count FROM notifications WHERE user_id = :user_id AND is_read = 0";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        $result = $stmt->fetch();
        return $result['count'];
    }
    
    // Mark notification as read
    public function markAsRead($notificationId) {
        $sql = "UPDATE notifications SET is_read = 1 WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $notificationId]);
    }
    
    // Mark all notifications as read
    public function markAllAsRead($userId) {
        $sql = "UPDATE notifications SET is_read = 1 WHERE user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':user_id' => $userId]);
    }
    
    // Delete notification
    public function delete($notificationId, $userId) {
        $sql = "DELETE FROM notifications WHERE id = :id AND user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $notificationId,
            ':user_id' => $userId
        ]);
    }
    
    // Create notification for post reaction
    public function notifyReaction($postOwnerId, $reactorId, $postId) {
        // Don't notify if user reacted to own post
        if ($postOwnerId == $reactorId) {
            return false;
        }
        
        $content = "reacted to your post";
        return $this->create($postOwnerId, 'reaction', $content, $postId, $reactorId);
    }
    
    // Create notification for comment
    public function notifyComment($postOwnerId, $commenterId, $postId) {
        // Don't notify if user commented on own post
        if ($postOwnerId == $commenterId) {
            return false;
        }
        
        $content = "commented on your post";
        return $this->create($postOwnerId, 'comment', $content, $postId, $commenterId);
    }
    
    // Create notification for follow
    public function notifyFollow($followedId, $followerId) {
        $content = "started following you";
        return $this->create($followedId, 'follow', $content, null, $followerId);
    }
    
    // Delete old notifications (older than 30 days)
    public function deleteOldNotifications() {
        $sql = "DELETE FROM notifications WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute();
    }
}