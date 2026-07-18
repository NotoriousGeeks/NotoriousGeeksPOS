<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
        if($_SESSION['user'] == ''){
            header("location: login.php?error=accessdenied");
            exit();
        }          
    }
    require "includes/functions.inc.php";
    require "includes/db.inc.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="img/homepage/logo.jpg">
    <title>Kopi Cold Brew</title>
    <link rel="stylesheet" href="css/utils/error.css<?php echo "?".time()?>">
    <link rel="stylesheet" href="css/utils/navigation.css<?php echo "?".time()?>">
    <link rel="stylesheet" href="css/main/pos.css<?php echo "?".time()?>">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="js/server.js<?php echo "?".time()?>"></script>
    <script src="js/utils/error.js<?php echo "?".time()?>"></script>
</head>
<body>
    <nav class="top-navbar">
        <div class="left-logo">
            <p class="left-logo-name">KOPI COLD BREW PRODUCTS</p>
        </div>
        <div class="right-content">
            <div class="right-user-button-container"></div>
        </div>
    </nav>
    <?php 
        if($_SESSION["admin_type"] == "super"){
            require "utils/navigation.php";
        }else{
            require "utils/cashier.navigation.php";
        }
    ?>
    
    <div class="main-content">
        <div class="main-display">

            <div class="time_setter">Day, YYYY/DD/MM HH/MM/SS</div>
            <div class="category-buttons">
                <button class="sandwich-item" onclick="getDataBasedOnCategoryButton(this)" value="All">All</button>
                <button class="sandwich-item" onclick="getDataBasedOnCategoryButton(this)" value="Sandwich">Sandwich</button>
                <button class="coldbrew-item" onclick="getDataBasedOnCategoryButton(this)" value="Cold Brew">Cold Brew</button>
                <button class="sodaseries-item" onclick="getDataBasedOnCategoryButton(this)" value="Soda Series">Soda Series</button>
                <button class="blended-item" onclick="getDataBasedOnCategoryButton(this)" value="Blended">Blended</button>
                <button class="addons-item" onclick="getDataBasedOnCategoryButton(this)" value="Add Ons">Add Ons</button>
                <button class="milkyseries-item" onclick="getDataBasedOnCategoryButton(this)" value="Milky Series">Milky Series</button>
                <button class="milktea-item" onclick="getDataBasedOnCategoryButton(this)" value="Milktea">Milktea</button>
                <button class="pastries-item" onclick="getDataBasedOnCategoryButton(this)" value="Pastries">Pastries</button>
            </div>
            <div class="container_pos">
                <?php 
                    foreach(getProductData($conn) as $key => $value){
                        $product_id = $value["id"];
                        $product_name = $value["name"];
                        $product_category = $value["category"];
                        $product_price = $value["price"];
                        $product_quantity = $value["quantity"];
                        $product_image = $value["image"];
                        $processed = strtolower(str_replace(' ', '',$product_category));
                        
                        echo    "<div class='wrapper' data-id='$product_id' onclick='display(this)'>
                                <div class='background-div-per-item $processed-item'></div>
                                <div class='wrapper-img-container'><img class='wrapper-img' src='img/uploaded/$product_image'></div>
                                <div>
                                <div class='pos_top_menu'>
                                <h4>$product_name</h4>
                                <h4>$product_category</h4>
                                </div><div class='pos_middle_menu'>
                                <h4>Price: $product_price</h4>
                                </div><div class='pos_bottom_menu'>
                                <h4>Quantity: </h4><h4 id='pos_product_quantity$product_id'>$product_quantity</h4>
                                </div></div></div>";
                    }
                ?>
            </div>
        </div>
        <div class="form-pos">
                
                <div class="receipt-info">
                    <h3>KOPI COLD BREW</h3>
                    <p class="address">393 G. De Borja St. Pateros, Philippines</p>
                    <p class="reference">Reference ID:</p>
                </div>
                
                <div class="display">
                    
                </div>
                <div class="receipt-bottom">
                    <div class="receipt-cash-input-wrapper">
                        <label for="receipt-cash-input">Cash received (Php):</label>
                        <input type="number" id="receipt-cash-input" min="0" step="any" placeholder="0.00">
                    </div>
                    <hr>
                    <p>Total: Php </p><p class="receipt-total">0</p><br>
                    <div class="money-change-div">
                        <p>Money: Php <span class="receipt-money">0</span></p>
                        <p>Change: Php <span class="receipt-change">0</span></p>
                    </div>
                </div>
                
                <div class="receipt-bottom-buttons">
                    <input type="button" onclick="submitReceipt(this)" value="Complete Order">
                    <input type="button" onclick="window.location.href='void.php'" value="Void">
                    <!-- <input type="button" onclick="window.print()" value="Print"> -->
                </div>
                
            
        </div>
    </div>
    <script type="text/javascript" src="js/pos.js<?php echo "?".time()?>"></script>
    <script src="js/utils/datetime.js"></script>

    <!-- Checkout Confirmation Modal -->
    <div id="checkout-modal" class="checkout-modal-overlay" style="display:none;">
        <div class="checkout-modal-box">
            <div class="checkout-modal-header">
                <svg viewBox="0 0 24 24" width="28" height="28"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                <h2>Confirm Transaction</h2>
            </div>
            <p class="checkout-modal-subtitle">Please verify the details before finalizing.</p>
            <div class="checkout-modal-details">
                <div class="checkout-modal-row">
                    <span>Total Due</span>
                    <span id="modal-total">Php 0.00</span>
                </div>
                <div class="checkout-modal-row">
                    <span>Cash Received</span>
                    <span id="modal-cash">Php 0.00</span>
                </div>
                <div class="checkout-modal-row checkout-modal-change">
                    <span>Change</span>
                    <span id="modal-change">Php 0.00</span>
                </div>
            </div>
            <div class="checkout-modal-actions">
                <button id="modal-cancel-btn" onclick="cancelTransaction()">← Go Back &amp; Edit</button>
                <button id="modal-confirm-btn" onclick="confirmTransaction()">Confirm &amp; Print</button>
            </div>
        </div>
    </div>
<?php
    require "utils/footer.php";
?>