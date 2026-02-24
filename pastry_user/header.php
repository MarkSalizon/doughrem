<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pastry Shop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo">Dough Re Mi</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>

        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="cart.php">Cart</a>
            <a href="my_orders.php">My Orders</a>
            <a href="logout.php" class="btn-logout">Logout</a>
        <?php else: ?>
            <a href="login.php" class="btn-login">Login</a>
            <a href="register.php" class="btn-signup">Sign Up</a>
        <?php endif; ?>
    </nav>
</header>

<main>