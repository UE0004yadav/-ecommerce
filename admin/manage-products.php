<?php
session_start();
include('../config/db.php');

// Admin check
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../pages/login.php");
    exit();
}

// Fetch products
$result = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
</head>
<body>

<h2>Manage Products</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Price</th>
    <th>Description</th>
    <th>Image</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['price']; ?></td>
    <td><?php echo $row['description']; ?></td>
    <td>
        <img src="../uploads/products/<?php echo $row['image']; ?>" width="80">
    </td>
    <td>
        <a href="delete-product.php?id=<?php echo $row['id']; ?>" 
           onclick="return confirm('Are you sure?')">
           Delete
        </a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>