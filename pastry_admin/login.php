<?php
require 'config.php';
session_start();

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Query the separate admin table
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['fullname'] = $admin['fullname'];
        header("Location: dashboard.php"); // admin dashboard
        exit();
    } else {
        $error = "Invalid email or password!";
    }
}
?>

<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
<link rel="stylesheet" href="auth.css">

<div class="auth-container">
    <div class="auth-card">
        <h2>Admin Login</h2>

        <?php if($error) echo "<p style='color:red;'>$error</p>"; ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <p>
            No account yet? <a href="register.php">Sign Up</a>
        </p>
    </div>
</div>