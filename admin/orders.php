<?php
session_start();
include('../config/db.php');

if($_SESSION['role'] != 'admin'){
    header("Location: ../pages/login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM orders");

echo "<h2>All Orders</h2>";

while($row = mysqli_fetch_assoc($result)){
    echo "Order ID: " . $row['id'] . 
         " | User ID: " . $row['user_id'] . 
         " | Total: ₹" . $row['total'] . "<br>";
}
?>