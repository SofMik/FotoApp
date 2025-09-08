<?php require_once(__DIR__ . '/../config.php'); ?>
<?php global $viewPath; ?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>FotoApp</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Courgette&family=Lora:ital,wght@0,400..700;1,400..700&family=Noto+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
</head>

<body>
    <?php include 'partials/header.php'; ?>

    <main>
        <?php include $viewPath; ?>
    </main>

    <?php include 'partials/footer.php'; ?>

</body>

</html>