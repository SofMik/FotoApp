<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Message</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: 'Noto Sans', sans-serif;
            background: linear-gradient(to bottom, #0e0e0e, #1a1a1a);
        }
        .message {
            padding: 20px;
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            border: none;
            color:white;
            font-size: 20px;
            border-radius: 8px;
        }
    </style>
    <script>
        setTimeout(function() {
        const referrer = document.referrer || '/'; // если нет — на главную
        window.location.href = referrer;
    }, 2500);
    </script>
</head>
<body>
    <div class="message">
        <?= htmlspecialchars($_GET['text'] ?? 'Ready!') ?>
    </div>
</body>
</html>
