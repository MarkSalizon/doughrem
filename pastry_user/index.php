<?php
require 'config.php';
session_start();
include 'header.php';
?>

<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">

<!-- Hero Section -->
<div class="card" style="text-align:center; padding:40px; background:#fce4ec; border-radius:15px;">
    <h1>Welcome to Dough Re Mi</h1>
    <p>Where every bite sings sweetness.</br>
PREMIUM BAKED GOODS MADE WITH LOVE</p>
    <a href="products.php"><button style="margin-top:15px;">Menu</button></a>
</div>

<!-- Featured Products -->
<h2 style="margin-top:40px; color:#6d4c41;">Featured Products</h2>
<div style="display:flex; flex-wrap:wrap; gap:20px;">
    <?php
    $stmt = $pdo->query("SELECT * FROM products LIMIT 4");
    $featured = $stmt->fetchAll();

    foreach($featured as $product): ?>
    <div class="card" style="width:220px; text-align:center;">
        <img src="../pastry_admin/uploads/<?php echo $product['image']; ?>" width="200" style="border-radius:10px;">
        <h3><?php echo $product['product_name']; ?></h3>
        <p>₱<?php echo $product['price']; ?></p>
        <a href="product_details.php?id=<?php echo $product['id']; ?>">
            <button>View Details</button>
        </a>
    </div>
    <?php endforeach; ?>
</div>

<?php include 'footer.php'; ?>