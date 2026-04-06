<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['user_id'])){
    die("Please login first");
}

$user_id = $_SESSION['user_id'];
$cart = $_SESSION['cart'];

$total = 0;

// Calculate total
foreach($cart as $id => $qty){
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
    $product = mysqli_fetch_assoc($result);

    $total += $product['price'] * $qty;
}

// Insert order
mysqli_query($conn, "INSERT INTO orders (user_id, total) VALUES ('$user_id', '$total')");
$order_id = mysqli_insert_id($conn);

// Insert order items
foreach($cart as $id => $qty){
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
    $product = mysqli_fetch_assoc($result);

    $price = $product['price'];

    mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity, price)
                        VALUES ('$order_id', '$id', '$qty', '$price')");
}

// Clear cart
unset($_SESSION['cart']);

echo "<h2>Order Placed Successfully!</h2>";
?>