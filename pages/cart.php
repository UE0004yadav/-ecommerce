<?php
session_start();
include('../config/db.php');
include('../includes/header.php');

// ✅ REMOVE
if(isset($_GET['remove'])){
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
}

// ✅ UPDATE
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $qty = $_POST['qty'];

    $_SESSION['cart'][$id] = $qty;
}

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
?>

<div class="container mt-5">

<h2 class="mb-4">Your Cart</h2>

<?php if(empty($cart)){ ?>
    <div class="alert alert-warning">Cart is empty</div>
<?php } else { ?>

<table class="table table-bordered text-center">
<tr class="table-dark">
    <th>Product</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Total</th>
    <th>Action</th>
</tr>

<?php 
$total = 0;

foreach($cart as $id => $qty){
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
    $product = mysqli_fetch_assoc($result);

    $subtotal = $product['price'] * $qty;
    $total += $subtotal;
?>

<tr>
    <td><?php echo $product['name']; ?></td>
    <td class="text-success">₹<?php echo $product['price']; ?></td>

    <!-- UPDATE -->
    <td>
        <form method="POST" class="d-flex justify-content-center">
            <input type="number" name="qty" value="<?php echo $qty; ?>" min="1" class="form-control w-50 me-2">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <button type="submit" name="update" class="btn btn-primary btn-sm">Update</button>
        </form>
    </td>

    <td>₹<?php echo $subtotal; ?></td>

    <!-- REMOVE -->
    <td>
        <a href="cart.php?remove=<?php echo $id; ?>" 
           class="btn btn-danger btn-sm"
           onclick="return confirm('Remove item?')">
           Remove
        </a>
    </td>
</tr>

<?php } ?>

<tr>
    <td colspan="3"><b>Total</b></td>
    <td><b class="text-success">₹<?php echo $total; ?></b></td>
    <td></td>
</tr>

</table>

<a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>

<?php } ?>

</div>

<?php include('../includes/footer.php'); ?>