<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
        if($_SESSION['user'] == ''){
            header("location: login.php?error=accessdenied");
        }          
    }
    require "../include/functions.inc.php";
    require "../include/db.inc.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../css/utils/error.css<?php echo "?".time()?>">
    <link rel="stylesheet" href="../../css/utils/navigation.css<?php echo "?".time()?>">
    <link rel="stylesheet" href="../../css/main/pos.css<?php echo "?".time()?>">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="../../js/server.js<?php echo "?".time()?>"></script>
    
</head>
<body>
    <?php require "../utils/navigation.php"?>
    
    <div class="main-content">
        <div>
            <div class="time_setter">Day, YYYY/DD/MM HH/MM/SS</div>
            <input type="text" onchange="searchBox()">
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
                                </div></div>";
                    }
                ?>
            </div>
        </div>
        <div class="form-pos">
            <div class="display">
            </div>
                <div class="payment-info">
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
                </div>
            </div>
        </div>
    <script type="text/javascript" src="../../js/pos.js"></script>
    <script src="../../js/utils/datetime.js"></script>
<?php
    require "../utils/footer.php";
?>