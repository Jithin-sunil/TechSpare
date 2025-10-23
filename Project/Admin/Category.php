<?php
include("../Assets/Connection/Connection.php");
include('Header.php');

$categoryName = "";
$categoryId = "";

if (isset($_POST['btn_submit'])) {
    $category = trim($_POST['txt_category']);
    $hiddenId = $_POST["txt_hidden"];

    if ($hiddenId != "") {
        $updQry = "UPDATE tbl_category SET category_name='" . $category . "' WHERE category_id='" . $hiddenId . "'";
        if ($Con->query($updQry)) {
?>
            <script>
                alert("Category Updated Successfully");
                window.location = "Category.php";
            </script>
<?php
        }
    } else {
        $chkQry = "SELECT * FROM tbl_category WHERE category_name='" . $category . "'";
        $chkRes = $Con->query($chkQry);
        if ($chkRes->num_rows > 0) {
            echo "<script>alert('Category already exists!');window.location='Category.php';</script>";
        } else {
            $inQry = "INSERT INTO tbl_category(category_name) VALUES ('" . $category . "')";
            if ($Con->query($inQry)) {
?>
                <script>
                    alert("Category Inserted Successfully");
                    window.location = "Category.php";
                </script>
<?php
            }
        }
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_category WHERE category_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
?>
        <script>
            alert("Category Deleted");
            window.location = "Category.php";
        </script>
<?php
    }
}

if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_category WHERE category_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    $data = $row->fetch_assoc();
    $categoryName = $data['category_name'];
    $categoryId = $data['category_id'];
}
?>

<!-- Add Category Form -->
<div class="form-container card p-4 shadow-sm">
  <h4 class="mb-3"><i class="fas fa-plus me-2"></i>Manage Category</h4>
  <form method="post" action="">
    <div class="mb-3">
      <label for="txt_category" class="form-label">Category</label>
      <input type="hidden" name="txt_hidden" value="<?php echo $categoryId ?>" />
      <input type="text" name="txt_category" id="txt_category" class="form-control" value="<?php echo htmlspecialchars($categoryName); ?>" required
             placeholder="Enter Category Name"
             pattern="^[A-Z]+[a-zA-Z ]*$"
             title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital Letter"/>
    </div>
    <div class="text-center">
      <button type="submit" name="btn_submit" class="btn btn-success me-2">
        <i class="fas fa-check"></i> Submit
      </button>
      <button type="reset" class="btn btn-secondary">
        <i class="fas fa-refresh"></i> Reset
      </button>
    </div>
  </form>
</div>

<!-- Category List -->
<div class="table-container card p-4 shadow-sm">
  <h4 class="mb-3"><i class="fas fa-list me-2"></i>Category List</h4>
  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle text-center mb-0">
      <thead class="table-light">
        <tr>
          <th style="width:80px;">SI NO</th>
          <th>Category Name</th>
          <th style="width:140px;">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 0;
        $selQry = "SELECT * FROM tbl_category ORDER BY category_name ASC";
        $res = $Con->query($selQry);

        if ($res->num_rows > 0) {
            while ($data = $res->fetch_assoc()) {
                $i++;
        ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo htmlspecialchars($data['category_name']); ?></td>
          <td>
            <a href="Category.php?did=<?php echo $data['category_id']; ?>" 
               class="btn btn-danger btn-sm me-1"
               onclick="return confirm('Are you sure you want to delete this category?')">
              <i class="fas fa-trash"></i> Delete
            </a>
            <a href="Category.php?eid=<?php echo $data['category_id']; ?>" class="btn btn-primary btn-sm">
              <i class="fas fa-edit"></i> Edit
            </a>
          </td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
          <td colspan="3" class="text-muted">No Categories Found</td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<?php include('Footer.php'); ?>