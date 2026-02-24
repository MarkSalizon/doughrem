<?php
require 'config.php';
require 'auth.php';

if(empty($_SESSION['cart'])) {
    header("Location: products.php");
    exit();
}

$total = 0;

foreach($_SESSION['cart'] as $id => $qty) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();

    $subtotal = $product['price'] * $qty;
    $total += $subtotal;
}

$stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price) VALUES (?, ?)");
$stmt->execute([$_SESSION['user_id'], $total]);
$order_id = $pdo->lastInsertId();

foreach($_SESSION['cart'] as $id => $qty) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();

    $subtotal = $product['price'] * $qty;

    $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, subtotal)
                   VALUES (?, ?, ?, ?)")
        ->execute([$order_id, $id, $qty, $subtotal]);

    $pdo->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?")
        ->execute([$qty, $id]);
}

unset($_SESSION['cart']);

header("Location: my_orders.php");
exit();