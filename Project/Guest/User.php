<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST["btn_submit"])) {
    $name = $_POST['txt_name'];
    $email = $_POST['txt_email'];
    $contact = $_POST['txt_contact'];
    $address = $_POST['txt_add'];
    $place = $_POST['sel_place'];
    $password = $_POST['txt_pass'];
    $re_password = $_POST['txt_repass'];

    $photo = $_FILES["file_photo"]["name"];
    $path = $_FILES["file_photo"]["tmp_name"];
    move_uploaded_file($path, "../Assets/Files/User/Photo/" . $photo);

    if ($password == $re_password) {
        $selQry = "SELECT * FROM tbl_user WHERE user_email = '" . $email . "'";
        $res = $Con->query($selQry);
        if ($res->num_rows > 0) {
?>
            <script>
                alert("This email address is already registered.");
            </script>
<?php
        } else {
            $insQry = "INSERT INTO tbl_user(user_name, user_email, user_contact, user_address, place_id, user_password, user_photo) 
                       VALUES ('" . $name . "','" . $email . "','" . $contact . "','" . $address . "','" . $place . "','" . $password . "','" . $photo . "')";
            if ($Con->query($insQry)) {
?>
                <script>
                    alert("Registration Successful");
                    window.location = "Login.php";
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
                    <div class="card-header bg-success text-white text-center">
                        <h3 class="mb-0"><i class="fas fa-user-plus me-2"></i>User Registration</h3>
                        <p class="mb-0">Create your account</p>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <form action="" method="post" enctype="multipart/form-data" name="form1">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="txt_name" class="form-label">Name</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" class="form-control" name="txt_name" id="txt_name" required placeholder="Enter your name" 
                                               pattern="^[A-Z][a-zA-Z\s]*$" title="First letter capital, only alphabets and spaces" />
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
                                        <input type="text" class="form-control" name="txt_contact" id="txt_contact" required pattern="[0-9]{10}" title="10-digit phone number" placeholder="Enter contact number" />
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
                                    <label for="txt_add" class="form-label">Address</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                        <textarea class="form-control" name="txt_add" id="txt_add" rows="3" required placeholder="Enter your address"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="sel_place" class="form-label">Place</label>
                                    <select name="sel_place" id="sel_place" class="form-select" required>
                                        <option value="">--Select Place--</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="file_photo" class="form-label">Photo</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-image"></i></span>
                                        <input type="file" class="form-control" name="file_photo" id="file_photo" accept="image/*" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="txt_pass" class="form-label">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control" name="txt_pass" id="txt_pass" required placeholder="Enter password" />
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
                                    <input type="submit" name="btn_submit" id="btn_submit" class="btn btn-success btn-lg rounded-pill px-5 me-3" value="Submit" />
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

<!-- Lottie Player Script -->
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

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