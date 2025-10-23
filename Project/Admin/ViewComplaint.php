<?php
include("../Assets/Connection/Connection.php");
include('Header.php');
?>

<!-- Page Content Start -->
<div class="container-fluid py-5">
    <div class="container">
        <!-- Pending Complaints -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-warning text-white">
                        <h4 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Pending Complaints</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle text-center mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 80px;">SI.NO</th>
                                        <th>User Name</th>
                                        <th>Email</th>
                                        <th>Contact</th>
                                        <th>Title</th>
                                        <th>Content</th>
                                        <th>Date</th>
                                        <th style="width: 120px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 0;
                                    $selqry = "SELECT c.*, u.user_name, u.user_email, u.user_contact 
                                               FROM tbl_complaint c 
                                               INNER JOIN tbl_user u ON c.user_id = u.user_id 
                                               WHERE c.complaint_status = 0
                                               ORDER BY c.complaint_date DESC";
                                    $result = $Con->query($selqry);
                                    if ($result->num_rows > 0) {
                                        while ($data = $result->fetch_assoc()) {
                                            $i++;
                                    ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo htmlspecialchars($data['user_name']); ?></td>
                                            <td><?php echo htmlspecialchars($data['user_email']); ?></td>
                                            <td><?php echo htmlspecialchars($data['user_contact']); ?></td>
                                            <td><?php echo htmlspecialchars($data['complaint_title']); ?></td>
                                            <td><?php echo htmlspecialchars(substr($data['complaint_content'], 0, 50)) . (strlen($data['complaint_content']) > 50 ? '...' : ''); ?></td>
                                            <td><?php echo date('d-m-Y', strtotime($data['complaint_date'])); ?></td>
                                            <td>
                                                <a href="Reply.php?cid=<?php echo $data['complaint_id']; ?>" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-reply me-1"></i>Reply
                                                </a>
                                            </td>
                                        </tr>
                                    <?php
                                        }
                                    } else {
                                    ?>
                                        <tr>
                                            <td colspan="8" class="text-muted">No Pending Complaints Found</td>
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

        <!-- Replied Complaints -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="fas fa-check-circle me-2"></i>Replied Complaints</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle text-center mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 80px;">SI.NO</th>
                                        <th>User Name</th>
                                        <th>Email</th>
                                        <th>Contact</th>
                                        <th>Title</th>
                                        <th>Content</th>
                                        <th>Date</th>
                                        <th>Reply</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 0;
                                    $selqry = "SELECT c.*, u.user_name, u.user_email, u.user_contact 
                                               FROM tbl_complaint c 
                                               INNER JOIN tbl_user u ON c.user_id = u.user_id 
                                               WHERE c.complaint_status = 1
                                               ORDER BY c.complaint_date DESC";
                                    $result = $Con->query($selqry);
                                    if ($result->num_rows > 0) {
                                        while ($data = $result->fetch_assoc()) {
                                            $i++;
                                    ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo htmlspecialchars($data['user_name']); ?></td>
                                            <td><?php echo htmlspecialchars($data['user_email']); ?></td>
                                            <td><?php echo htmlspecialchars($data['user_contact']); ?></td>
                                            <td><?php echo htmlspecialchars($data['complaint_title']); ?></td>
                                            <td><?php echo htmlspecialchars(substr($data['complaint_content'], 0, 50)) . (strlen($data['complaint_content']) > 50 ? '...' : ''); ?></td>
                                            <td><?php echo date('d-m-Y', strtotime($data['complaint_date'])); ?></td>
                                            <td><?php echo htmlspecialchars($data['complaint_reply']); ?></td>
                                        </tr>
                                    <?php
                                        }
                                    } else {
                                    ?>
                                        <tr>
                                            <td colspan="8" class="text-muted">No Replied Complaints Found</td>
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
    </div>
</div>
<!-- Page Content End -->

<?php include('Footer.php'); ?>