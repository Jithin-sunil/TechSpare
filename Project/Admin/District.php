<?php
include("../Assets/Connection/Connection.php");
include('Header.php');

$districtName = "";
$districtId = "";

if (isset($_POST['btn_submit'])) {
    $distName = trim($_POST['txt_districtname']);
    $hiddenId = $_POST["txt_hidden"];

    if ($hiddenId != "") {
        $updQry = "UPDATE tbl_district SET district_name='" . $distName . "' WHERE district_id='" . $hiddenId . "'";
        if ($Con->query($updQry)) {
?>
            <script>
                alert("Update Successful");
                window.location = "District.php";
            </script>
<?php
        }
    } else {
        $chkQry = "SELECT * FROM tbl_district WHERE district_name='" . $distName . "'";
        $chkRes = $Con->query($chkQry);
        if ($chkRes->num_rows > 0) {
            echo "<script>alert('District already exists!');window.location='District.php';</script>";
        } else {
            $inQry = "INSERT INTO tbl_district(district_name) VALUES ('" . $distName . "')";
            if ($Con->query($inQry)) {
?>
                <script>
                    alert("District Inserted Successfully");
                    window.location = "District.php";
                </script>
<?php
            }
        }
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_district WHERE district_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
?>
        <script>
            alert("District Deleted");
            window.location = "District.php";
        </script>
<?php
    }
}

if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_district WHERE district_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    $data = $row->fetch_assoc();
    $districtName = $data["district_name"];
    $districtId = $data["district_id"];
}
?>

<!-- Add District Form -->
<div class="form-container card p-4 shadow-sm">
  <h4 class="mb-3"><i class="fas fa-plus me-2"></i>Manage District</h4>
  <form method="post" action="">
    <div class="mb-3">
      <label for="txt_districtname" class="form-label">District Name</label>
      <input type="hidden" name="txt_hidden" value="<?php echo $districtId ?>" />
      <input type="text" name="txt_districtname" id="txt_districtname" class="form-control" value="<?php echo htmlspecialchars($districtName); ?>" required
             placeholder="Enter District Name"
             pattern="^[A-Z][a-zA-Z\s]*$"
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

<!-- District List -->
<div class="table-container card p-4 shadow-sm">
  <h4 class="mb-3"><i class="fas fa-list me-2"></i>District List</h4>
  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle text-center mb-0">
      <thead class="table-light">
        <tr>
          <th style="width:80px;">SI NO</th>
          <th>District Name</th>
          <th style="width:140px;">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 0;
        $selQry = "SELECT * FROM tbl_district ORDER BY district_name ASC";
        $res = $Con->query($selQry);

        if ($res->num_rows > 0) {
            while ($data = $res->fetch_assoc()) {
                $i++;
        ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo htmlspecialchars($data['district_name']); ?></td>
          <td>
            <a href="District.php?did=<?php echo $data['district_id']; ?>" 
               class="btn btn-danger btn-sm me-1"
               onclick="return confirm('Are you sure you want to delete this district?')">
              <i class="fas fa-trash"></i> Delete
            </a>
            <a href="District.php?eid=<?php echo $data['district_id']; ?>" class="btn btn-primary btn-sm">
              <i class="fas fa-edit"></i> Edit
            </a>
          </td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
          <td colspan="3" class="text-muted">No Districts Found</td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<?php include('Footer.php'); ?>