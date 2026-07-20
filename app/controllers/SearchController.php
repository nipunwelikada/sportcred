<?php
// Search Controller - Handle search functionality

require_once dirname(__DIR__) . '/models/User.php';
require_once dirname(__DIR__) . '/models/Post.php';
require_once dirname(__DIR__) . '/core/Session.php';

class SearchController {
    private $userModel;
    private $postModel;
    
    public function __construct() {
        $this->userModel = new User();
        $this->postModel = new Post();
    }
    
    // Show search page
    public function index() {
        if (!Session::isLoggedIn()) {
            Router::redirect('/login');
        }
        
        $query = $_GET['q'] ?? '';
        $type = $_GET['type'] ?? 'all'; // all, users, posts
        
        $users = [];
        $posts = [];
        
        if (!empty($query)) {
            if ($type === 'all' || $type === 'users') {
                $users = $this->searchUsers($query);
            }
            
            if ($type === 'all' || $type === 'posts') {
                $posts = $this->searchPosts($query);
            }
        }
        
        require_once dirname(__DIR__) . '/views/search/results.php';
    }
    
    // Search users (professionals and fans)
    private function searchUsers($query) {
        $db = Database::getInstance()->getConnection();
        
        $searchTerm = '%' . $query . '%';
        
        $sql = "SELECT u.*, 
                (SELECT COUNT(*) FROM follows WHERE followed_id = u.id) as follower_count,
                (SELECT COUNT(*) FROM posts WHERE user_id = u.id) as post_count
                FROM users u
                WHERE (u.username LIKE :query1 
                   OR u.full_name LIKE :query2 
                   OR u.email LIKE :query3
                   OR u.bio LIKE :query4)
                AND u.is_approved = 1
                AND u.user_type != 'admin'
                ORDER BY 
                    CASE 
                        WHEN u.user_type = 'professional' THEN 1
                        ELSE 2
                    END,
                    follower_count DESC
                LIMIT 50";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':query1' => $searchTerm,
            ':query2' => $searchTerm,
            ':query3' => $searchTerm,
            ':query4' => $searchTerm
        ]);
        return $stmt->fetchAll();
    }
    
    // Search posts
    private function searchPosts($query) {
        $db = Database::getInstance()->getConnection();
        $userId = Session::getUserId();
        
        $sql = "SELECT p.*, u.username, u.full_name, u.profile_image, u.user_type,
                (SELECT COUNT(*) FROM reactions WHERE post_id = p.id) as reaction_count,
                (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comment_count,
                (SELECT COUNT(*) FROM reactions WHERE post_id = p.id AND user_id = :user_id) as user_reacted
                FROM posts p
                INNER JOIN users u ON p.user_id = u.id
                WHERE p.content LIKE :query
                AND u.is_approved = 1
                ORDER BY p.created_at DESC
                LIMIT 50";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':query' => '%' . $query . '%',
            ':user_id' => $userId
        ]);
        return $stmt->fetchAll();
    }
    
    // AJAX search suggestions
    public function suggestions() {
        if (!Session::isLoggedIn()) {
            echo json_encode(['success' => false]);
            exit;
        }
        
        $query = $_GET['q'] ?? '';
        
        if (empty($query) || strlen($query) < 2) {
            echo json_encode(['success' => true, 'suggestions' => []]);
            exit;
        }
        
        $db = Database::getInstance()->getConnection();
        
        // Get top 5 users
        $sql = "SELECT id, username, full_name, profile_image, user_type
                FROM users
                WHERE (username LIKE :query OR full_name LIKE :query)
                AND is_approved = 1
                AND user_type != 'admin'
                ORDER BY 
                    CASE 
                        WHEN user_type = 'professional' THEN 1
                        ELSE 2
                    END
                LIMIT 5";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([':query' => '%' . $query . '%']);
        $suggestions = $stmt->fetchAll();
        
        echo json_encode(['success' => true, 'suggestions' => $suggestions]);
        exit;
    }
}