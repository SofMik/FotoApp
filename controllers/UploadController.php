<?php
class UploadController
{
    public function uploadFoto()
    {
        require_once __DIR__ . '/../db.php';
        global $pdo;

        if (!isset($_SESSION['username'])) {
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photo'])) {


            $file = $_FILES['photo'];
            $filename = basename($file['name']);
            $filetype = $file['type'];
            $tmpPath = $file['tmp_name'];
            $targetPath = __DIR__ . '/../uploads/' . $filename;

            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (!in_array($filetype, $allowedTypes)) {
                $text = urlencode("Invalid file type! Please upload an image file!");
                header("Location: " . BASE_URL . "views/mes.php?text=$text");
               // header("Location: /NewGalleryApp/App/views/mes.php?text=$text");
                return;
            }
            if (!move_uploaded_file($tmpPath, $targetPath)) {
                $text = urlencode("Error!");
                header("Location: " . BASE_URL . "views/mes.php?text=$text");
                return;
            }

            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username");
            $stmt->execute([':username' => $_SESSION['username']]);
            $user = $stmt->fetch();

            if ($user) {

                $sql = "INSERT INTO images (filename, user_id) VALUES (:filename, :user_id)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':filename' => $filename,
                    ':user_id' => $user['id']
                ]);

                $text = urlencode("Upload complete — your image is stored!");
                header("Location: " . BASE_URL . "views/mes.php?text=$text");
                exit;
            } else {
                $text = urlencode("No user!");
                header("Location: " . BASE_URL . "views/mes.php?text=$text");
            }
        }
    }

    public function deleteFoto()
    {
        require_once __DIR__ . '/../db.php';
        global $pdo;

        if (!isset($_SESSION['user_id'])) {
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['image_id'])) {
            $imageId = $_POST['image_id'];

            $stmt = $pdo->prepare("SELECT user_id FROM images WHERE id = :id");
            $stmt->execute([':id' => $imageId]);
            $image = $stmt->fetch();

            if ($image && $image['user_id'] == $_SESSION['user_id']) {
                if (!empty($image['filename'])) {
                    $filePath = __DIR__ . '/../uploads/' . $image['filename'];

                    if (file_exists($filePath) && is_file($filePath)) {
                        unlink($filePath);
                    }
                }


                $stmt = $pdo->prepare("DELETE FROM images WHERE id = :id");
                $stmt->execute([':id' => $imageId]);

                $text = urlencode("Photo deleted!");
                header("Location: " . BASE_URL . "views/mes.php?text=$text");
            }
        }
    }
}
