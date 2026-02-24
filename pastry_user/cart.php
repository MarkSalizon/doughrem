<?php
require 'config.php';
session_start();

if(isset($_POST['add'])) {
    $id = $_POST['id'];
    $qty = $_POST['quantity'];

    $_SESSION['cart'][$id] = $qty;
}

include 'header.php';

$total = 0;

if(!empty($_SESSION['cart'])):
foreach($_SESSION['cart'] as $id => $qty):
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    $subtotal = $product['price'] * $qty;
    $total += $subtotal;
?>
<div class="card">
    <h3><?php echo $product['product_name']; ?></h3>
    <p>Qty: <?php echo $qty; ?></p>
    <p>Subtotal: ₱<?php echo $subtotal; ?></p>
</div>
<?php endforeach; ?>

<h3>Total: ₱<?php echo $total; ?></h3>
<a href="checkout.php"><button>Proceed to Checkout</button></a>

<?php else: ?>
<p>Your cart is empty.</p>
<?php endif; ?>

<?php include 'footer.php'; ?>