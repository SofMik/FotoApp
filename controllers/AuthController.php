<?php
class AuthController
{
    public function register()
    {
        require_once __DIR__ . '/../db.php';
        global $pdo;
        if (!isset($_POST['username'], $_POST['password'], $_POST['email'])) {
            die("Form data is missing.");
        }

        $username = $_POST['username'];
        $password_raw = $_POST['password'];
        $email = $_POST['email'];
        $password_hashed = password_hash($password_raw, PASSWORD_DEFAULT);
        $created_at = date('Y-m-d H:i:s');

        $sql = "INSERT INTO users (username, password, email, created_at)
                VALUES (:username, :password, :email, :created_at)";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':username' => $username,
                ':password' => $password_hashed,
                ':email' => $email,
                ':created_at' => $created_at
            ]);


            $text = urlencode("User $username successfully registered! Log in to your account to enable gallery uploads and commenting.");
            header("Location: " . BASE_URL . "views/mes.php?text=$text");
            exit;
        } catch (PDOException $e) {

            if (str_contains($e->getMessage(), 'Duplicate entry')) {
                $text = urlencode("This username is already taken. Please choose another one.");
            } else {
                $text = urlencode("Registration failed. Please try again later.");
            }

            header("Location: " . BASE_URL . "views/mes.php?text=$text");
            exit;
        }
    }

    public function login()
    {
        require_once __DIR__ . '/../db.php';
        global $pdo;
        if (!isset($_POST['username'], $_POST['password'])) {


            $text = urlencode("Please fill in both username and password.");
            header("Location: " . BASE_URL . "views/mes.php?text=$text");
            exit;
        }


        $username = $_POST['username'];
        $password_raw = $_POST['password'];

        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password_raw, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_id'] = $user['id'];
            header("Location: route.php?action=auth_home");
        } else {

            $text = urlencode("Invalid username or password!");
            header("Location: " . BASE_URL . "views/mes.php?text=$text");
            exit;
        }
    }

    public function logout()
    {
        require_once __DIR__ . '/../db.php';
        session_start();
        $_SESSION = [];
        session_unset();

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        session_destroy();
        header('Location: route.php?action=home');
        exit;
    }
}
