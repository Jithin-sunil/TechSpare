<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_GET['booking_id']) && isset($_GET['status'])) {
    $bid = $_GET['booking_id'];
    $newStatus = $_GET['status'];

    $updateQry = "UPDATE tbl_booking SET booking_status = '" . $newStatus . "' WHERE booking_id = '" . $bid . "'";
    
    if ($Con->query($updateQry)) {
        header("Location: ViewBooking.php");
    }
}
?>

<?php include('Header.php'); ?>

<!-- Page Content Start -->
<div class="container-fluid py-5">
    <div class="container">
        <h3 class="mb-4 text-center text-primary"><i class="fas fa-shopping-bag me-2"></i>Received Orders</h3>
        <?php
        $selBookings = "SELECT * FROM tbl_booking b 
                        INNER JOIN tbl_user u ON u.user_id = b.user_id
                        WHERE b.booking_status>0 AND  b.booking_id IN (
                            SELECT DISTINCT c.booking_id FROM tbl_cart c 
                            INNER JOIN tbl_product p ON p.product_id = c.product_id 
                            WHERE p.shop_id = '" . $_SESSION['sid'] . "'
                        )
                        ORDER BY b.booking_id DESC";
        
        $bookingResult = $Con->query($selBookings);

        if ($bookingResult->num_rows > 0) {
            while ($bookingData = $bookingResult->fetch_assoc()) {
        ?>
                <div class="card mb-4 bg-light">
                    <div class="card-header bg-primary text-white">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h5 class="mb-0"><i class="fas fa-receipt me-2"></i>Booking ID: #<?php echo $bookingData['booking_id']; ?></h5>
                                <small class="text-light">
                                    <i class="fas fa-calendar me-1"></i>Date: <?php echo date('d-m-Y', strtotime($bookingData['booking_date'])); ?>
                                </small>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <span class="badge bg-info"><?php echo $bookingData['booking_amount']; ?> ₹</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Customer Info -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6><i class="fas fa-user me-2"></i>Customer: <?php echo htmlspecialchars($bookingData['user_name']); ?></h6>
                                <p class="mb-0"><i class="fas fa-envelope me-2"></i><?php echo htmlspecialchars($bookingData['user_email']); ?></p>
                            </div>
                        </div>

                        <!-- Products Table -->
                        <div class="table-responsive mb-3">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Sl No</th>
                                        <th>Product Name</th>
                                        <th>Photo</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Item Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $selCartItems = "SELECT * FROM tbl_cart c 
                                                    INNER JOIN tbl_product p ON p.product_id = c.product_id 
                                                    WHERE c.booking_id = '" . $bookingData['booking_id'] . "' AND p.shop_id = '" . $_SESSION['sid'] . "'";
                                    
                                    $cartResult = $Con->query($selCartItems);
                                    $i = 0;
                                    $shopTotal = 0;
                                    while ($cartData = $cartResult->fetch_assoc()) {
                                        $i++;
                                        $itemTotal = $cartData['product_price'] * $cartData['cart_qty'];
                                        $shopTotal += $itemTotal;
                                    ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo htmlspecialchars($cartData['product_name']); ?></td>
                                            <td>
                                                <img src="../Assets/Files/Product/photo/<?php echo htmlspecialchars($cartData['product_photo']); ?>" 
                                                     class="img-thumbnail" width="60" height="60" alt="Product Image"
                                                     onerror="this.src='../Assets/Templates/Main/img/no-image.png';" />
                                            </td>
                                            <td><strong><?php echo number_format($cartData['product_price'], 2); ?> ₹</strong></td>
                                            <td><?php echo $cartData['cart_qty']; ?></td>
                                            <td><strong><?php echo number_format($itemTotal, 2); ?> ₹</strong></td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                                <tfoot>
                                    <tr class="table-primary">
                                        <th colspan="5" class="text-end"><strong>Your Subtotal:</strong></th>
                                        <th><strong><?php echo number_format($shopTotal, 2); ?> ₹</strong></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <!-- Order Status -->
                        <div class="alert alert-info">
                            <strong>Order Status:</strong> 
                            <?php
                            $status = $bookingData['booking_status'];
                            $statusText = '';
                            $statusClass = '';
                            $updateLink = '';
                            if ($status == 1) {
                                $statusText = "Payment Pending";
                                $statusClass = "bg-warning";
                            } else if ($status == 2) {
                                $statusText = "Payment Completed";
                                $statusClass = "bg-info";
                                $updateLink = '<a href="ViewBooking.php?booking_id=' . $bookingData['booking_id'] . '&status=3" class="btn btn-success btn-sm ms-2"><i class="fas fa-box me-1"></i>Pack Order</a>';
                            } else if ($status == 3) {
                                $statusText = "Order Packed";
                                $statusClass = "bg-primary";
                                $updateLink = '<a href="ViewBooking.php?booking_id=' . $bookingData['booking_id'] . '&status=4" class="btn btn-success btn-sm ms-2"><i class="fas fa-truck me-1"></i>Ship Order</a>';
                            } else if ($status == 4) {
                                $statusText = "Order Shipped";
                                $statusClass = "bg-success";
                                $updateLink = '<a href="ViewBooking.php?booking_id=' . $bookingData['booking_id'] . '&status=5" class="btn btn-success btn-sm ms-2"><i class="fas fa-shipping-fast me-1"></i>Out for Delivery</a>';
                            } else if ($status == 5) {
                                $statusText = "Out for Delivery";
                                $statusClass = "bg-secondary";
                                $updateLink = '<a href="ViewBooking.php?booking_id=' . $bookingData['booking_id'] . '&status=6" class="btn btn-success btn-sm ms-2"><i class="fas fa-check-circle me-1"></i>Mark as Delivered</a>';
                            } else if ($status == 6) {
                                $statusText = "Delivered";
                                $statusClass = "bg-success";
                            } else {
                                $statusText = "Unknown Status";
                                $statusClass = "bg-danger";
                            }
                            echo '<span class="badge ' . $statusClass . '">' . $statusText . '</span> ' . $updateLink;
                            ?>
                        </div>
                    </div>
                </div>
        <?php
            }
        } else {
        ?>
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No received orders found.</h5>
            </div>
        <?php
        }
        ?>
    </div>
</div>
<!-- Page Content End -->

<?php include('Footer.php'); ?>