<?php
require_once 'db_connect.php';

session_start();
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username && $password) {
        $stmt = $pdo->prepare("SELECT id, username, password_hash FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid username/email or password.";
        }
    } else {
        $error = "Please fill out all fields.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Anime Universe</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="login-bg">
        <form class="login-form" method="post" action="login.php" autocomplete="off">
            <h2>Login</h2>
            <?php if ($error): ?>
                <div class="msg error"><?= $error ?></div>
            <?php endif; ?>
            <div class="input-group">
                <input type="text" name="username" id="username" required />
                <label for="username">Username or Email</label>
            </div>
            <div class="input-group">
                <input type="password" name="password" id="password" required />
                <label for="password">Password</label>
            </div>
            <button type="submit" class="login-submit-btn">Log In</button>
            <div class="back-link">
                <a href="signup.php">Don't have an account? Sign Up</a>
            </div>
            <div class="back-link">
                <a href="index.html">&larr; Back to Home</a>
            </div>
        </form>
    </div>
</body>
</html>