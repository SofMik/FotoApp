<?php foreach ($images as $img): ?>
    <div class="image-block">
        <div class="image-actions">
            <p class='photo-text'>Photo uploaded by user <strong><?= htmlspecialchars($img['username']) ?></strong>,
                date:<?= date('d.m.Y H:i', strtotime($img['uploaded_at'])) ?></p>
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['user_id'] == $img['user_id']): ?>
                    <form method="post" action="route.php?action=delete" style="display:inline;">
                        <input type="hidden" name="image_id" value="<?= $img['id'] ?>">
                        <button type="submit" class="btn photo-btn">Delete Photo</button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <div class="photo-box">
            <img class="img" src="uploads/<?= htmlspecialchars($img['filename']) ?>" alt="Фото">
        </div>
        <div class="comment-block">
            <?php if (isset($_SESSION['user_id'])): ?>
                <form id="commentForm<?= $img['id'] ?>" class="comment-form" data-image-id="<?= $img['id'] ?>">
                    <textarea class="comment-textarea" name="text" placeholder="Write your comment here..." required></textarea>
                </form>
                <button type="submit" class="btn photo-btn" form="commentForm<?= $img['id'] ?>">Add Comment</button>
        </div>
    <?php endif; ?>

    <?php
    require_once __DIR__ . '/../controllers/CommentController.php';
    $comments = CommentController::getByImage($pdo, $img['id']);
    ?>
        <div class="comments">
        <?php if ($comments): ?>
            <?php foreach ($comments as $comment): ?>
                <div class="comment">
                    <small><?= date('d.m.Y H:i', strtotime($comment['created_at'])) ?>,
                        Comment by<strong> <?= htmlspecialchars($comment['username']) ?></strong>
                    </small>
                    <p class='comment-text'><?= htmlspecialchars($comment['text']) ?></p>
                    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $comment['user_id']): ?>
                        <form class="delete-comment-form" data-comment-id="<?= $comment['id'] ?>">
                            <button type="submit" class="btn photo-btn">Delete Comment</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="no-comments">No comments yet.</p>
        <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>

<script src="<?= BASE_URL ?>assets/js/comments.js"></script>