<?php
require_once __DIR__ . '/../db.php';

class GalleryController
{
    private $pdo;
    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function showGallery()
    {

        $sql = "
            SELECT images.id, images.filename, images.uploaded_at, users.username, images.user_id
            FROM images
            JOIN users ON images.user_id = users.id
            ORDER BY images.uploaded_at DESC
        ";

        $stmt = $this->pdo->query($sql);
        $images = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $pdo = $this->pdo;


        include __DIR__ . '/../views/gallery_view.php';
    }
}
