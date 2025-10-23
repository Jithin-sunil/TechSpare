<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST["btn_submit"])) {
    $name = $_POST["txt_name"];
    $email = $_POST["txt_email"];
    $contact = $_POST["txt_contact"];
    $address = $_POST["txt_address"];

    $upQry = "UPDATE tbl_user SET user_name='" . $name . "', user_email='" . $email . "', user_contact='" . $contact . "', user_address='" . $address . "' 
              WHERE user_id='" . $_SESSION['uid'] . "'";

    if ($Con->query($upQry)) {
?>
        <script>
            alert("Profile Updated Successfully");
            window.location = "MyProfile.php";
        </script>
<?php
    }
}

$selQry = "SELECT * FROM tbl_user WHERE user_id='" . $_SESSION["uid"] . "'";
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
                    <h3 class="mb-4 text-center text-primary"><i class="fas fa-user-edit me-2"></i>Edit Profile</h3>
                    <form id="form1" name="form1" method="post" action="">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="txt_name" class="form-label">Name</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" class="form-control" name="txt_name" id="txt_name" value="<?php echo htmlspecialchars($data['user_name']); ?>" required />
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="txt_email" class="form-label">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control" name="txt_email" id="txt_email" value="<?php echo htmlspecialchars($data['user_email']); ?>" required />
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="txt_contact" class="form-label">Contact</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                    <input type="text" class="form-control" name="txt_contact" id="txt_contact" value="<?php echo htmlspecialchars($data['user_contact']); ?>" required pattern="[0-9]{10}" title="Please enter a valid 10-digit phone number" />
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="txt_address" class="form-label">Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                    <textarea class="form-control" name="txt_address" id="txt_address" rows="4" required><?php echo htmlspecialchars($data['user_address']); ?></textarea>
                                </div>
                            </div>
                            <div class="col-12 text-center">
                                <input type="submit" class="btn btn-primary rounded-pill py-3 px-5 me-3" name="btn_submit" id="btn_submit" value="Update" />
                                <input type="reset" class="btn btn-secondary rounded-pill py-3 px-5" name="btn_reset" id="btn_reset" value="Reset" />
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Content End -->

<?php include('Footer.php'); ?>