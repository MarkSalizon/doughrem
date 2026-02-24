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
        <a href="users.php" style="background:#9b6d4c;">Users</a>
        <a href="products.php">Products</a>
        <a href="orders.php">Orders</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="content">
        <div class="dashboard">
            <h2>Manage Users</h2>

            <div class="card">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Registered At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
                        while ($row = $stmt->fetch()) {
                            echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['fullname']}</td>
                                <td>{$row['email']}</td>
                                <td>{$row['role']}</td>
                                <td>{$row['created_at']}</td>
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