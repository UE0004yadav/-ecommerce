<?php include('../includes/header.php'); ?>
<?php include('../config/db.php'); ?>



<div class="container mt-5" style="max-width:400px;">
    
    <div class="card shadow p-4">
        <h3 class="text-center mb-3">Login</h3>

        <form method="POST">
            <input type="email" name="email" class="form-control mb-3" placeholder="Enter Email" required>

            <input type="password" name="password" class="form-control mb-3" placeholder="Enter Password" required>

            <button type="submit" name="login" class="btn btn-success w-100">
                Login
            </button>
        </form>
    </div>

</div>

<?php
session_start();

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){
        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password'])){
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            if($user['role'] == 'admin'){
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../index.php");
            }
        } else {
            echo "Wrong Password!";
        }
    } else {
        echo "User not found!";
    }
}
?>

<?php include('../includes/footer.php'); ?>