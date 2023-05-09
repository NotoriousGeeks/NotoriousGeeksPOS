<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require "../utils/header.php";
    require "../include/functions.inc.php";
    require "../include/db.inc.php";
?>
    <div class="time_setter">Day, YYYY/DD/MM HH/MM/SS</div>
    <div class="container_pos">
        <?php 
            foreach(getProductData($conn) as $key => $value){
                $product_id = $value["id"];
                $product_name = $value["name"];
                $product_category = $value["category"];
                $product_price = $value["price"];
                $product_quantity = $value["quantity"];

                echo    "<div class='wrapper' data-id='$product_id' onclick='display(this)'><div class='pos_top_menu'>
                        <h4>$product_name</h4>
                        <h4>$product_category</h4>
                        </div><div class='pos_middle_menu'>
                        <h4>$product_price</h4>
                        </div><div class='pos_bottom_menu'>
                        <h4 id='pos_product_quantity$product_id'>$product_quantity</h4>
                        </div></div><br>";
            }
        ?>
    </div>
    <div class="display">
    </div>
    <div>
        <label for="">Payment</label>
        <input type="number" id="cash_in_hand" placeholder="Amount" style="width:50px"><!-- CHANGE THIS TO AN EXTERNAL STYLE -->
        <select name="payment_method" id="payment_method" onchange='changeCashVisibility(this)'>
            <option value="cash">Cash</option>
            <option value="gcash">G-Cash</option>
            <option value="other">Other</option>
        </select>
        <label for="">Total</label>
        <input type="number" id="pos_total" style="width:50px" value="0" disabled><!-- CHANGE THIS TO AN EXTERNAL STYLE -->
        <input type="button" onclick="submitReceipt(this)" value="Pay">
    </div><br>
    <div>
        <button onclick="window.location.href = 'logout.php'">Log Out</button>
        <button onclick="window.location.href = 'product.management.php'">Manage Products</button>
        <button onclick="window.location.href = 'dashboard.php'">Dashboard</button>
    </div>
    <script type="text/javascript" src="../../js/pos.js"></script>
    <script src="../../js/utils/datetime.js"></script>
<?php
    require "../utils/footer.php";
?>