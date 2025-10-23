<?php
include("../Assets/Connection/Connection.php");
session_start();
?>

<?php include('Header.php'); ?>

<!-- Page Content Start -->
<div class="container-fluid py-5">
    <div class="container">
        <h3 class="mb-4 text-center text-primary"><i class="fas fa-calendar-check me-2"></i>My Bookings</h3>
        <?php
        $selBookings = "SELECT * FROM tbl_booking WHERE user_id = '" . $_SESSION['uid'] . "' AND booking_status>0 ORDER BY booking_id DESC";
        $bookingResult = $Con->query($selBookings);

        if ($bookingResult->num_rows > 0) {
            while ($bookingData = $bookingResult->fetch_assoc()) {
        ?>
                <div class="card mb-4 bg-light">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-receipt me-2"></i>Booking ID: #<?php echo $bookingData['booking_id']; ?> | Date: <?php echo date('d-m-Y', strtotime($bookingData['booking_date'])); ?></h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Sl No</th>
                                        <th>Product Name</th>
                                        <th>Photo</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Item Total</th>
                                        <th>Shop Details</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $selCartItems = "SELECT * FROM tbl_cart c 
                                                    INNER JOIN tbl_product p ON p.product_id = c.product_id 
                                                    INNER JOIN tbl_shop s ON s.shop_id = p.shop_id 
                                                    WHERE c.booking_id = '" . $bookingData['booking_id'] . "'";
                                    $cartResult = $Con->query($selCartItems);
                                    $i = 0;
                                    $grandTotal = 0;
                                    while ($cartData = $cartResult->fetch_assoc()) {
                                        $i++;
                                        $itemTotal = round($cartData['product_price'] * $cartData['cart_qty'], 2);
                                        $grandTotal += $itemTotal;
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
                                            <td>
                                                <strong><?php echo htmlspecialchars($cartData['shop_name']); ?></strong><br>
                                                <small><?php echo htmlspecialchars($cartData['shop_email']); ?></small>
                                            </td>
                                            <td>
                                                <?php
                                                if ($bookingData['booking_status'] == 6) {
                                                    echo '<a href="Rating.php?pid=' . $cartData['product_id'] . '" class="btn btn-success btn-sm me-1"><i class="fas fa-star me-1"></i>Rate Product</a>';
                                                } 
                                                ?>
                                                <a href="Invoice.php?bid=<?php echo $bookingData['booking_id']; ?>" class="btn btn-info btn-sm"><i class="fas fa-file-invoice me-1"></i>View Invoice</a>
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                                <tfoot>
                                    <tr class="table-primary">
                                        <th colspan="5" class="text-end"><strong>Grand Total:</strong></th>
                                        <th colspan="3"><strong><?php echo number_format($bookingData['booking_amount'], 2); ?> ₹</strong></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="alert alert-info mt-3">
                            <strong>Order Status:</strong> 
                            <?php
                            $statusText = '';
                            $statusBadge = '';
                            $status = $bookingData['booking_status'];
                            if ($status == 1) {
                                $statusText = "Payment Pending";
                                $statusBadge = "bg-warning";
                            } else if ($status == 2) {
                                $statusText = "Payment Completed";
                                $statusBadge = "bg-info";
                            } else if ($status == 3) {
                                $statusText = "Product Packed";
                                $statusBadge = "bg-primary";
                            } else if ($status == 4) {
                                $statusText = "Product Shipped";
                                $statusBadge = "bg-success";
                            } else if ($status == 5) {
                                $statusText = "Out for Delivery";
                                $statusBadge = "bg-secondary";
                            } else if ($status == 6) {
                                $statusText = "Delivered";
                                $statusBadge = "bg-success";
                            } else {
                                $statusText = "Unknown Status";
                                $statusBadge = "bg-danger";
                            }
                            echo '<span class="badge ' . $statusBadge . '">' . $statusText . '</span>';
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
                <h5 class="text-muted">No bookings found.</h5>
            </div>
        <?php
        }
        ?>
    </div>
</div>
<!-- Page Content End -->

<?php include('Footer.php'); ?>