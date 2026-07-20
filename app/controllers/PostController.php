<?php
// Post Controller - Handle post creation, reactions, comments

require_once dirname(__DIR__) . '/models/Post.php';
require_once dirname(__DIR__) . '/models/Notification.php';
require_once dirname(__DIR__) . '/core/Session.php';

class PostController {
    private $postModel;
    private $notificationModel;
    
    public function __construct() {
        $this->postModel = new Post();
        $this->notificationModel = new Notification();
    }
    
    // Create new post
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Router::redirect('/home');
        }
        
        if (!Session::isLoggedIn()) {
            Router::redirect('/login');
        }
        
        $userId = Session::getUserId();
        $content = trim($_POST['content'] ?? '');
        $image = null;
        
        // Validate content
        if (empty($content)) {
            Session::flash('error', 'Post content cannot be empty');
            Router::redirect('/home');
        }
        
        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $image = $this->handleImageUpload($_FILES['image']);
            if (!$image) {
                Session::flash('error', 'Failed to upload image');
                Router::redirect('/home');
            }
        }
        
        // Create post
        if ($this->postModel->create($userId, $content, $image)) {
            Session::flash('success', 'Post created successfully!');
        } else {
            Session::flash('error', 'Failed to create post');
        }
        
        Router::redirect('/home');
    }
    
    // Handle image upload
    private function handleImageUpload($file) {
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
        $filename = uniqid() . '_' . time() . '.' . $extension;
        
        // Upload directory
        $uploadDir = dirname(__DIR__, 2) . '/public/uploads/posts/';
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
    
    // Toggle reaction (like/unlike)
    public function react() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            exit;
        }
        
        if (!Session::isLoggedIn()) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        
        $postId = $_POST['post_id'] ?? 0;
        $userId = Session::getUserId();
        
        if (empty($postId)) {
            echo json_encode(['success' => false, 'message' => 'Invalid post']);
            exit;
        }
        
        // Check if already reacted
        if ($this->postModel->hasReacted($postId, $userId)) {
            // Remove reaction
            $this->postModel->removeReaction($postId, $userId);
            $reacted = false;
        } else {
            // Add reaction
            $this->postModel->addReaction($postId, $userId);
            $reacted = true;
            
            // Create notification
            $post = $this->postModel->getPostById($postId);
            if ($post && $post['user_id'] != $userId) {
                $this->notificationModel->notifyReaction($post['user_id'], $userId, $postId);
            }
        }
        
        $reactionCount = $this->postModel->getReactionCount($postId);
        
        echo json_encode([
            'success' => true,
            'reacted' => $reacted,
            'reaction_count' => $reactionCount
        ]);
        exit;
    }
    
    // Add comment
    public function addComment() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            exit;
        }
        
        if (!Session::isLoggedIn()) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        
        $postId = $_POST['post_id'] ?? 0;
        $content = trim($_POST['content'] ?? '');
        $userId = Session::getUserId();
        
        if (empty($postId) || empty($content)) {
            echo json_encode(['success' => false, 'message' => 'Invalid input']);
            exit;
        }
        
        // Add comment
        if ($this->postModel->addComment($postId, $userId, $content)) {
            // Create notification
            $post = $this->postModel->getPostById($postId);
            if ($post && $post['user_id'] != $userId) {
                $this->notificationModel->notifyComment($post['user_id'], $userId, $postId);
            }
            
            // Get updated comments
            $comments = $this->postModel->getComments($postId);
            $commentCount = $this->postModel->getCommentCount($postId);
            
            echo json_encode([
                'success' => true,
                'comments' => $comments,
                'comment_count' => $commentCount
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add comment']);
        }
        exit;
    }
    
    // Get comments for a post
    public function getComments() {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            exit;
        }
        
        $postId = $_GET['post_id'] ?? 0;
        
        if (empty($postId)) {
            echo json_encode(['success' => false, 'message' => 'Invalid post']);
            exit;
        }
        
        $comments = $this->postModel->getComments($postId);
        
        echo json_encode([
            'success' => true,
            'comments' => $comments
        ]);
        exit;
    }
    
    // Show edit post page
    public function edit($postId) {
        if (!Session::isLoggedIn()) {
            Router::redirect('/login');
        }
        
        $userId = Session::getUserId();
        
        // Get post
        $post = $this->postModel->getPostById($postId, $userId);
        
        if (!$post) {
            Session::flash('error', 'Post not found');
            Router::redirect('/home');
        }
        
        // Check if user owns this post
        if ($post['user_id'] != $userId) {
            Session::flash('error', 'You can only edit your own posts');
            Router::redirect('/home');
        }
        
        require_once dirname(__DIR__) . '/views/post/edit.php';
    }
    
    // Handle post update
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Router::redirect('/home');
        }
        
        if (!Session::isLoggedIn()) {
            Router::redirect('/login');
        }
        
        $postId = $_POST['post_id'] ?? '';
        $content = trim($_POST['content'] ?? '');
        $removeImage = isset($_POST['remove_image']);
        $userId = Session::getUserId();
        
        // Validate
        if (empty($postId) || empty($content)) {
            Session::flash('error', 'Post content is required');
            Router::redirect('/post/edit/' . $postId);
        }
        
        // Get existing post
        $post = $this->postModel->getPostById($postId, $userId);
        
        if (!$post || $post['user_id'] != $userId) {
            Session::flash('error', 'Unauthorized');
            Router::redirect('/home');
        }
        
        $currentImage = $post['image'];
        $newImage = $currentImage;
        
        // Handle image removal
        if ($removeImage && !empty($currentImage)) {
            $imagePath = dirname(__DIR__, 2) . '/public/uploads/posts/' . $currentImage;
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
            $newImage = null;
        }
        
        // Handle new image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadedImage = $this->handleImageUpload($_FILES['image']);
            if ($uploadedImage) {
                // Delete old image if exists
                if (!empty($currentImage)) {
                    $oldImagePath = dirname(__DIR__, 2) . '/public/uploads/posts/' . $currentImage;
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
                $newImage = $uploadedImage;
            }
        }
        
        // Update post
        $sql = "UPDATE posts SET content = :content, image = :image WHERE id = :id AND user_id = :user_id";
        $stmt = Database::getInstance()->getConnection()->prepare($sql);
        $success = $stmt->execute([
            ':content' => $content,
            ':image' => $newImage,
            ':id' => $postId,
            ':user_id' => $userId
        ]);
        
        if ($success) {
            Session::flash('success', 'Post updated successfully');
        } else {
            Session::flash('error', 'Failed to update post');
        }
        
        Router::redirect('/home');
    }
    
    // Delete post (AJAX - returns JSON)
    public function deletePost() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            exit;
        }
        
        if (!Session::isLoggedIn()) {
            echo json_encode(['success' => false, 'message' => 'Not authenticated']);
            exit;
        }
        
        $postId = $_POST['post_id'] ?? '';
        $userId = Session::getUserId();
        
        if (empty($postId)) {
            echo json_encode(['success' => false, 'message' => 'Post ID required']);
            exit;
        }
        
        // Get post to verify ownership and get image
        $post = $this->postModel->getPostById($postId, $userId);
        
        if (!$post) {
            echo json_encode(['success' => false, 'message' => 'Post not found']);
            exit;
        }
        
        if ($post['user_id'] != $userId) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        
        // Delete image if exists
        if (!empty($post['image'])) {
            $imagePath = dirname(__DIR__, 2) . '/public/uploads/posts/' . $post['image'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        
        // Delete related data
        $db = Database::getInstance()->getConnection();
        
        // Delete reactions
        $stmt = $db->prepare("DELETE FROM reactions WHERE post_id = :post_id");
        $stmt->execute([':post_id' => $postId]);
        
        // Delete comments
        $stmt = $db->prepare("DELETE FROM comments WHERE post_id = :post_id");
        $stmt->execute([':post_id' => $postId]);
        
        // Delete notifications related to this post
        $stmt = $db->prepare("DELETE FROM notifications WHERE post_id = :post_id");
        $stmt->execute([':post_id' => $postId]);
        
        // Delete post
        $success = $this->postModel->delete($postId, $userId);
        
        if ($success) {
            echo json_encode(['success' => true, 'message' => 'Post deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete post']);
        }
        exit;
    }
}