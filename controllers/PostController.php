<?php
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/Comment.php';
session_start();

class PostController {
    public function home() {
        $post = new Post();
        $commentModel = new Comment();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['content'])) {
                $post->addPost($_SESSION['user_id'], $_POST['content']);
            } elseif (isset($_POST['comment']) && isset($_POST['post_id'])) {
                $commentModel->addComment($_POST['post_id'], $_SESSION['user_id'], $_POST['comment']);
            }
        }

        $posts = $post->getAllPosts();
        foreach ($posts as &$p) {
            $p['comments'] = $commentModel->getCommentsByPost($p['id']);
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['like_post_id'])) {
            $post->addLike($_POST['like_post_id']);
        }
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 5;
        $offset = ($page - 1) * $limit;

        $posts = $post->getPostsPaged($offset, $limit);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['delete_post_id'])) {
                $post->deletePost($_POST['delete_post_id'], $_SESSION['user_id']);
                header('Location: index.php?action=home');
                exit;
            }
        
            if (isset($_POST['delete_comment_id'])) {
                $commentModel->deleteComment($_POST['delete_comment_id'], $_SESSION['user_id']);
                header('Location: index.php?action=home');
                exit;
            }
        }
        

        include __DIR__ . '/../views/home.php';
    }
}
?>
