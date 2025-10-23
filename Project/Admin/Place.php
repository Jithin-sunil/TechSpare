<?php
include("../Assets/Connection/Connection.php");
include('Header.php');

$placeId = "";
$placeName = "";
$districtId = "";

if (isset($_POST['btn_submit'])) {
    $district = $_POST["sel_district"];
    $placename = trim($_POST["txt_place"]);
    $hiddenId = $_POST["txt_hidden"];

    if ($hiddenId != "") {
        $updQry = "UPDATE tbl_place SET place_name='" . $placename . "', district_id='" . $district . "' WHERE place_id='" . $hiddenId . "'";
        if ($Con->query($updQry)) {
?>
            <script>
                alert("Place Updated Successfully");
                window.location = "Place.php";
            </script>
<?php
        }
    } else {
        $chkQry = "SELECT * FROM tbl_place WHERE place_name='" . $placename . "' AND district_id='" . $district . "'";
        $chkRes = $Con->query($chkQry);
        if ($chkRes->num_rows > 0) {
            echo "<script>alert('Place already exists in this district!');window.location='Place.php';</script>";
        } else {
            $insQry = "INSERT INTO tbl_place(place_name, district_id) VALUES ('" . $placename . "','" . $district . "')";
            if ($Con->query($insQry)) {
?>
                <script>
                    alert("Place Inserted Successfully");
                    window.location = "Place.php";
                </script>
<?php
            }
        }
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_place WHERE place_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
?>
        <script>
            alert("Deleted Successfully");
            window.location = "Place.php";
        </script>
<?php
    }
}

if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_place WHERE place_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    $data = $row->fetch_assoc();
    $placeId = $data['place_id'];
    $placeName = $data['place_name'];
    $districtId = $data['district_id'];
}
?>

<!-- Add Place Form -->
<div class="form-container card p-4 shadow-sm">
  <h4 class="mb-3"><i class="fas fa-plus me-2"></i>Manage Place</h4>
  <form method="post" action="">
    <div class="row g-3">
      <div class="col-md-6">
        <label for="sel_district" class="form-label">District</label>
        <select name="sel_district" id="sel_district" class="form-select" required>
          <option value="">--Select District--</option>
          <?php
          $selQryDist = "SELECT * FROM tbl_district ORDER BY district_name ASC";
          $rowDist = $Con->query($selQryDist);
          while ($dataDist = $rowDist->fetch_assoc()) {
          ?>
            <option <?php if ($districtId == $dataDist['district_id']) { echo "selected"; } ?> value="<?php echo $dataDist['district_id']; ?>">
              <?php echo htmlspecialchars($dataDist['district_name']); ?>
            </option>
          <?php
          }
          ?>
        </select>
      </div>
      <div class="col-md-6">
        <label for="txt_place" class="form-label">Place</label>
        <input type="hidden" name="txt_hidden" value="<?php echo $placeId; ?>" />
        <input type="text" name="txt_place" id="txt_place" class="form-control" value="<?php echo htmlspecialchars($placeName); ?>" required
               placeholder="Enter Place Name"
               pattern="^[A-Z][a-zA-Z\s]*$"
               title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital Letter" />
      </div>
      <div class="col-12 text-center">
        <button type="submit" name="btn_submit" class="btn btn-success me-2">
          <i class="fas fa-check"></i> Submit
        </button>
        <button type="reset" class="btn btn-secondary">
          <i class="fas fa-refresh"></i> Reset
        </button>
      </div>
    </div>
  </form>
</div>

<!-- Place List -->
<div class="table-container card p-4 shadow-sm">
  <h4 class="mb-3"><i class="fas fa-list me-2"></i>Place List</h4>
  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle text-center mb-0">
      <thead class="table-light">
        <tr>
          <th style="width:80px;">SI.NO</th>
          <th>PLACE NAME</th>
          <th>DISTRICT NAME</th>
          <th style="width:140px;">ACTION</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 0;
        $selQry = "SELECT * FROM tbl_place p INNER JOIN tbl_district d ON p.district_id=d.district_id ORDER BY p.place_name ASC";
        $res = $Con->query($selQry);

        if ($res->num_rows > 0) {
            while ($data = $res->fetch_assoc()) {
                $i++;
        ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo htmlspecialchars($data['place_name']); ?></td>
          <td><?php echo htmlspecialchars($data['district_name']); ?></td>
          <td>
            <a href="Place.php?did=<?php echo $data['place_id']; ?>" 
               class="btn btn-danger btn-sm me-1"
               onclick="return confirm('Are you sure you want to delete this place?')">
              <i class="fas fa-trash"></i> Delete
            </a>
            <a href="Place.php?eid=<?php echo $data['place_id']; ?>" class="btn btn-primary btn-sm">
              <i class="fas fa-edit"></i> Edit
            </a>
          </td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
          <td colspan="4" class="text-muted">No Places Found</td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<?php include('Footer.php'); ?>