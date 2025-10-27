<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        echo "Error: Username and password cannot be empty.<br>";
        echo "<a href='" . ($action === 'login' ? "login.php" : "register.php") . "'>Back</a>";
        exit;
    }

    if ($action === 'create') {
        // Check if username exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            echo "Error: Username already exists.<br>";
            echo "<a href='register.php'>Back</a>";
            exit;
        }

        // Insert user
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
        $stmt->execute([$username, $hashed]);

        echo "Account created successfully!<br><a href='login.php'>Login now</a>";
    }

    if ($action === 'login') {
        $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if (!$user) {
            echo "Error: Username not found.<br><a href='login.php'>Back</a>";
            exit;
        }

        if (password_verify($password, $user['password_hash'])) {
            echo "Login successful! Welcome, $username.<br><a href='login.php'>Back</a>";
        } else {
            echo "Error: Incorrect password.<br><a href='login.php'>Back</a>";
        }
    }
}
?>
