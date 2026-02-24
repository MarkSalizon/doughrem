<?php
require 'config.php';
require 'auth.php';
include 'header.php';

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>

<h2>My Orders</h2>

<?php foreach($orders as $order): ?>
<div class="card">
    <p>Order ID: <?php echo $order['id']; ?></p>
    <p>Total: ₱<?php echo $order['total_price']; ?></p>
    <p>Status: <?php echo $order['status']; ?></p>
    <p>Date: <?php echo $order['created_at']; ?></p>
</div>
<?php endforeach; ?>

<?php include 'footer.php'; ?>