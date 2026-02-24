<?php
require 'auth.php';
require 'config.php';
include 'header.php';
include 'sidebar.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $qty = $_POST['quantity'];

    $image = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image);

    $stmt = $pdo->prepare("INSERT INTO products (product_name, product_description, price, quantity, image)
                           VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $desc, $price, $qty, $image]);

    header("Location: manage_product.php");
    exit();
}
?>

<h2>Add Product</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Product Name" required>
    <textarea name="description" placeholder="Description" required></textarea>
    <input type="number" step="0.01" name="price" placeholder="Price" required>
    <input type="number" name="quantity" placeholder="Stock Quantity" required>
    <input type="file" name="image" required>
    <button type="submit">Add Product</button>
</form>

<?php include 'footer.php'; ?>