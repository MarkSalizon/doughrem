<?php
require 'auth.php';
require 'config.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
$stmt->execute([$id]);

header("Location: manage_products.php");
exit();