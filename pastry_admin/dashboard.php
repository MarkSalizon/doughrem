<?php
require 'auth.php';
require 'config.php';
include 'header.php';
include 'sidebar.php';

$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalSales = $pdo->query("SELECT SUM(total_price) FROM orders WHERE status='Completed'")->fetchColumn();
$totalSales = $totalSales ?? 0;
?>

<!-- Link External CSS -->
<link rel="stylesheet" href="style.css">

<div class="dashboard">
    <h2>Welcome, <?php echo $_SESSION['fullname'] ?? 'Admin'; ?> 👋</h2>

    <div class="dashboard-cards">
        <div class="dashboard-card">
            <h3>Total Users</h3>
            <p><?php echo $totalUsers; ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Total Products</h3>
            <p><?php echo $totalProducts; ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Total Orders</h3>
            <p><?php echo $totalOrders; ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Total Sales (Completed)</h3>
            <p>₱<?php echo number_format($totalSales, 2); ?></p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>