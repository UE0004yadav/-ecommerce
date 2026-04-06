<?php
session_start();
include('../config/db.php');
include('../includes/header.php');

// ✅ Check id
if(!isset($_GET['id'])){
    echo "<div class='container mt-5'><div class='alert alert-danger'>Invalid Product!</div></div>";
    exit();
}

$id = $_GET['id'];

// ✅ Fetch product
$query = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$product = mysqli_fetch_assoc($query);

// ✅ Check product exists
if(!$product){
    echo "<div class='container mt-5'><div class='alert alert-danger'>Product not found!</div></div>";
    exit();
}

// ✅ Add to cart logic (TOP पर होना चाहिए)
if(isset($_POST['add_to_cart'])){
    $pid = $_POST['product_id'];

    if(!isset($_SESSION['cart'])){
        $_SESSION['cart'] = [];
    }

    if(isset($_SESSION['cart'][$pid])){
        $_SESSION['cart'][$pid] += 1;
    } else {
        $_SESSION['cart'][$pid] = 1;
    }

    echo "<div class='container mt-3'><div class='alert alert-success'>Added to cart!</div></div>";
}
?>

<div class="container mt-5">

<div class="row">

    <!-- Image -->
    <div class="col-md-6">
        <img src="../uploads/products/<?php echo $product['image']; ?>" 
             class="img-fluid rounded shadow">
    </div>

    <!-- Details -->
    <div class="col-md-6">
        <h2><?php echo $product['name']; ?></h2>

        <h4 class="text-success">₹<?php echo $product['price']; ?></h4>

        <p><?php echo $product['description']; ?></p>

        <form method="POST">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

            <button type="submit" name="add_to_cart" class="btn btn-primary">
                Add to Cart
            </button>
        </form>
    </div>

</div>

</div>

<?php include('../includes/footer.php'); ?>