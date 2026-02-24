<?php
require 'config.php';
session_start();

$error = '';
// Login POST handling here...
?>

<!-- Include Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
<!-- Link external CSS -->
<link rel="stylesheet" href="auth.css">

<div class="auth-container">
    <div class="auth-card">
        <h2>User Login</h2>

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