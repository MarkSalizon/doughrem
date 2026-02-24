<div class="auth-container">
    <div class="auth-card">
        <h2>User Sign Up</h2>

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