<?php
session_start();
include('../config/db.php');

// Admin check
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../pages/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>
<body>

<h2>Add Product</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Product Name" required><br><br>
    
    <input type="number" name="price" placeholder="Price" required><br><br>
    
    <textarea name="description" placeholder="Description"></textarea><br><br>
    
    <input type="file" name="image" required><br><br>
    
    <button type="submit" name="add">Add Product</button>
</form>

<?php
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];

    // Image handling
    $image = $_FILES['image']['name'];
    $temp = $_FILES['image']['tmp_name'];

    // Upload folder
    $upload_path = "../uploads/products/" . $image;

    move_uploaded_file($temp, $upload_path);

    // Insert query
    $query = "INSERT INTO products (name, price, description, image)
              VALUES ('$name', '$price', '$desc', '$image')";

    if(mysqli_query($conn, $query)){
        echo "<p style='color:green;'>Product Added Successfully!</p>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

</body>
</html>