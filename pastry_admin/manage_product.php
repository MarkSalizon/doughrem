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
        <a href="products.php" style="background:#9b6d4c;">Products</a>
        <a href="orders.php">Orders</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="content">
        <div class="dashboard">
            <h2>Manage Products</h2>

            <div style="margin-bottom:20px;">
                <a href="add_product.php"><button>Add Product</button></a>
            </div>

            <div class="card">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Price (₱)</th>
                            <th>Quantity</th>
                            <th>Image</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
                        while ($row = $stmt->fetch()) {
                            echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['product_name']}</td>
                                <td>{$row['product_description']}</td>
                                <td>".number_format($row['price'],2)."</td>
                                <td>{$row['quantity']}</td>
                                <td><img src='uploads/{$row['image']}' style='width:60px; border-radius:6px;'></td>
                                <td>
                                    <a href='edit_product.php?id={$row['id']}'><button>Edit</button></a>
                                    <a href='delete_product.php?id={$row['id']}' onclick='return confirm(\"Are you sure?\")'><button>Delete</button></a>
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