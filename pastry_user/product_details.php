<?php
require 'config.php';
include 'header.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
?>

<div class="card">
    <img src="../pastry_admin/uploads/<?php echo $product['image']; ?>" width="200">
    <h2><?php echo $product['product_name']; ?></h2>
    <p><?php echo $product['product_description']; ?></p>
    <p>₱<?php echo $product['price']; ?></p>

    <form method="POST" action="cart.php">
        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
        <input type="number" name="quantity" value="1" min="1" required>
        <button type="submit" name="add">Add to Cart</button>
    </form>
</div>

<?php include 'footer.php'; ?>