<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['sid']) || empty($_SESSION['sid'])) {
    ?>
    <script>
        alert("Please login to continue");
        window.location = "../Guest/Login.php";
    </script>
    <?php
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Tech-Spare</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta content="" name="description">

  <!-- Google Web Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap"
    rel="stylesheet">

  <!-- Icon Font Stylesheet -->
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Libraries Stylesheet -->
  <link href="../Assets/Templates/Main/lib/animate/animate.min.css" rel="stylesheet">
  <link href="../Assets/Templates/Main/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">


  <!-- Customized Bootstrap Stylesheet -->
  <link href="../Assets/Templates/Main/css/bootstrap.min.css" rel="stylesheet">

  <!-- Template Stylesheet -->
  <link href="../Assets/Templates/Main/css/style.css" rel="stylesheet">
</head>

<body>

  <!-- Spinner Start -->
  <div id="spinner"
    class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
      <span class="sr-only">Loading...</span>
    </div>
  </div>
  <!-- Spinner End -->

  <!-- Navbar & Hero Start -->
  <div class="container-fluid nav-bar p-0">
    <div class="row gx-0 bg-primary px-5 align-items-center">
        <div class="col-lg-3 d-none d-lg-block">
            <nav class="navbar navbar-light position-relative" style="width: 250px;">
                <a href="HomePage.php" class="navbar-brand p-0">
                    <h3 class="text-white m-0 d-flex align-items-center">
                        <i class="fas fa-shopping-bag me-2" style="font-size: 1.5rem; color: #fff;"></i>
                        Tech-Spare
                    </h3>
                </a>
            </nav>
        </div>
        <div class="col-12 col-lg-9">
            <nav class="navbar navbar-expand-lg navbar-light bg-primary ">
                <a href="HomePage.php" class="navbar-brand d-block d-lg-none">
                    <h3 class="text-white m-0 d-flex align-items-center">
                        <i class="fas fa-shopping-bag me-2" style="font-size: 1.5rem; color: #fff;"></i>
                        Tech-Spare
                    </h3>
                    <!-- <img src="Assets/Templates/Main/img/logo.png" alt="Logo"> -->
                </a>
                <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars fa-1x text-white"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0">
                        <a href="HomePage.php" class="nav-item nav-link active d-flex align-items-center">
                            <i class="fas fa-home me-2"></i>Home
                        </a>
                       
                       
                        <a href="Product.php" class="nav-item nav-link d-flex align-items-center">
                            <i class="fas fa-boxes me-2"></i>Manage Products
                        </a>
                        <a href="ViewBooking.php" class="nav-item nav-link d-flex align-items-center">
                            <i class="fas fa-list-alt me-2"></i>View Received Orders
                        </a>
                        <a href="MyProfile.php" class="nav-item nav-link d-flex align-items-center">
                            <i class="fas fa-user me-2"></i>
                        </a>
                        <a href="../Guest/Logout.php" class="nav-item nav-link d-flex align-items-center">
                            <i class="fas fa-sign-out-alt me-2"></i>
                        </a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
</div>
  <!-- Navbar & Hero End -->
