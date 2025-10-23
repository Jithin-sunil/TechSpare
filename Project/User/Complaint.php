<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_GET['del_id'])) {
    $complaintId = $_GET['del_id'];
    $delQry = "DELETE FROM tbl_complaint WHERE complaint_id = '" . $complaintId . "' AND user_id = '" . $_SESSION['uid'] . "'";
    if ($Con->query($delQry)) {
        header("Location: Complaint.php");
        exit();
    }
}

if (isset($_POST['btn_submit'])) {
    $title = $_POST['txt_title'];
    $content = $_POST['txt_content'];
    $userId = $_SESSION['uid'];

    $insQry = "INSERT INTO tbl_complaint(complaint_title, complaint_content, user_id, complaint_date) 
               VALUES ('" . $title . "', '" . $content . "', '" . $userId . "', curdate())";
               
    if ($Con->query($insQry)) {
        echo "<script>alert('Complaint Submitted Successfully'); window.location='Complaint.php';</script>";
    } else {
        echo "<script>alert('Failed to Submit Complaint');</script>";
    }
}
?>

<?php include('Header.php'); ?>

<!-- Page Content Start -->
<div class="container-fluid py-5">
    <div class="container">
        <!-- File a New Complaint Section -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 col-md-10">
                <div class="bg-light rounded p-4 p-sm-5 my-3 mx-3">
                    <h3 class="mb-4 text-center text-primary"><i class="fas fa-exclamation-triangle me-2"></i>File a New Complaint</h3>
                    <form id="form1" name="form1" method="post" action="">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="txt_title" class="form-label">Title</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-heading"></i></span>
                                    <input type="text" class="form-control" name="txt_title" id="txt_title" required placeholder="Enter complaint title" />
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="txt_content" class="form-label">Content</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-align-left"></i></span>
                                    <textarea class="form-control" name="txt_content" id="txt_content" required rows="5" placeholder="Enter complaint details..."></textarea>
                                </div>
                            </div>
                            <div class="col-12 text-center">
                                <input type="submit" class="btn btn-primary rounded-pill py-3 px-5" name="btn_submit" id="btn_submit" value="Submit Complaint" />
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- My Complaints Section -->
        <div class="row justify-content-center">
            <div class="col-12">
                <h3 class="mb-4 text-center text-primary"><i class="fas fa-list me-2"></i>My Complaints</h3>
                <div class="table-responsive">
                    <table class="table table-striped table-hover bg-light rounded">
                        <thead class="table-dark">
                            <tr>
                                <th>SI.NO</th>
                                <th>Date</th>
                                <th>Title</th>
                                <th>Content</th>
                                <th>Reply</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 0;
                            $selQry = "SELECT * FROM tbl_complaint WHERE user_id = '" . $_SESSION['uid'] . "' ORDER BY complaint_date DESC";
                            $result = $Con->query($selQry);
                            while ($data = $result->fetch_assoc()) {
                                $i++;
                            ?>
                            <tr>
                                <td><?php echo $i ?></td>
                                <td><?php echo date('d-m-Y', strtotime($data['complaint_date'])); ?></td>
                                <td><?php echo htmlspecialchars($data['complaint_title']); ?></td>
                                <td><?php echo htmlspecialchars(substr($data['complaint_content'], 0, 100)) . (strlen($data['complaint_content']) > 100 ? '...' : ''); ?></td>
                                <td>
                                    <?php
                                    if ($data['complaint_status'] == 0) {
                                        echo '<span class="badge bg-warning text-dark">Not Replied Yet</span>';
                                    } else {
                                        echo '<span class="badge bg-success">' . htmlspecialchars($data['complaint_reply']) . '</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <a href="Complaint.php?del_id=<?php echo $data['complaint_id'] ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Are you sure you want to delete this complaint?');">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                            <?php
                            }
                            if ($i == 0) {
                            ?>
                            <tr>
                                <td colspan="6" class="text-center">No complaints found.</td>
                            </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Content End -->

<?php include('Footer.php'); ?>