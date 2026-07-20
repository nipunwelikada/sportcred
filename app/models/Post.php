<?php
// Post Model - Handle posts, reactions, and comments

class Post {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Create new post
    public function create($userId, $content, $image = null) {
        $sql = "INSERT INTO posts (user_id, content, image) VALUES (:user_id, :content, :image)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':user_id' => $userId,
            ':content' => $content,
            ':image' => $image
        ]);
    }
    
    // Get all posts from followed professionals (for fans)
    public function getFollowedPosts($userId) {
        $sql = "SELECT p.*, u.username, u.full_name, u.profile_image, u.user_type,
                (SELECT COUNT(*) FROM reactions WHERE post_id = p.id) as reaction_count,
                (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comment_count,
                (SELECT COUNT(*) FROM reactions WHERE post_id = p.id AND user_id = :user_id_react) as user_reacted
                FROM posts p
                INNER JOIN users u ON p.user_id = u.id
                INNER JOIN follows f ON p.user_id = f.followed_id
                WHERE f.follower_id = :user_id_follow AND u.is_approved = 1
                ORDER BY p.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':user_id_react' => $userId,
            ':user_id_follow' => $userId
        ]);
        return $stmt->fetchAll();
    }
    
    // Get all posts (for professionals and admins)
    public function getAllPosts($userId = null) {
        $sql = "SELECT p.*, u.username, u.full_name, u.profile_image, u.user_type,
                (SELECT COUNT(*) FROM reactions WHERE post_id = p.id) as reaction_count,
                (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comment_count";
        
        if ($userId) {
            $sql .= ", (SELECT COUNT(*) FROM reactions WHERE post_id = p.id AND user_id = :user_id) as user_reacted";
        } else {
            $sql .= ", 0 as user_reacted";
        }
        
        $sql .= " FROM posts p
                INNER JOIN users u ON p.user_id = u.id
                WHERE u.is_approved = 1
                ORDER BY p.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        if ($userId) {
            $stmt->execute([':user_id' => $userId]);
        } else {
            $stmt->execute();
        }
        return $stmt->fetchAll();
    }
    
    // Get posts by user ID
    public function getPostsByUser($userId, $currentUserId = null) {
        $sql = "SELECT p.*, u.username, u.full_name, u.profile_image, u.user_type,
                (SELECT COUNT(*) FROM reactions WHERE post_id = p.id) as reaction_count,
                (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comment_count";
        
        if ($currentUserId) {
            $sql .= ", (SELECT COUNT(*) FROM reactions WHERE post_id = p.id AND user_id = :current_user_id) as user_reacted";
        } else {
            $sql .= ", 0 as user_reacted";
        }
        
        $sql .= " FROM posts p
                INNER JOIN users u ON p.user_id = u.id
                WHERE p.user_id = :user_id
                ORDER BY p.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $params = [':user_id' => $userId];
        if ($currentUserId) {
            $params[':current_user_id'] = $currentUserId;
        }
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // Get single post by ID
    public function getPostById($postId, $userId = null) {
        $sql = "SELECT p.*, u.username, u.full_name, u.profile_image, u.user_type,
                (SELECT COUNT(*) FROM reactions WHERE post_id = p.id) as reaction_count,
                (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comment_count";
        
        if ($userId) {
            $sql .= ", (SELECT COUNT(*) FROM reactions WHERE post_id = p.id AND user_id = :user_id_react) as user_reacted";
        } else {
            $sql .= ", 0 as user_reacted";
        }
        
        $sql .= " FROM posts p
                INNER JOIN users u ON p.user_id = u.id
                WHERE p.id = :post_id";
        
        $stmt = $this->db->prepare($sql);
        $params = [':post_id' => $postId];
        if ($userId) {
            $params[':user_id_react'] = $userId;
        }
        $stmt->execute($params);
        return $stmt->fetch();
    }
    
    // Delete post
    public function delete($postId, $userId) {
        $sql = "DELETE FROM posts WHERE id = :post_id AND user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':post_id' => $postId,
            ':user_id' => $userId
        ]);
    }
    
    // ==================== REACTIONS ====================
    
    // Add reaction to post
    public function addReaction($postId, $userId) {
        // Check if already reacted
        if ($this->hasReacted($postId, $userId)) {
            return false;
        }
        
        $sql = "INSERT INTO reactions (post_id, user_id) VALUES (:post_id, :user_id)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':post_id' => $postId,
            ':user_id' => $userId
        ]);
    }
    
    // Remove reaction from post
    public function removeReaction($postId, $userId) {
        $sql = "DELETE FROM reactions WHERE post_id = :post_id AND user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':post_id' => $postId,
            ':user_id' => $userId
        ]);
    }
    
    // Check if user has reacted to post
    public function hasReacted($postId, $userId) {
        $sql = "SELECT COUNT(*) as count FROM reactions WHERE post_id = :post_id AND user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':post_id' => $postId,
            ':user_id' => $userId
        ]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
    
    // Get reaction count for post
    public function getReactionCount($postId) {
        $sql = "SELECT COUNT(*) as count FROM reactions WHERE post_id = :post_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':post_id' => $postId]);
        $result = $stmt->fetch();
        return $result['count'];
    }
    
    // ==================== COMMENTS ====================
    
    // Add comment to post
    public function addComment($postId, $userId, $content) {
        $sql = "INSERT INTO comments (post_id, user_id, content) VALUES (:post_id, :user_id, :content)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':post_id' => $postId,
            ':user_id' => $userId,
            ':content' => $content
        ]);
    }
    
    // Get comments for post
    public function getComments($postId) {
        $sql = "SELECT c.*, u.username, u.full_name, u.profile_image, u.user_type
                FROM comments c
                INNER JOIN users u ON c.user_id = u.id
                WHERE c.post_id = :post_id
                ORDER BY c.created_at ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':post_id' => $postId]);
        return $stmt->fetchAll();
    }
    
    // Delete comment
    public function deleteComment($commentId, $userId) {
        $sql = "DELETE FROM comments WHERE id = :comment_id AND user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':comment_id' => $commentId,
            ':user_id' => $userId
        ]);
    }
    
    // Get comment count for post
    public function getCommentCount($postId) {
        $sql = "SELECT COUNT(*) as count FROM comments WHERE post_id = :post_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':post_id' => $postId]);
        $result = $stmt->fetch();
        return $result['count'];
    }
}