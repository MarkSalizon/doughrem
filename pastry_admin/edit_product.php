<?php
require 'auth.php';
require 'config.php';
include 'header.php';
include 'sidebar.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $qty = $_POST['quantity'];

    $stmt = $pdo->prepare("UPDATE products SET product_name=?, product_description=?, price=?, quantity=? WHERE id=?");
    $stmt->execute([$name, $desc, $price, $qty, $id]);

    header("Location: manage_products.php");
    exit();
}
?>

<h2>Edit Product</h2>

<form method="POST">
    <input type="text" name="name" value="<?php echo $product['product_name']; ?>" required>
    <textarea name="description" required><?php echo $product['product_description']; ?></textarea>
    <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>
    <input type="number" name="quantity" value="<?php echo $product['quantity']; ?>" required>
    <button type="submit">Update</button>
</form>

<?php include 'footer.php'; ?>