<?php 
include('includes/header.php'); 
include('config/db.php');

// Fetch products
$result = mysqli_query($conn, "SELECT * FROM products");
?>

<div class="container mt-4">

    <h2 class="mb-4 text-center">Welcome to My Ecommerce Website</h2>

    <div class="row">

    <?php while($row = mysqli_fetch_assoc($result)){ ?>

        <div class="col-md-3 mb-4">
            <div class="card shadow h-100">

                <img src="uploads/products/<?php echo $row['image']; ?>" 
                     class="card-img-top" 
                     style="height:200px; object-fit:cover;">

                <div class="card-body text-center">
                    <h5><?php echo $row['name']; ?></h5>
                    
                    <p class="text-success fw-bold">
                        ₹<?php echo $row['price']; ?>
                    </p>

                    <a href="pages/product-details.php?id=<?php echo $row['id']; ?>" 
                       class="btn btn-primary btn-sm">
                       View Details
                    </a>
                </div>

            </div>
        </div>

    <?php } ?>

    </div>

</div>

<?php include('includes/footer.php'); ?>