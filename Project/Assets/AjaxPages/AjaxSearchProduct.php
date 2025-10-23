<?php
include("../Connection/Connection.php");
session_start();

$selQry = "SELECT *
           FROM tbl_product p 
           INNER JOIN tbl_category c ON c.category_id=p.category_id
           WHERE 1=1";

if (!empty($_GET['search'])) {
    $selQry .= " AND p.product_name LIKE '%" . $_GET['search'] . "%'";
}
if (!empty($_GET['category'])) {
    $selQry .= " AND c.category_id = '" . $_GET['category'] . "'";
}

$ro = $Con->query($selQry);
$products = array();
while($data = $ro->fetch_assoc()){
    $products[] = $data;
}

if (count($products) > 0) {
?>
<div class="row g-4">
    <?php
    $i = 0;
    foreach ($products as $data) {
        $i++;
        
        $selstock = "SELECT sum(stock_qty) as stock FROM tbl_stock WHERE product_id='" . $data["product_id"] . "'";
        $selstock1 = "SELECT sum(cart_qty) as cart_qty FROM tbl_cart WHERE product_id='" . $data["product_id"] . "' AND cart_status > 0";
        $stockRes = $Con->query($selstock)->fetch_assoc();
        $cartRes = $Con->query($selstock1)->fetch_assoc();

        $totalStock = $stockRes['stock'] ? $stockRes['stock'] : 0;
        $totalCart = $cartRes['cart_qty'] ? $cartRes['cart_qty'] : 0;
        $remaining = $totalStock - $totalCart;
        
        $average_rating = 0;
        $total_review = 0;
        $query = "SELECT AVG(rating_data) as avg_rate, COUNT(rating_id) as count_rate FROM tbl_rating WHERE product_id = '" . $data["product_id"] . "'";
        $result = $Con->query($query)->fetch_assoc();
        if($result['count_rate']>0)
        {
            $average_rating = $result['avg_rate'];
            $total_review = $result['count_rate'];
        }
    ?>
    <div class="col-lg-3 col-md-6">
        <div class="card h-100 shadow-sm">
            <img src="../Assets/Files/Product/Photo/<?php echo htmlspecialchars($data['product_photo']); ?>" 
                 class="card-img-top" style="height: 200px; object-fit: cover;" 
                 alt="<?php echo htmlspecialchars($data['product_name']); ?>"
                 onerror="this.src='../Assets/Templates/Main/img/no-image.png';" />
            <div class="card-body d-flex flex-column">
                <h6 class="card-title"><?php echo htmlspecialchars($data['product_name']); ?></h6>
                <p class="text-success fw-bold mb-2"><?php echo number_format($data['product_price'], 2); ?> ₹</p>
                <small class="text-muted mb-2"><?php echo htmlspecialchars($data['category_name']); ?></small>
                
                <!-- Rating -->
                <div class="d-flex justify-content-center mb-2">
                    <?php
                    $full_stars = floor($average_rating);
                    $decimal_part = $average_rating - $full_stars;
                    for ($s = 1; $s <= 5; $s++) {
                        if ($s <= $full_stars) { 
                            echo '<i class="fas fa-star text-warning"></i>'; 
                        }
                        else if ($s == ($full_stars + 1) && $decimal_part >= 0.25) { 
                            echo '<i class="fas fa-star-half-alt text-warning"></i>'; 
                        }
                        else { 
                            echo '<i class="far fa-star text-muted"></i>'; 
                        }
                    }
                    ?>
                </div>
                <small class="text-muted text-center"><?php echo number_format($average_rating, 1) . ' (' . $total_review . ' reviews)'; ?></small>
                
                <div class="mt-auto">
                    <a href="ViewMore.php?pid=<?php echo $data['product_id']; ?>" class="btn btn-outline-primary btn-sm w-100 mb-2">
                        <i class="fas fa-eye me-1"></i>View Details
                    </a>
                    <?php if ($remaining > 0) { ?>
                        <button onclick="AddtoCart(<?php echo $data['product_id']; ?>)" class="btn btn-success btn-sm w-100">
                            <i class="fas fa-shopping-cart me-1"></i>Add to Cart
                        </button>
                    <?php } else { ?>
                        <span class="badge bg-danger w-100 text-center py-2">Out of Stock</span>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
    <?php
    }
    ?>
</div>
<?php
} else {
?>
<div class="col-12 text-center py-5">
    <i class="fas fa-search fa-3x text-muted mb-3"></i>
    <h4 class="text-muted">No Products Found</h4>
</div>
<?php
}
?>