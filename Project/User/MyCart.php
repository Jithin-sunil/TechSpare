<?php

session_start();
include("../Assets/Connection/Connection.php");
?>
<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css" />
    <style>
        :root {
            --primary-color: #df6c0eff;
            --secondary-color: #f8fafc;
            --accent-color: #10b981;
            --danger-color: #ef4444;
            --text-primary: #f85f06ff;
            --text-secondary: #64748b;
            --border-color: #e2e8f0;
            --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--secondary-color);
            color: var(--text-primary);
            line-height: 1.6;
            margin: 0;
            padding: 0;
        }

        .con {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        h1 {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 2rem;
            background: linear-gradient(135deg, var(--primary-color), #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Grid-based layout for better responsiveness */
        .shopping-cart {
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
        }

        .column-labels {
            display: grid;
            grid-template-columns: 120px 1fr 100px 120px 80px 120px;
            gap: 1rem;
            padding: 1.5rem;
            background-color: var(--secondary-color);
            border-bottom: 1px solid var(--border-color);
            font-weight: 500;
            color: var(--text-secondary);
        }

        .column-labels label {
            padding: 0;
            margin: 0;
            text-align: center;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .column-labels .product-image,
        .column-labels .product-details,
        .column-labels .product-removal {
            text-indent: -9999px;
        }

        /* Product entries */
        .product {
            display: grid;
            grid-template-columns: 120px 1fr 100px 120px 80px 120px;
            gap: 1rem;
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-color);
            align-items: center;
            transition: background-color 0.2s;
        }

        .product:hover {
            background-color: #f8fafc;
        }

        .product-image {
            text-align: center;
        }

        .product-image img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: var(--shadow);
        }

        .product-details {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .product-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-primary);
            margin: 0;
        }

        .product-description {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin: 0;
        }

        .product-price {
            font-size: 1rem;
            font-weight: 600;
            color: var(--primary-color);
            text-align: center;
        }

        .product-quantity select {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background: white;
            font-size: 1rem;
            text-align: center;
            transition: border-color 0.2s;
        }

        .product-quantity select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .product-removal {
            text-align: center;
        }

        .remove-product {
            border: 0;
            padding: 0.5rem 1rem;
            background-color: var(--danger-color);
            color: white;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .remove-product:hover {
            background-color: #dc2626;
        }

        .product-line-price {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-primary);
            text-align: right;
        }

        /* Totals section */
        .totals {
            padding: 2rem 1.5rem;
            background: linear-gradient(135deg, var(--secondary-color), #f1f5f9);
        }

        .totals-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding: 0.75rem 0;
        }

        .totals-item label {
            font-size: 1rem;
            color: var(--text-secondary);
        }

        .totals-value {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .totals-item-total label {
            font-weight: 600;
            color: var(--text-primary);
        }

        .totals-item-total .totals-value {
            color: var(--primary-color);
            font-size: 1.5rem;
        }

        /* Payment switch */
        .payment-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            margin: 1.5rem 0;
            padding: 1rem;
            background: white;
            border-radius: 8px;
            box-shadow: var(--shadow);
        }

        .payment-toggle span {
            font-size: 1rem;
            font-weight: 500;
            color: var(--text-primary);
        }

        /*SWITCH 2 ------------------------------------------------*/
        .switch2 {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 32px;
            border-radius: 27px;
            background-color: #bdc3c7;
            cursor: pointer;
            transition: all .3s;
        }

        .switch2 input {
            display: none;
        }

        .switch2 input:checked+div {
            left: calc(100% - 40px);
        }

        .switch2 div {
            position: absolute;
            width: 40px;
            height: 40px;
            border-radius: 25px;
            background-color: white;
            top: -4px;
            left: 0px;
            box-shadow: 0px 0px 0.5px 0.5px rgb(170, 170, 170);
            transition: all .2s;
        }

        .switch2-checked {
            background-color: var(--accent-color);
        }

        /* Checkout button */
        .checkout {
            width: 100%;
            border: 0;
            padding: 1rem 2rem;
            background: linear-gradient(135deg, var(--primary-color), #3b82f6);
            color: white;
            font-size: 1.125rem;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: var(--shadow);
        }

        .checkout:hover {
            background: linear-gradient(135deg, #1d4ed8, #2563eb);
            transform: translateY(-1px);
            box-shadow: var(--shadow-lg);
        }

        /* Empty cart state */
        .empty-cart {
            text-align: center;
            padding: 3rem;
            color: var(--text-secondary);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .con {
                padding: 1rem;
            }

            h1 {
                font-size: 2rem;
            }

            .column-labels {
                display: none;
            }

            .product {
                grid-template-columns: 1fr;
                gap: 1rem;
                text-align: center;
            }

            .product-image {
                order: 2;
            }

            .product-image img {
                width: 100px;
                height: 100px;
            }

            .product-details {
                order: 1;
            }

            .product-price,
            .product-line-price {
                font-size: 1.125rem;
                font-weight: 700;
            }

            .product-quantity {
                order: 3;
            }

            .product-removal {
                order: 4;
                margin: 1rem 0;
            }

            .totals {
                text-align: center;
            }

            .totals-item {
                justify-content: center;
                gap: 2rem;
            }

            .payment-toggle {
                flex-direction: column;
                gap: 0.5rem;
            }
        }

        @media (max-width: 480px) {
            .product-price,
            .product-line-price {
                display: block;
                text-align: center;
            }

            .checkout {
                font-size: 1rem;
                padding: 0.875rem 1.5rem;
            }
        }

        /* Apply dollar signs */
        .product .product-price:before,
        .product .product-line-price:before,
        .totals-value:before {
            content: "₹";
        }

        /* Hide checkout if total is 0 */
        .checkout[style*="display: none"] {
            display: none !important;
        }
    </style>
</head>
<?php
ob_start();
include("Header.php");

if (isset($_POST["btn_checkout"])) {

    $amt = $_POST["carttotalamt"];


    $selC = "select * from tbl_booking where user_id='" . $_SESSION["uid"] . "'and booking_status='0'";
    $rs = $Con->query($selC);
    $row = $rs->fetch_assoc();
    $_SESSION["bid"] = $row["booking_id"];

    $upQry1 = "update tbl_booking set booking_date=curdate(),booking_amount='" . $amt . "',booking_status='1' where user_id='" . $_SESSION["uid"] . "' and booking_status=0";
    $Con->query($upQry1);

    $upQry1 = "update tbl_cart set cart_status='1' where booking_id='" . $row["booking_id"] . "'";
    if ($Con->query($upQry1)) {


        if (isset($_POST["cb_checkout"])) {
            ?>
            <script>
                window.location = "Payment.php";
            </script>
            <?php
        } else {
            ?>
            <script>
                window.location = "MyBooking.php";
            </script>
            <?php
        }




    }




}


?>

<body onload="recalculateCart()">

    <div class="con">
        <h1>MyCart</h1>
        <form method="post">
            <div class="shopping-cart">
                <div class="column-labels">
                    <label class="product-image">Image</label>
                    <label class="product-details">Details</label>
                    <label class="product-price">Price</label>
                    <label class="product-quantity">Qty</label>
                    <label class="product-removal">Remove</label>
                    <label class="product-line-price">Total</label>
                </div>
                <?php
                $sel = "select * from tbl_booking b inner join tbl_cart c on c.booking_id=b.booking_id where b.user_id='" . $_SESSION["uid"] . "' and booking_status='0' and cart_status=0";
                $res = $Con->query($sel);
                $hasItems = false;
                while ($row = $res->fetch_assoc()) {
                    $hasItems = true;
                    $selPr = "select * from tbl_product where product_id='" . $row["product_id"] . "'";
                    $respr = $Con->query($selPr);
                    if ($rowpr = $respr->fetch_assoc()) {
                        $selstock = "select sum(stock_qty) as stock from tbl_stock where product_id='" . $rowpr["product_id"] . "'";
                        $selstock1 = "select sum(cart_qty) as quantity from tbl_cart where product_id='" . $rowpr["product_id"] . "' and cart_status >'0'";
                        $chk = $Con->query($selstock1)->fetch_assoc();
                        $resst = $Con->query($selstock);
                        if ($rowst = $resst->fetch_assoc()) {
                            ?>

                            <div class="product">
                                <div class="product-image">
                                    <img src="../Assets/Files/Product/Photo/<?php echo $rowpr["product_photo"] ?>" alt="Product Image" />
                                </div>
                                <div class="product-details">
                                    <h3 class="product-title"><?php echo $rowpr["product_name"] ?></h3>
                                    <p class="product-description">
                                        <?php echo $rowpr["product_description"] ?>
                                    </p>
                                </div>
                                <div class="product-price"><?php echo $rowpr["product_price"] ?></div>
                                <div class="product-quantity">
                                    <select id="<?php echo $row["cart_id"] ?>">
                                        <?php
                                        for ($k = 1; $k <= ($rowst["stock"] - $chk["quantity"]); $k++) {
                                            ?>
                                            <option <?php if ($row["cart_qty"] == $k) {
                                                echo "selected";
                                            } ?> value="<?php echo $k ?>">
                                                <?php echo $k ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="product-removal">
                                    <button class="remove-product" value="<?php echo $row["cart_id"] ?>">Remove</button>
                                </div>
                                <div class="product-line-price">
                                    <?php
                                    $pr = $rowpr["product_price"];
                                    $qty = $row["cart_qty"];
                                    $tot = (int) $pr * (int) $qty;
                                    echo $tot;
                                    ?>
                                </div>
                            </div>
                            <?php
                        }
                    }
                }
                if (!$hasItems) {
                    ?>
                    <div class="empty-cart">
                        <h2>Your cart is empty</h2>
                        <p>Add some products to get started.</p>
                    </div>
                    <?php
                }
                ?>
                <div class="totals">
                    <div class="totals-item totals-item-total">
                        <label>Grand Total</label>
                        <div class="totals-value" id="cart-total">0</div>
                        <input type="hidden" id="cart-totalamt" name="carttotalamt" value="" />
                    </div>
                </div>

                <div class="payment-toggle">
                    <span>COD</span>
                    <label class="switch2 switch2-checked">
                        <input type="checkbox" name="cb_checkout" checked />
                        <div></div>
                    </label>
                    <span>Card Payment</span>
                </div>

                <button type="submit" class="checkout" name="btn_checkout">Checkout</button>
            </div>
        </form>
        <!-- partial -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
        <script>
            /* Set rates + misc */
            var fadeTime = 300;

            /* Assign actions */
            $(".product-quantity select").change(function () {

                $.ajax({
                    url: "../Assets/AjaxPages/AjaxCart.php?action=Update&id=" + this.id + "&qty=" + this.value
                });
                updateQuantity(this);

            });

            $(".product-removal button").click(function () {

                $.ajax({
                    url: "../Assets/AjaxPages/AjaxCart.php?action=Delete&id=" + this.value
                });
                removeItem(this);
            });

            /* Recalculate cart */
            function recalculateCart() {
                var subtotal = 0;

                /* Sum up row totals */
                $(".product").each(function () {
                    subtotal += parseFloat(
                        $(this).children(".product-line-price").text()
                    );
                });

                /* Calculate totals */
                var total = subtotal;

                /* Update totals display */
                $(".totals-value").fadeOut(fadeTime, function () {
                    $("#cart-total").html(total.toFixed(2));
                    document.getElementById("cart-totalamt").value = total.toFixed(2);
                    if (total == 0) {
                        $(".checkout").fadeOut(fadeTime);
                    } else {
                        $(".checkout").fadeIn(fadeTime);
                    }
                    $(".totals-value").fadeIn(fadeTime);
                });
            }

            /* Update quantity */
            function updateQuantity(quantityInput) {
                /* Calculate line price */
                var productRow = $(quantityInput).parent().parent();
                var price = parseFloat(productRow.children(".product-price").text());
                var quantity = $(quantityInput).val();
                var linePrice = price * quantity;
                /* Update line price display and recalc cart totals */
                productRow.children(".product-line-price").each(function () {
                    $(this).fadeOut(fadeTime, function () {
                        $(this).text(linePrice.toFixed(2));
                        recalculateCart();
                        $(this).fadeIn(fadeTime);
                    });
                });
            }

            /* Remove item from cart */
            function removeItem(removeButton) {
                /* Remove row from DOM and recalc cart total */
                var productRow = $(removeButton).parent().parent();
                productRow.slideUp(fadeTime, function () {
                    productRow.remove();
                    recalculateCart();
                });

            }

            $('.switch2 input').on('change', function () {
                var dad = $(this).parent();
                if ($(this).is(':checked'))
                    dad.addClass('switch2-checked');
                else
                    dad.removeClass('switch2-checked');
            });
        </script>
    </div>
</body>

</html>
<?php
ob_end_flush();
include("Footer.php");
?>