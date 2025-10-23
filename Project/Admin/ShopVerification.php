<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_GET['aid'])) {
    $shop_id = $_GET['aid'];
    $upQry = "UPDATE tbl_shop SET shop_status=1 WHERE shop_id='" . $shop_id . "'";
    if ($Con->query($upQry)) {
?>
        <script>
            alert("Shop Verified Successfully");
            window.location = "ShopVerification.php";
        </script>
<?php
    }
}

if (isset($_GET['rid'])) {
    $shop_id = $_GET['rid'];
    $upQry = "UPDATE tbl_shop SET shop_status=2 WHERE shop_id='" . $shop_id . "'";
    if ($Con->query($upQry)) {
?>
        <script>
            alert("Shop Rejected Successfully");
            window.location = "ShopVerification.php";
        </script>
<?php
    }
}
?>

<?php include('Header.php'); ?>

<!-- Page Content Start -->
<div class="container-fluid py-5">
    <div class="container">
        <!-- Pending Shops -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-warning text-white">
                        <h4 class="mb-0"><i class="fas fa-clock me-2"></i>Pending Shop Verifications</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle text-center mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 80px;">SI.NO</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Contact</th>
                                        <th>Address</th>
                                        <th>District</th>
                                        <th>Place</th>
                                        <th style="width: 100px;">Logo</th>
                                        <th style="width: 100px;">Proof</th>
                                        <th style="width: 150px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $selQry = "SELECT * FROM tbl_shop s
                                               INNER JOIN tbl_place p ON s.place_id=p.place_id 
                                               INNER JOIN tbl_district d ON p.district_id=d.district_id 
                                               WHERE s.shop_status=0 ORDER BY s.shop_id DESC";
                                    $i = 0;
                                    $row = $Con->query($selQry);
                                    if ($row->num_rows > 0) {
                                        while ($data = $row->fetch_assoc()) {
                                            $i++;
                                    ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo htmlspecialchars($data['shop_name']); ?></td>
                                            <td><?php echo htmlspecialchars($data['shop_email']); ?></td>
                                            <td><?php echo htmlspecialchars($data['shop_contact']); ?></td>
                                            <td><?php echo htmlspecialchars($data['shop_address']); ?></td>
                                            <td><?php echo htmlspecialchars($data['district_name']); ?></td>
                                            <td><?php echo htmlspecialchars($data['place_name']); ?></td>
                                            <td>
                                                <img src="../Assets/Files/Shop/Logo/<?php echo htmlspecialchars($data['shop_logo']); ?>" 
                                                     class="img-thumbnail" width="60" alt="Logo"
                                                      />
                                            </td>
                                            <td>
                                                <img src="../Assets/Files/Shop/Proof/<?php echo htmlspecialchars($data['shop_proof']); ?>" 
                                                     class="img-thumbnail" width="60" alt="Proof"
                                                      />
                                            </td>
                                            <td>
                                                <a href="ShopVerification.php?aid=<?php echo $data['shop_id']; ?>" 
                                                   class="btn btn-success btn-sm me-1"
                                                   onclick="return confirm('Are you sure you want to accept this shop?');">
                                                    <i class="fas fa-check me-1"></i>Accept
                                                </a>
                                                <a href="ShopVerification.php?rid=<?php echo $data['shop_id']; ?>" 
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Are you sure you want to reject this shop?');">
                                                    <i class="fas fa-times me-1"></i>Reject
                                                </a>
                                            </td>
                                        </tr>
                                    <?php
                                        }
                                    } else {
                                    ?>
                                        <tr>
                                            <td colspan="10" class="text-muted">No Pending Shops Found</td>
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

        <!-- Accepted Shops -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="fas fa-check-circle me-2"></i>Accepted Shops</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle text-center mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 80px;">SI.NO</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Contact</th>
                                        <th>Address</th>
                                        <th>District</th>
                                        <th>Place</th>
                                        <th style="width: 100px;">Logo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $selQryAccepted = "SELECT * FROM tbl_shop s
                                                       INNER JOIN tbl_place p ON s.place_id=p.place_id 
                                                       INNER JOIN tbl_district d ON p.district_id=d.district_id 
                                                       WHERE s.shop_status=1 ORDER BY s.shop_id DESC";
                                    $j = 0;
                                    $rowAccepted = $Con->query($selQryAccepted);
                                    if ($rowAccepted->num_rows > 0) {
                                        while ($dataAccepted = $rowAccepted->fetch_assoc()) {
                                            $j++;
                                    ?>
                                        <tr>
                                            <td><?php echo $j; ?></td>
                                            <td><?php echo htmlspecialchars($dataAccepted['shop_name']); ?></td>
                                            <td><?php echo htmlspecialchars($dataAccepted['shop_email']); ?></td>
                                            <td><?php echo htmlspecialchars($dataAccepted['shop_contact']); ?></td>
                                            <td><?php echo htmlspecialchars($dataAccepted['shop_address']); ?></td>
                                            <td><?php echo htmlspecialchars($dataAccepted['district_name']); ?></td>
                                            <td><?php echo htmlspecialchars($dataAccepted['place_name']); ?></td>
                                            <td>
                                                <img src="../Assets/Files/Shop/Logo/<?php echo htmlspecialchars($dataAccepted['shop_logo']); ?>" 
                                                     class="img-thumbnail" width="60" alt="Logo"
                                                      />
                                            </td>
                                        </tr>
                                    <?php
                                        }
                                    } else {
                                    ?>
                                        <tr>
                                            <td colspan="8" class="text-muted">No Accepted Shops Found</td>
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

        <!-- Rejected Shops -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-danger text-white">
                        <h4 class="mb-0"><i class="fas fa-times-circle me-2"></i>Rejected Shops</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle text-center mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 80px;">SI.NO</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Contact</th>
                                        <th>Address</th>
                                        <th>District</th>
                                        <th>Place</th>
                                        <th style="width: 100px;">Logo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $selQryRejected = "SELECT * FROM tbl_shop s
                                                       INNER JOIN tbl_place p ON s.place_id=p.place_id 
                                                       INNER JOIN tbl_district d ON p.district_id=d.district_id 
                                                       WHERE s.shop_status=2 ORDER BY s.shop_id DESC";
                                    $k = 0;
                                    $rowRejected = $Con->query($selQryRejected);
                                    if ($rowRejected->num_rows > 0) {
                                        while ($dataRejected = $rowRejected->fetch_assoc()) {
                                            $k++;
                                    ?>
                                        <tr>
                                            <td><?php echo $k; ?></td>
                                            <td><?php echo htmlspecialchars($dataRejected['shop_name']); ?></td>
                                            <td><?php echo htmlspecialchars($dataRejected['shop_email']); ?></td>
                                            <td><?php echo htmlspecialchars($dataRejected['shop_contact']); ?></td>
                                            <td><?php echo htmlspecialchars($dataRejected['shop_address']); ?></td>
                                            <td><?php echo htmlspecialchars($dataRejected['district_name']); ?></td>
                                            <td><?php echo htmlspecialchars($dataRejected['place_name']); ?></td>
                                            <td>
                                                <img src="../Assets/Files/Shop/Logo/<?php echo htmlspecialchars($dataRejected['shop_logo']); ?>" 
                                                     class="img-thumbnail" width="60" alt="Logo"
                                                      />
                                            </td>
                                        </tr>
                                    <?php
                                        }
                                    } else {
                                    ?>
                                        <tr>
                                            <td colspan="8" class="text-muted">No Rejected Shops Found</td>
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