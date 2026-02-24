<?php
require 'config.php';
include 'header.php';

$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll();
?>

<h2>Our Pastries</h2>

<?php foreach($products as $product): ?>
<div class="card">
    <img src="../pastry_admin/uploads/<?php echo $product['image']; ?>" width="150">
    <h3><?php echo $product['product_name']; ?></h3>
    <p>₱<?php echo $product['price']; ?></p>
    <a href="product_details.php?id=<?php echo $product['id']; ?>">
        <button>View Details</button>
    </a>
</div>
<?php endforeach; ?>

<?php include 'footer.php'; ?>