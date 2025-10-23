<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST["btnsave"])) {
    $quantity = $_POST["txtqty"];
    $insQry = "INSERT INTO tbl_stock(stock_date, stock_qty, product_id) VALUES (curdate(), '" . $quantity . "', '" . $_GET["pid"] . "')";
    if ($Con->query($insQry)) {
?>
        <script>
            alert('Stock Added Successfully');
            window.location = 'Stock.php?pid=<?php echo $_GET["pid"]; ?>';
        </script>
    <?php
    }
}

if (isset($_GET["did"])) {
    $id = $_GET["did"];
    $delQry = "DELETE FROM tbl_stock WHERE stock_id='" . $id . "'";
    if ($Con->query($delQry)) {
    ?>
        <script>
            alert('Stock Entry Deleted');
            window.location = 'Stock.php?pid=<?php echo $_GET["pid"]; ?>';
        </script>
<?php
    }
}

$productId = $_GET["pid"];

$selTotalStock = "SELECT SUM(stock_qty) as total_stock FROM tbl_stock WHERE product_id='" . $productId . "'";
$resTotalStock = $Con->query($selTotalStock);
$dataTotalStock = $resTotalStock->fetch_assoc();
$totalStockAdded = $dataTotalStock['total_stock'] ? $dataTotalStock['total_stock'] : 0;

$selTotalSold = "SELECT SUM(cart_qty) as total_sold FROM tbl_cart WHERE product_id='" . $productId . "' AND cart_status > 0";
$resTotalSold = $Con->query($selTotalSold);
$dataTotalSold = $resTotalSold->fetch_assoc();
$totalStockSold = $dataTotalSold['total_sold'] ? $dataTotalSold['total_sold'] : 0;

$remainingStock = $totalStockAdded - $totalStockSold;
?>

<?php include('Header.php'); ?>

<!-- Page Content Start -->
<div class="container-fluid py-5">
    <div class="container">
        <!-- Add Stock Form -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-6 col-md-8">
                <div class="card bg-light">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="fas fa-plus me-2"></i>Add Stock</h4>
                    </div>
                    <div class="card-body">
                        <form id="form1" name="form1" method="post" action="">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="txtqty" class="form-label">Quantity</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-warehouse"></i></span>
                                        <input type="number" class="form-control" name="txtqty" id="txtqty" required autocomplete="off" min="1" />
                                    </div>
                                </div>
                                <div class="col-12 text-center">
                                    <input type="submit" class="btn btn-success rounded-pill py-3 px-5" name="btnsave" id="btnsubmit" value="Add Stock" />
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock Summary -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-6 col-md-8">
                <div class="card bg-light">
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Stock Summary</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <tr>
                                    <th><i class="fas fa-plus-circle text-success me-2"></i>Total Stock Added</th>
                                    <td class="text-success fw-bold"><?php echo $totalStockAdded; ?></td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-shopping-cart text-danger me-2"></i>Total Stock Sold</th>
                                    <td class="text-danger fw-bold"><?php echo $totalStockSold; ?></td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-balance-scale text-primary me-2"></i>Remaining Stock</th>
                                    <td class="text-primary fw-bold"><?php echo $remainingStock; ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock History -->
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card bg-light">
                    <div class="card-header bg-secondary text-white">
                        <h4 class="mb-0"><i class="fas fa-history me-2"></i>Stock History</h4>
                    </div>
                    <div class="card-body">
                        <?php
                        $i = 0;
                        $selQry = "SELECT * FROM tbl_stock WHERE product_id='" . $_GET["pid"] . "' ORDER BY stock_date DESC";
                        $res = $Con->query($selQry);
                        if ($res->num_rows > 0) {
                        ?>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Sl No</th>
                                            <th>Date</th>
                                            <th>Quantity</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        while ($row = $res->fetch_assoc()) {
                                            $i++;
                                        ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo date('d-m-Y', strtotime($row["stock_date"])); ?></td>
                                                <td><?php echo $row["stock_qty"]; ?></td>
                                                <td>
                                                    <a href="Stock.php?did=<?php echo $row["stock_id"]; ?>&pid=<?php echo $_GET["pid"]; ?>" 
                                                       class="btn btn-danger btn-sm" 
                                                       onclick="return confirm('Are you sure you want to delete this stock entry?');">
                                                        <i class="fas fa-trash me-1"></i>Delete
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php
                        } else {
                        ?>
                            <div class="text-center py-5">
                                <i class="fas fa-history fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No Stock History Found</h5>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Content End -->

<?php include('Footer.php'); ?>