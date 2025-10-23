<?php
include("../Assets/Connection/Connection.php");
session_start();

$complaintId = $_GET['cid'];

if (isset($_POST['btn_submit'])) {
    $reply = $_POST['txt_reply'];

    $upQry = "UPDATE tbl_complaint 
              SET complaint_reply = '" . $reply . "', complaint_status = 1 
              WHERE complaint_id = '" . $complaintId . "'";

    if ($Con->query($upQry)) {
        echo "<script>
                alert('Reply Sent Successfully');
                window.location = 'ViewComplaint.php';
              </script>";
    } else {
        echo "<script>alert('Failed to send reply.');</script>";
    }
}

$selComp = "SELECT c.*, u.user_name 
            FROM tbl_complaint c 
            INNER JOIN tbl_user u ON c.user_id = u.user_id 
            WHERE c.complaint_id = '" . $complaintId . "'";
$resComp = $Con->query($selComp);
$dataComp = $resComp->fetch_assoc();
?>

<?php include('Header.php'); ?>

<!-- Page Content Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                

                <!-- Reply Form -->
                <div class="card bg-light shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="fas fa-reply me-2"></i>Reply to Complaint</h4>
                    </div>
                    <div class="card-body">
                        <form id="form1" name="form1" method="post" action="">
                            <div class="mb-3">
                                <label for="txt_reply" class="form-label">Your Reply</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-comment"></i></span>
                                    <textarea name="txt_reply" id="txt_reply" class="form-control" required rows="5" placeholder="Enter your reply..."></textarea>
                                </div>
                            </div>
                            <div class="text-center">
                                <input type="submit" name="btn_submit" id="btn_submit" class="btn btn-primary rounded-pill py-3 px-5" value="Submit Reply" />
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Content End -->

<?php include('Footer.php'); ?>