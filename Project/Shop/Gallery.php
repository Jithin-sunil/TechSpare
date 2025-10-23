<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST["btn_add"])) {
    $photo = $_FILES["file_photo"]["name"];
    $path = $_FILES["file_photo"]["tmp_name"];
    move_uploaded_file($path, "../Assets/Files/Product/Gallery/" . $photo);

    $insQry = "INSERT INTO tbl_gallery(gallery_image, product_id) VALUES ('" . $photo . "','" . $_GET["pid"] . "')";
    if ($Con->query($insQry)) {
?>
        <script>
            alert('Image Added to Gallery');
            window.location = 'Gallery.php?pid=<?php echo $_GET["pid"]; ?>';
        </script>
    <?php
    }
}

if (isset($_GET["did"])) {
    $delQry = "DELETE FROM tbl_gallery WHERE gallery_id='" . $_GET["did"] . "'";
    if ($Con->query($delQry)) {
    ?>
        <script>
            alert('Image Removed from Gallery');
            window.location = 'Gallery.php?pid=<?php echo $_GET["pid"]; ?>';
        </script>
<?php
    }
}
?>

<?php include('Header.php'); ?>

<!-- Page Content Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                <h3 class="mb-4 text-center text-primary"><i class="fas fa-images me-2"></i>Manage Product Gallery</h3>
                
                <!-- Add Image Form -->
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-6 col-md-8">
                        <div class="card bg-light">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Add New Image</h5>
                            </div>
                            <div class="card-body">
                                <form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label for="file_photo" class="form-label">Select Image</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-image"></i></span>
                                                <input type="file" class="form-control" name="file_photo" id="file_photo" accept="image/*" required />
                                            </div>
                                        </div>
                                        <div class="col-12 text-center">
                                            <input type="submit" class="btn btn-success rounded-pill py-3 px-5" name="btn_add" id="btn_add" value="Add Image" />
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gallery Images Table -->
                <div class="row justify-content-center">
                    <div class="col-12">
                        <div class="card bg-light">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-th me-2"></i>Product Images</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Sl No</th>
                                                <th>Image</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $i = 0;
                                            $selQry = "SELECT * FROM tbl_gallery WHERE product_id='" . $_GET["pid"] . "'";
                                            $res = $Con->query($selQry);
                                            if ($res->num_rows > 0) {
                                                while ($row = $res->fetch_assoc()) {
                                                    $i++;
                                            ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td>
                                                    <img src="../Assets/Files/Product/Gallery/<?php echo htmlspecialchars($row["gallery_image"]); ?>" 
                                                         class="img-thumbnail" width="120" alt="Gallery Image"
                                                         onerror="this.src='../Assets/Templates/Main/img/no-image.png';" />
                                                </td>
                                                <td>
                                                    <a href="Gallery.php?did=<?php echo $row["gallery_id"]; ?>&pid=<?php echo $_GET["pid"]; ?>" 
                                                       class="btn btn-danger btn-sm" 
                                                       onclick="return confirm('Are you sure you want to delete this image?');">
                                                        <i class="fas fa-trash me-1"></i>Delete
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php
                                                }
                                            } else {
                                            ?>
                                            <tr>
                                                <td colspan="3" class="text-center text-muted">No Images Found in Gallery</td>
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
    </div>
</div>
<!-- Page Content End -->

<?php include('Footer.php'); ?>