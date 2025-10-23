<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $email = $_POST['txt_email'];
    $contact = $_POST['txt_contact'];
    $address = $_POST['txt_address'];
    $place = $_POST['sel_place'];
    $password = $_POST['txt_password'];
    $re_password = $_POST['txt_repass'];

    $logo = $_FILES["file_logo"]["name"];
    $path_logo = $_FILES["file_logo"]["tmp_name"];
    move_uploaded_file($path_logo, "../Assets/Files/Shop/Logo/" . $logo);

    $proof = $_FILES["file_proof"]["name"];
    $path_proof = $_FILES["file_proof"]["tmp_name"];
    move_uploaded_file($path_proof, "../Assets/Files/Shop/Proof/" . $proof);

    if ($password == $re_password) {
        $selQry = "SELECT * FROM tbl_shop WHERE shop_email = '" . $email . "'";
        $res = $Con->query($selQry);
        if ($res->num_rows > 0) {
?>
            <script>
                alert("This email address is already registered.");
            </script>
<?php
        } else {
            $insQry = "INSERT INTO tbl_shop(shop_name, shop_email, shop_contact, shop_address, place_id, shop_password, shop_logo, shop_proof) 
                       VALUES ('" . $name . "','" . $email . "','" . $contact . "','" . $address . "','" . $place . "','" . $password . "','" . $logo . "','" . $proof . "')";
            if ($Con->query($insQry)) {
?>
                <script>
                    alert("Registration Successful. Please wait for admin verification.");
                    window.location = "Shop.php";
                </script>
<?php
            }
        }
    } else {
?>
        <script>
            alert("Passwords do not match.");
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
            <div class="col-lg-8 col-md-10 col-sm-12">
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-primary text-white text-center">
                        <h3 class="mb-0"><i class="fas fa-store me-2"></i>Shop Registration</h3>
                        <p class="mb-0">Create your shop account</p>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="txt_name" class="form-label">Name</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-store"></i></span>
                                        <input type="text" class="form-control" name="txt_name" id="txt_name" required placeholder="Enter shop name" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="txt_email" class="form-label">Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        <input type="email" class="form-control" name="txt_email" id="txt_email" required placeholder="Enter email" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="txt_contact" class="form-label">Contact</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                        <input type="text" class="form-control" name="txt_contact" id="txt_contact" required pattern="[0-9]{10}" title="Please enter a valid 10-digit phone number" placeholder="Enter contact number" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="sel_district" class="form-label">District</label>
                                    <select name="sel_district" id="sel_district" class="form-select" onchange="getPlace(this.value)" required>
                                        <option value="">--Select District--</option>
                                        <?php
                                        $selQryDist = "SELECT * FROM tbl_district ORDER BY district_name ASC";
                                        $rowDist = $Con->query($selQryDist);
                                        while ($dataDist = $rowDist->fetch_assoc()) {
                                        ?>
                                            <option value="<?php echo $dataDist['district_id']; ?>"><?php echo htmlspecialchars($dataDist['district_name']); ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="txt_address" class="form-label">Address</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                        <textarea class="form-control" name="txt_address" id="txt_address" rows="3" required placeholder="Enter shop address"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="sel_place" class="form-label">Place</label>
                                    <select name="sel_place" id="sel_place" class="form-select" required>
                                        <option value="">--Select Place--</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="file_logo" class="form-label">Logo</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-image"></i></span>
                                        <input type="file" class="form-control" name="file_logo" id="file_logo" accept="image/*" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="file_proof" class="form-label">Proof</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-file-upload"></i></span>
                                        <input type="file" class="form-control" name="file_proof" id="file_proof" accept="image/*" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="txt_password" class="form-label">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control" name="txt_password" id="txt_password" required placeholder="Enter password" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="txt_repass" class="form-label">Confirm Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control" name="txt_repass" id="txt_repass" required placeholder="Confirm password" />
                                    </div>
                                </div>
                                <div class="col-12 text-center">
                                    <input type="submit" name="btn_submit" id="btn_submit" class="btn btn-primary btn-lg rounded-pill px-5 me-3" value="Submit" />
                                    <input type="reset" name="btn_reset" id="btn_reset" class="btn btn-secondary btn-lg rounded-pill px-5" value="Cancel" />
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Content End -->

<script src="../Assets/JQ/jQuery.js"></script>
<script>
    function getPlace(did) {
        $.ajax({
            url: "../Assets/Ajaxpages/AjaxPlace.php?did=" + did,
            success: function(html) {
                $("#sel_place").html(html);
            }
        });
    }
</script>

<?php include('Footer.php'); ?>