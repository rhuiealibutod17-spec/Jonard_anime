<?php
session_start();

// Define your hard-coded admin credentials (for demo; use an env file or DB in production)
$admin_username = 'admin';
$admin_password = 'cooljonard012'; // Change this to your strong password

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === $admin_username && $password === $admin_password) {
        // Set an admin session variable
        $_SESSION['is_admin'] = true;
        $_SESSION['admin_username'] = $admin_username;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Invalid admin credentials.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Anime Universe</title>
    <link rel="stylesheet" href="admin_login.css">
</head>
<body>
    <div class="admin-login-bg">
        <form class="admin-login-form" method="post" action="admin_login.php" autocomplete="off">
            <h2>Admin Login</h2>
            <?php if ($error): ?>
                <div class="msg error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <div class="login-group">
                <input type="text" name="username" id="username" required />
                <label for="username">Username</label>
            </div>
            <div class="login-group">
                <input type="password" name="password" id="password" required />
                <label for="password">Password</label>
            </div>
            <button type="submit" class="admin-login-btn">Login</button>
            <div class="back-link">
            </div>
        </form>
    </div>
</body>
</html>