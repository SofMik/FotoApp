<?php

if (!isset($_SESSION['username'])) {
  header("Location: route.php?action=home");
  exit;
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");
?>
<nav class="nav">
  <?php
  if (isset($_SESSION['username'])) {
    echo '<div class="nav_elem"> <p class="nav-intro">Welcome, <span class="username">' . $_SESSION['username'] . '</span>!</p> </div>';
  }
  ?>
  <div class="nav_elem">
    <p class="nav-intro">Enjoy the photos and feel free to leave your comments.</p>
  </div>
  <div class="nav_buttons">

    <form method="POST" action="route.php?action=logout">
      <button type="submit" class="btn nav-btn">Log out</button>
    </form>
    <form action="route.php?action=upload_foto" method="POST" enctype="multipart/form-data">
      <input type="file" id="photo" name="photo" accept="image/*" required hidden>
      <label for="photo" class="btn nav-btn">Choose File</label>
      <button type="submit" class="btn nav-btn">Post Photo</button>
    </form>
  </div>
</nav>
<?php
require_once 'db.php';
require_once 'controllers/GalleryController.php';

$gallery = new GalleryController();
$gallery->showGallery();
?>