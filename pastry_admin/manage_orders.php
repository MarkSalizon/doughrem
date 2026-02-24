<?php
require 'auth.php';
require 'config.php';
include 'header.php';
?>

<link rel="stylesheet" href="style.css">

<div class="admin-container">
    <div class="sidebar">
        <h2>Dough Re Mi Admin</h2>
        <a href="index.php">Dashboard</a>
        <a href="users.php">Users</a>
        <a href="products.php">Products</a>
        <a href="orders.php" style="background:#9b6d4c;">Orders</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="content">
        <div class="dashboard">
            <h2>Manage Orders</h2>

            <div class="card">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>User</th>
                            <th>Total Price (₱)</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("
                            SELECT o.id, u.fullname, o.total_price, o.status, o.created_at 
                            FROM orders o
                            JOIN users u ON o.user_id = u.id
                            ORDER BY o.created_at DESC
                        ");
                        while ($row = $stmt->fetch()) {
                            echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['fullname']}</td>
                                <td>".number_format($row['total_price'],2)."</td>
                                <td>{$row['status']}</td>
                                <td>{$row['created_at']}</td>
                                <td>
                                    <a href='view_order.php?id={$row['id']}'><button>View</button></a>
                                </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>