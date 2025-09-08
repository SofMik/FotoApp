<nav class="nav">
  <div class="nav_elem">
    <p class="nav-intro">
      Join our gallery community — register or log in to upload your own photos and leave comments!
    </p>
  </div>
  <div class="nav_buttons">
    <div class="nav_elem"> <a href="index.php?action=form" class="btn nav-btn">Register</a> </div>
    <div class="nav_elem"> <a href="index.php?action=form" class="btn nav-btn">Log in</a> </div>
  </div>
</nav>
<?php
require_once 'db.php';
require_once 'controllers/GalleryController.php';
$gallery = new GalleryController();
$gallery->showGallery();
?>