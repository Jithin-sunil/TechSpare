<?php
include("../Assets/connection/connection.php");
session_start();

$selQry = "SELECT * FROM tbl_user u 
           INNER JOIN tbl_place p ON u.place_id=p.place_id 
           INNER JOIN tbl_district d ON p.district_id=d.district_id 
           WHERE user_id='" . $_SESSION["uid"] . "'";

$row = $Con->query($selQry);
$data = $row->fetch_assoc();
?>

<?php include('Header.php'); ?>

<!-- Page Content Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="bg-light rounded p-4 p-sm-5 my-5 mx-3">
                    <h3 class="mb-4 text-center text-primary"><i class="fas fa-user me-2"></i>My Profile</h3>
                    <div class="text-center mb-4">
                        <img src="../Assets/Files/User/Photo/<?php echo htmlspecialchars($data['user_photo']); ?>" 
                             class="rounded-circle img-fluid" width="150" height="150" alt="Profile Photo"
                             onerror="this.src='../Assets/Templates/Main/img/no-image.png';" />
                    </div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold">Name</label>
                            <p class="form-control-plaintext border-0 p-2"><i class="fas fa-user text-primary me-2"></i><?php echo htmlspecialchars($data["user_name"]); ?></p>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Email</label>
                            <p class="form-control-plaintext border-0 p-2"><i class="fas fa-envelope text-primary me-2"></i><?php echo htmlspecialchars($data["user_email"]); ?></p>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Contact</label>
                            <p class="form-control-plaintext border-0 p-2"><i class="fas fa-phone text-primary me-2"></i><?php echo htmlspecialchars($data["user_contact"]); ?></p>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Address</label>
                            <p class="form-control-plaintext border-0 p-2"><i class="fas fa-map-marker-alt text-primary me-2"></i><?php echo htmlspecialchars($data["user_address"]); ?></p>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">District</label>
                            <p class="form-control-plaintext border-0 p-2"><i class="fas fa-globe text-primary me-2"></i><?php echo htmlspecialchars($data["district_name"]); ?></p>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Place</label>
                            <p class="form-control-plaintext border-0 p-2"><i class="fas fa-map text-primary me-2"></i><?php echo htmlspecialchars($data["place_name"]); ?></p>
                        </div>
                        <div class="col-12 text-center">
                            <a href="EditProfile.php" class="btn btn-primary rounded-pill   me-3">
                                <i class="fas fa-edit me-2"></i>Edit Profile
                            </a>
                            <a href="ChangePassword.php" class="btn btn-secondary rounded-pill  ">
                                <i class="fas fa-lock me-2"></i>Change Password
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Content End -->

<?php include('Footer.php'); ?>