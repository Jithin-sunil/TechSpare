<?php
include("../Assets/Connection/Connection.php");
session_start();

include('Header.php');
?>

<!-- Page Content Start -->
<div class="container-fluid py-5">
    <div class="container">
        <h3 class="mb-4 text-center text-primary"><i class="fas fa-list me-2"></i>Product List</h3>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <form id="form1" name="form1" method="post" action="">
                    <div class="row g-3 mb-4">
                        <div class="col-md-8">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" name="txt_search" id="txt_search" placeholder="Search by Product Name" onkeyup="ajaxSearch()" />
                            </div>
                        </div>
                        <div class="col-md-4">
                            <select class="form-select" name="sel_category" id="sel_category" onchange="ajaxSearch()">
                                <option value="">--Select Category--</option>
                                <?php
                                $catQry = "SELECT * FROM tbl_category";
                                $catRes = $Con->query($catQry);
                                while ($catData = $catRes->fetch_assoc()) {
                                    echo "<option value='" . $catData['category_id'] . "'>" . htmlspecialchars($catData['category_name']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </form>
                <div id="product_list" class="row g-4">
                    <!-- Product data will be loaded here by AJAX -->
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Content End -->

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

    function ajaxSearch() {
        var search = document.getElementById("txt_search").value;
        var category = document.getElementById("sel_category").value;

        $.ajax({
            url: "../Assets/AjaxPages/AjaxSearchProduct.php",
            data: {
                search: search,
                category: category,
            },
            success: function(response) {
                $("#product_list").html(response);
            }
        });
    }

    // Initial load of all products when the page is ready
    document.addEventListener('DOMContentLoaded', function() {
        ajaxSearch();
    });
</script>

<?php
include('Footer.php');
?>