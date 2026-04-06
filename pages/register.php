<?php include('../includes/header.php'); ?>
<?php include('../config/db.php'); ?>

<h2>Register</h2>

<div class="container mt-5" style="max-width:400px;">
    
    <div class="card shadow p-4">
        <h3 class="text-center mb-3">Register</h3>

        <form method="POST">
            <input type="text" name="name" class="form-control mb-3" placeholder="Enter Name" required>

            <input type="email" name="email" class="form-control mb-3" placeholder="Enter Email" required>

            <input type="password" name="password" class="form-control mb-3" placeholder="Enter Password" required>

            <button type="submit" name="register" class="btn btn-primary w-100">
                Register
            </button>
        </form>
    </div>

</div>

<?php

if(empty($email) || empty($password)){
    echo "All fields are required";
}

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // 🔍 Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){
        echo "❌ Email already registered!";
    } else {
        $query = "INSERT INTO users (name, email, password) 
                  VALUES ('$name', '$email', '$password')";

        if(mysqli_query($conn, $query)){
            echo "✅ Registration Successful!";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<?php include('../includes/footer.php'); ?>