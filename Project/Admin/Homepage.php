<?php
include('Header.php');
include('../Assets/Connection/Connection.php');

// Fetch counts
$userCount        = $Con->query("SELECT COUNT(*) as c FROM tbl_user")->fetch_assoc()['c'];
$shopCount        = $Con->query("SELECT COUNT(*) as c FROM tbl_shop")->fetch_assoc()['c'];
$bookingCount     = $Con->query("SELECT COUNT(*) as c FROM tbl_booking")->fetch_assoc()['c'];
$totalIncome      = $Con->query("SELECT IFNULL(SUM(booking_amount*0.05),0) as amt 
                                 FROM tbl_booking 
                                 WHERE booking_status=6")->fetch_assoc()['amt'];
?>

<div class="row">
  <!-- Users -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-primary text-white rounded-circle p-3 me-3">
          <i class="fas fa-users fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Users</h6>
          <h4 class="fw-bold mb-0"><?php echo $userCount; ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Shops -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-success text-white rounded-circle p-3 me-3">
          <i class="fas fa-store fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Shops</h6>
          <h4 class="fw-bold mb-0"><?php echo $shopCount; ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Bookings -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-warning text-white rounded-circle p-3 me-3">
          <i class="fas fa-calendar-check fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Bookings</h6>
          <h4 class="fw-bold mb-0"><?php echo $bookingCount; ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Income -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-danger text-white rounded-circle p-3 me-3">
          <i class="fas fa-rupee-sign fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Income (5%)</h6>
          <h4 class="fw-bold mb-0">₹<?php echo $totalIncome; ?></h4>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Recent Products -->
<div class="col-lg-12">
  <div class="card w-100">
    <div class="card-body">
      <h5 class="card-title fw-semibold mb-4">Recent Products</h5>
      <div class="row">
        <?php
        $products = $Con->query("SELECT p.*, c.category_name, s.shop_name 
                                 FROM tbl_product p 
                                 INNER JOIN tbl_category c ON p.category_id=c.category_id
                                 INNER JOIN tbl_shop s ON p.shop_id=s.shop_id
                                 ORDER BY p.product_id DESC LIMIT 4");
        while($row = $products->fetch_assoc()) {
        ?>
        <div class="col-sm-6 col-xl-3">
          <div class="card overflow-hidden rounded-2">
            <div class="card-body pt-3 p-4">
              <h6 class="fw-semibold fs-4"><?php echo htmlspecialchars($row['product_name']); ?></h6>
              <p class="mb-1">Category: <?php echo htmlspecialchars($row['category_name']); ?></p>
              <p class="mb-1">Desc: <?php echo htmlspecialchars(substr($row['product_description'], 0, 50)) . (strlen($row['product_description']) > 50 ? '...' : ''); ?></p>
              <div class="d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold fs-4 mb-0">₹<?php echo $row['product_price']; ?></h6>
              </div>
            </div>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <!-- Recent Bookings -->
  <div class="col-lg-6">
    <div class="card w-100">
      <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Recent Bookings</h5>
        <div class="table-responsive">
          <table class="table text-nowrap mb-0 align-middle">
            <thead class="text-dark fs-4">
              <tr>
                <th>ID</th>
                <th>User</th>
                <th>Product</th>
                <th>Amount</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $qry = $Con->query("SELECT b.*, u.user_name, p.product_name 
                                  FROM tbl_booking b
                                  INNER JOIN tbl_user u ON b.user_id=u.user_id 
                                  INNER JOIN tbl_cart c ON c.booking_id=b.booking_id
                                  INNER JOIN tbl_product p ON p.product_id=c.product_id 
                                  ORDER BY b.booking_id DESC LIMIT 5");
              while($r = $qry->fetch_assoc()) {
                $status = ($r['booking_status']==6) ? 'Completed' : 'Pending';
              ?>
              <tr>
                <td><?php echo $r['booking_id']; ?></td>
                <td><?php echo htmlspecialchars($r['user_name']); ?></td>
                <td><?php echo htmlspecialchars($r['product_name']); ?></td>
                <td>₹<?php echo $r['booking_amount']; ?></td>
                <td>
                  <span class="badge bg-<?php echo ($status=='Completed')?'success':'warning'; ?>">
                    <?php echo $status; ?>
                  </span>
                </td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Latest Complaints -->
  <div class="col-lg-6">
    <div class="card w-100">
      <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Latest Complaints</h5>
        <div class="table-responsive">
          <table class="table text-nowrap mb-0 align-middle">
            <thead class="text-dark fs-4">
              <tr>
                <th>ID</th>
                <th>User</th>
                <th>Title</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $complaints = $Con->query("SELECT c.*, u.user_name 
                                         FROM tbl_complaint c 
                                         INNER JOIN tbl_user u ON c.user_id=u.user_id 
                                         ORDER BY c.complaint_id DESC LIMIT 5");
              while($c = $complaints->fetch_assoc()) {
                $cstatus = ($c['complaint_status']==0) ? "Pending" : "Replied";
              ?>
              <tr>
                <td><?php echo $c['complaint_id']; ?></td>
                <td><?php echo htmlspecialchars($c['user_name']); ?></td>
                <td><?php echo htmlspecialchars($c['complaint_title']); ?></td>
                <td><?php echo $cstatus; ?></td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
include('Footer.php');
?>