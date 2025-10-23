<?php
session_start();
include("../Assets/Connection/Connection.php");

if (isset($_POST["btn_submit"])) {
    $currentPassword = $_POST["txt_password"];
    $newPassword = $_POST["txt_newpassword"];
    $rePassword = $_POST["txt_repassword"];

    $selQry = "SELECT * FROM tbl_shop WHERE shop_id='" . $_SESSION['sid'] . "'";
    $res = $Con->query($selQry);
    $data = $res->fetch_assoc();

    if ($data['shop_password'] == $currentPassword) {
        if ($newPassword == $rePassword) {
            $upQry = "UPDATE tbl_shop SET shop_password='" . $newPassword . "' WHERE shop_id='" . $_SESSION['sid'] . "'";
            if ($Con->query($upQry)) {
?>
                <script>
                    alert("Password Updated Successfully");
                    window.location = "MyProfile.php";
                </script>
            <?php
            }
        } else {
            ?>
            <script>
                alert("The new passwords do not match.");
            </script>
        <?php
        }
    } else {
        ?>
        <script>
            alert("The current password you entered is incorrect.");
        </script>
<?php
    }
}
?>

<?php include('Header.php'); ?>

<!-- Page Content Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="bg-light rounded p-4 p-sm-5 my-5 mx-3">
                    <h3 class="mb-4 text-center">Change Password</h3>
                    <form id="form1" name="form1" method="post" action="">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="txt_password" class="form-label">Current Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control" name="txt_password" id="txt_password" required />
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="txt_newpassword" class="form-label">New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock-open"></i></span>
                                    <input type="password" class="form-control" name="txt_newpassword" id="txt_newpassword" required />
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="txt_repassword" class="form-label">Confirm New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-key"></i></span>
                                    <input type="password" class="form-control" name="txt_repassword" id="txt_repassword" required />
                                </div>
                            </div>
                            <div class="col-12 text-center">
                                <input type="submit" class="btn btn-primary rounded-pill py-3 px-5" name="btn_submit" id="btn_submit" value="Update Password" />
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