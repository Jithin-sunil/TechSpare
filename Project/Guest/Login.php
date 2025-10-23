<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST['btn_submit'])) {
    $email = $_POST['txt_email'];
    $password = $_POST['txt_password'];

    $selectAdmin = "SELECT * FROM tbl_admin WHERE admin_email='" . $email . "' AND admin_password='" . $password . "'";
    $resAdmin = $Con->query($selectAdmin);

    $selectShop = "SELECT * FROM tbl_shop WHERE shop_email='" . $email . "' AND shop_password='" . $password . "'";
    $resShop = $Con->query($selectShop);

    $selectUser = "SELECT * FROM tbl_user WHERE user_email='" . $email . "' AND user_password='" . $password . "'";
    $resUser = $Con->query($selectUser);

    if ($dataAdmin = $resAdmin->fetch_assoc()) {
        $_SESSION['aid'] = $dataAdmin['admin_id'];
        header("location:../Admin/Homepage.php");
    } else if ($dataShop = $resShop->fetch_assoc()) {
        if ($dataShop['shop_status'] == 1) {
            $_SESSION['sid'] = $dataShop['shop_id'];
            header("location:../Shop/HomePage.php");
        } else if ($dataShop['shop_status'] == 2) {
?>
            <script>
                alert('Your account has been rejected.');
            </script>
<?php
        } else {
?>
            <script>
                alert('Your account is pending verification.');
            </script>
<?php
        }
    } else if ($dataUser = $resUser->fetch_assoc()) {
        $_SESSION['uid'] = $dataUser['user_id'];
        header("location:../User/HomePage.php");
    } else {
?>
        <script>
            alert("Invalid Credentials");
            window.location = "Login.php";
        </script>
<?php
    }
}
?>

<?php include('Header.php'); ?>

<!-- Page Content Start -->
<div class="container-fluid py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-sm-10">
                <!-- Lottie Animation Background -->
               
                
                <div class="card shadow-lg border-0">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <h2 class="text-primary">Welcome Back</h2>
                            <p class="text-muted">Sign in to your account</p>
                        </div>
                        
                        <form id="form1" name="form1" method="post" action="">
                            <div class="mb-3">
                                <label for="txt_email" class="form-label">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control" name="txt_email" id="txt_email" required placeholder="Enter your email" />
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="txt_password" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control" name="txt_password" id="txt_password" required placeholder="Enter your password" />
                                </div>
                            </div>
                            <div class="d-grid">
                                <input type="submit" name="btn_submit" id="btn_submit" class="btn btn-primary btn-lg rounded-pill" value="Login" />
                            </div>
                        </form>
                        
                        <!-- <div class="text-center mt-4">
                            <p class="text-muted">Don't have an account? 
                                <a href="Registration.php" class="text-primary">Sign Up</a>
                            </p>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Content End -->

<!-- Lottie Player Script -->
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
<br><br><br><br><br>
<?php include('Footer.php'); ?>