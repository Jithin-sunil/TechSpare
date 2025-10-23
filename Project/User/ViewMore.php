<?php
include("../Assets/Connection/Connection.php");
session_start();

if (!isset($_GET['pid'])) {
    echo "Product Not Found";
    exit();
}

$pid = $_GET['pid'];

$selProduct = "SELECT * FROM tbl_product p 
               INNER JOIN tbl_category c ON c.category_id=p.category_id
               INNER JOIN tbl_shop sh ON p.shop_id=sh.shop_id
               INNER JOIN tbl_place pl ON sh.place_id=pl.place_id
               INNER JOIN tbl_district d ON pl.district_id=d.district_id
               WHERE p.product_id='" . $pid . "'";
$resProduct = $Con->query($selProduct);
$dataProduct = $resProduct->fetch_assoc();

$selstock = "SELECT sum(stock_qty) as stock FROM tbl_stock WHERE product_id='" . $pid . "'";
$selstock1 = "SELECT sum(cart_qty) as cart_qty FROM tbl_cart WHERE product_id='" . $pid . "' AND cart_status > 0";
$stockRes = $Con->query($selstock)->fetch_assoc();
$cartRes = $Con->query($selstock1)->fetch_assoc();

$totalStock = $stockRes['stock'] ? $stockRes['stock'] : 0;
$totalCart = $cartRes['cart_qty'] ? $cartRes['cart_qty'] : 0;
$remaining = $totalStock - $totalCart;
?>

<?php include('Header.php'); ?>

<!-- Page Content Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Product Image Gallery -->
            <div class="col-lg-5">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <img src="../Assets/Files/Product/Photo/<?php echo htmlspecialchars($dataProduct['product_photo']); ?>" 
                             class="img-fluid rounded mb-3" width="100%" id="main_image" alt="<?php echo htmlspecialchars($dataProduct['product_name']); ?>" />
                        <h6 class="mb-3">Gallery</h6>
                        <div class="d-flex flex-wrap justify-content-center">
                            <?php
                            $selGallery = "SELECT * FROM tbl_gallery WHERE product_id='" . $pid . "'";
                            $resGallery = $Con->query($selGallery);
                            while ($dataGallery = $resGallery->fetch_assoc()) {
                            ?>
                                <img src="../Assets/Files/Product/Gallery/<?php echo htmlspecialchars($dataGallery['gallery_image']); ?>" 
                                     class="img-thumbnail me-2 mb-2" width="80" style="cursor:pointer;" onclick="changeImage(this.src)" 
                                     alt="Gallery Image" />
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Details -->
            <div class="col-lg-7">
                <div class="card bg-light">
                    <div class="card-body">
                        <h2 class="card-title text-primary"><?php echo htmlspecialchars($dataProduct['product_name']); ?></h2>
                        <h4 class="text-success mb-3"><?php echo number_format($dataProduct['product_price'], 2); ?> ₹</h4>
                        <p class="text-muted mb-3"><i class="fas fa-tag me-2"></i>Category: <?php echo htmlspecialchars($dataProduct['category_name']); ?></p>

                        <hr>

                        <h5 class="mb-3">Description</h5>
                        <p class="text-dark"><?php echo nl2br(htmlspecialchars($dataProduct['product_description'])); ?></p>

                        <hr>

                        <h5 class="mb-3">Sold By</h5>
                        <div class="card border-0 bg-white">
                            <div class="card-body">
                                <h6 class="card-title"><?php echo htmlspecialchars($dataProduct['shop_name']); ?></h6>
                                <p class="card-text mb-1"><?php echo htmlspecialchars($dataProduct['place_name']); ?>, <?php echo htmlspecialchars($dataProduct['district_name']); ?></p>
                                <p class="card-text"><i class="fas fa-phone me-2"></i><?php echo htmlspecialchars($dataProduct['shop_contact']); ?></p>
                            </div>
                        </div>

                        <hr>

                        <?php if ($remaining > 0) { ?>
                            <button class="btn btn-success btn-lg rounded-pill px-5" onclick="AddtoCart(<?php echo $dataProduct['product_id'] ?>)">
                                <i class="fas fa-shopping-cart me-2"></i>Add To Cart
                            </button>
                        <?php } else { ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i><strong>Out of Stock</strong>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ratings and Reviews -->
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="mb-4 text-primary"><i class="fas fa-star me-2"></i>Ratings and Reviews</h3>
                <div class="card bg-light">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>User</th>
                                        <th>Rating</th>
                                        <th>Review</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $selRating = "SELECT * FROM tbl_rating r INNER JOIN tbl_user u ON r.user_id=u.user_id WHERE r.product_id='" . $pid . "' ORDER BY r.rating_datetime DESC";
                                    $resRating = $Con->query($selRating);
                                    if($resRating->num_rows > 0) {
                                        while ($dataRating = $resRating->fetch_assoc()) {
                                    ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($dataRating['user_name']); ?></td>
                                            <td>
                                                <?php
                                                for ($s = 1; $s <= 5; $s++) {
                                                    if ($s <= $dataRating['rating_data']) {
                                                        echo '<i class="fas fa-star text-warning"></i>';
                                                    } else {
                                                        echo '<i class="far fa-star text-muted"></i>';
                                                    }
                                                }
                                                ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($dataRating['rating_content']); ?></td>
                                            <td><?php echo date('d-m-Y H:i', strtotime($dataRating['rating_datetime'])); ?></td>
                                        </tr>
                                    <?php
                                        }
                                    } else {
                                    ?>
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">No Reviews Yet</td>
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

<script src="../Assets/JQ/jQuery.js"></script>
<script>
    function AddtoCart(pid) {
        $.ajax({
            url: "../Assets/AjaxPages/AjaxAddCart.php?pid=" + pid,
            success: function(result) {
                alert(result);
            }
        });
    }
    function changeImage(src) {
        document.getElementById('main_image').src = src;
    }
</script>