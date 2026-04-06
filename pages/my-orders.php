<?php
session_start();
include('../config/db.php');

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "SELECT * FROM orders WHERE user_id=$user_id");

echo "<h2>My Orders</h2>";

while($row = mysqli_fetch_assoc($result)){
    echo "Order ID: " . $row['id'] . " | Total: ₹" . $row['total'] . "<br>";

    
}
?>