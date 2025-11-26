<?php
require_once __DIR__ . '/../config/database.php';

class Post {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function addPost($user_id, $content) {
        $query = "INSERT INTO posts SET user_id=:user_id, content=:content";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":content", $content);
        return $stmt->execute();
    }

    public function getAllPosts() {
        $query = "SELECT posts.*, users.firstname, users.lastname FROM posts
                  JOIN users ON posts.user_id = users.id
                  ORDER BY posts.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function addLike($post_id) {
        $query = "UPDATE posts SET like_count = like_count + 1 WHERE id = :post_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':post_id', $post_id);
        return $stmt->execute();
    }
    public function getPostsPaged($offset, $limit) {
        $query = "SELECT posts.*, users.firstname, users.lastname FROM posts 
                  JOIN users ON posts.user_id = users.id
                  ORDER BY posts.created_at DESC
                  LIMIT :offset, :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function deletePost($post_id, $user_id) {
        $query = "DELETE FROM posts WHERE id = :post_id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':post_id', $post_id);
        $stmt->bindParam(':user_id', $user_id);
        return $stmt->execute();
    }
    
}
?>
