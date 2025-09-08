<?php
require_once 'db.php';

class CommentController
{

    public static function add($pdo)
    {

        $imageId = $_POST['image_id'] ?? null;
        $text = $_POST['text'] ?? '';
        $userId = $_SESSION['user_id'] ?? null;

        if ($imageId && $text && $userId) {

            $stmt = $pdo->prepare("INSERT INTO comments (image_id, text, user_id, created_at) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$imageId, $text, $userId]);
            $commentId = $pdo->lastInsertId();

            $userStmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
            $userStmt->execute([$userId]);
            $username = $userStmt->fetchColumn();

            $html = "
    <div class='comment'>
        <small>" . date('d.m.Y H:i') . ", Comment by <strong>" . htmlspecialchars($username) . "</strong></small>
        <p class='comment-text'>" . htmlspecialchars($text) . "</p>
        <form class='delete-comment-form' data-comment-id='" . $commentId . "'>
            <button type='submit' class='btn photo-btn'>Delete Comment</button>
        </form>
    </div>";



            echo json_encode(['success' => true, 'html' => $html]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error']);
        }
        exit;
    }

    public static function getByImage($pdo, $imageId)
    {

        $stmt = $pdo->prepare("
        SELECT c.id, c.text, c.created_at, c.user_id, u.username 
        FROM comments c 
        JOIN users u ON c.user_id = u.id 
        WHERE c.image_id = :image_id 
        ORDER BY c.created_at ASC
        ");

        $stmt->execute([':image_id' => $imageId]);
        return $stmt->fetchAll();
    }

    public static function delete($pdo)
    {
        $commentId = $_POST['comment_id'] ?? null;
        $userId = $_SESSION['user_id'] ?? null;

        if (!$commentId || !$userId) {
            echo json_encode(['success' => false, 'message' => 'no dates']);
            exit;
        }

        $stmt = $pdo->prepare("SELECT user_id FROM comments WHERE id = ?");
        $stmt->execute([$commentId]);
        $comment = $stmt->fetch();

        if ($comment && $comment['user_id'] == $userId) {
            $deleteStmt = $pdo->prepare("DELETE FROM comments WHERE id = ?");
            $deleteStmt->execute([$commentId]);
            echo json_encode(['success' => true]);
        }
        exit;
    }
}
