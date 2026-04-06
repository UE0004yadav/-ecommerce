<?php
include('../config/db.php');

// ✅ Check if id exists
if(!isset($_GET['id'])){
    echo "Invalid Request!";
    exit();
}

// ✅ Get id safely
$id = intval($_GET['id']);

// ✅ Delete query
mysqli_query($conn, "DELETE FROM products WHERE id=$id");

// ✅ Redirect
header("Location: manage-products.php");
exit();
?>
<?php
print_r($_GET);
exit();
?>