<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $description = $_POST['txt_description'];
    $price = $_POST['txt_price'];
    $category = $_POST['sel_category'];
    $shop_id = $_SESSION['sid'];

    $photo = $_FILES["file_photo"]["name"];
    $path = $_FILES["file_photo"]["tmp_name"];
    move_uploaded_file($path, "../Assets/Files/Product/Photo/" . $photo);

    $insQry = "INSERT INTO tbl_product(product_name, product_description, product_price, category_id, product_photo, shop_id) 
               VALUES ('" . $name . "','" . $description . "','" . $price . "','" . $category . "','" . $photo . "','" . $shop_id . "')";

    if ($Con->query($insQry)) {
?>
        <script>
            alert("Product Added Successfully");
            window.location = "Product.php";
        </script>
    <?php
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_product WHERE product_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
    ?>
        <script>
            alert("Product Deleted Successfully");
            window.location = "Product.php";
        </script>
<?php
    }
}
?>

<?php include('Header.php'); ?>

<!-- Page Content Start -->
<div class="container-fluid py-5">
    <div class="container">
        <!-- Add New Product Form -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 col-md-10">
                <div class="card bg-light">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-plus me-2"></i>Add New Product</h4>
                    </div>
                    <div class="card-body">
                        <form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="txt_name" class="form-label">Name</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-box"></i></span>
                                        <input type="text" class="form-control" name="txt_name" id="txt_name" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="txt_price" class="form-label">Price</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-rupee-sign"></i></span>
                                        <input type="text" class="form-control" name="txt_price" id="txt_price" required pattern="[0-9]+(\.[0-9]{1,2})?" title="Enter a valid price" />
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="txt_description" class="form-label">Description</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-align-left"></i></span>
                                        <textarea class="form-control" name="txt_description" id="txt_description" rows="4" required></textarea>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="file_photo" class="form-label">Photo</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-image"></i></span>
                                        <input type="file" class="form-control" name="file_photo" id="file_photo" accept="image/*" required />
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="sel_category" class="form-label">Category</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                        <select class="form-select" name="sel_category" id="sel_category" onchange="getSubcategory(this.value)" required>
                                            <option value="">--Select Category--</option>
                                            <?php
                                            $selCatQry = "SELECT * FROM tbl_category";
                                            $rowCat = $Con->query($selCatQry);
                                            while ($dataCat = $rowCat->fetch_assoc()) {
                                            ?>
                                                <option value="<?php echo $dataCat['category_id']; ?>"><?php echo htmlspecialchars($dataCat['category_name']); ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 text-center">
                                    <input type="submit" class="btn btn-primary rounded-pill py-3 px-5" name="btn_submit" id="btn_submit" value="Add Product" />
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Products Table -->
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card bg-light">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="fas fa-list me-2"></i>My Products</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>SI.NO</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Price</th>
                                        <th>Category</th>
                                        <th>Photo</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $selQry = "SELECT * FROM tbl_product p
                                               INNER JOIN tbl_category c ON p.category_id=c.category_id 
                                               WHERE p.shop_id='" . $_SESSION['sid'] . "'";
                                    $i = 0;
                                    $row = $Con->query($selQry);
                                    if ($row->num_rows > 0) {
                                        while ($data = $row->fetch_assoc()) {
                                            $i++;
                                    ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo htmlspecialchars($data['product_name']); ?></td>
                                            <td><?php echo htmlspecialchars(substr($data['product_description'], 0, 50)) . (strlen($data['product_description']) > 50 ? '...' : ''); ?></td>
                                            <td><?php echo number_format($data['product_price'], 2); ?> ₹</td>
                                            <td><?php echo htmlspecialchars($data['category_name']); ?></td>
                                            <td>
                                                <img src="../Assets/Files/Product/Photo/<?php echo htmlspecialchars($data['product_photo']); ?>" 
                                                     class="img-thumbnail" width="100" alt="Product Photo"
                                                     onerror="this.src='../Assets/Templates/Main/img/no-image.png';" />
                                            </td>
                                            <td>
                                                <a href="Product.php?did=<?php echo $data['product_id']; ?>" 
                                                   class="btn btn-danger btn-sm me-1" 
                                                   onclick="return confirm('Are you sure you want to delete this product?');">
                                                    <i class="fas fa-trash me-1"></i>Delete
                                                </a>
                                                <a href="Stock.php?pid=<?php echo $data['product_id']; ?>" class="btn btn-info btn-sm me-1">
                                                    <i class="fas fa-warehouse me-1"></i>Manage Stock
                                                </a>
                                                <a href="Gallery.php?pid=<?php echo $data['product_id']; ?>" class="btn btn-secondary btn-sm">
                                                    <i class="fas fa-images me-1"></i>Manage Gallery
                                                </a>
                                            </td>
                                        </tr>
                                    <?php
                                        }
                                    } else {
                                    ?>
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">No products found.</td>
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