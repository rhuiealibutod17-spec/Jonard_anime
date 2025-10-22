<?php
require_once 'db_connect.php'; // Add this line

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username && $email && $password) {
        // Check if user/email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $error = "Username or Email already exists.";
        } else {
            // Hash the password!
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Insert the user
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
           if ($stmt->execute([$username, $email, $password_hash])) {
              header("Location: login.php?signup=success");
             exit;
            } else {
                   $error = "Sign up failed. Please try again.";
                }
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
    <title>Sign Up | Anime Universe</title>
    <link rel="stylesheet" href="signup.css">
</head>
<body>
    <div class="signup-bg">
        <form class="signup-form" method="post" action="signup.php" autocomplete="off">
            <h2>Sign Up</h2>
            <?php if ($success): ?>
                <div class="msg success"><?= $success ?></div>
            <?php elseif ($error): ?>
                <div class="msg error"><?= $error ?></div>
            <?php endif; ?>
            <div class="input-group">
                <input type="text" name="username" id="username" required />
                <label for="username">Username</label>
            </div>
            <div class="input-group">
                <input type="email" name="email" id="email" required />
                <label for="email">Email</label>
            </div>
            <div class="input-group">
                <input type="password" name="password" id="password" required />
                <label for="password">Password</label>
            </div>
            <button type="submit" class="signup-submit-btn">Create Account</button>
            <div class="back-link">
                <a href="index.php">&larr; Back to Home</a>
            </div>
        </form>
    </div>
</body>
</html>