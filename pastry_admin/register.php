<?php
require 'config.php';
session_start();

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email already exists
    $check = $pdo->prepare("SELECT id FROM admin WHERE email=?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
        $error = "Email already exists!";
    } else {
        // Insert admin into admin table
        $stmt = $pdo->prepare("INSERT INTO admin (fullname, email, password, role) VALUES (?, ?, ?, 'admin')");
        $stmt->execute([$fullname, $email, $password]);
        header("Location: login.php"); // redirect to admin login
        exit();
    }
}
?>

<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
<link rel="stylesheet" href="auth.css">

<div class="auth-container">
    <div class="auth-card">
        <h2>Admin Sign Up</h2>

        <?php if($error) echo "<p style='color:red;'>$error</p>"; ?>

        <form method="POST">
            <input type="text" name="fullname" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Sign Up</button>
        </form>

        <p>
            Already have an account? <a href="login.php">Login</a>
        </p>
    </div>
</div>