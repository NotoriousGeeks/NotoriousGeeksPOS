<?php 
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
  require_once "../utils/session.validator.php";
  require_once "../include/functions.inc.php";
  ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="../../img/homepage/logo.jpg">
    <title>Kopi Cold Brew</title>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
    <link rel="stylesheet" href="../../css/main/dashboard.css<?php echo "?".time()?>">
    <script src="../../js/utils/error.js<?php echo "?".time()?>"></script>
    
    <script src="../../js/server.js<?php echo "?".time()?>"></script>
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
            require "../utils/navigation.php";
        }else{
            require "../utils/cashier.navigation.php";
        }
    ?>
    <main class="main-content"> 
        <div class="main-top-content">
            <div class="main-title-top-content">
                <h2>Dashboard</h2>
            </div>
        </div>
        <div class="main-revenue-item-sold">
            <div class="revenue-item-sold-container">
                <div class="revenue-container">
                    <div class="spacer"></div><!-- MIGHT REPLACE WITH IMAGE LATER -->
                    <div class="revenue-text">
                        <p class="revenue">Daily Revenue</p>
                        <p class="amount">Php <?php totalSalesFromAllProducts($conn)?></p>
                    </div>
                </div>
                <div class="item-sold-container">
                    <div class="spacer"></div><!-- MIGHT REPLACE WITH IMAGE LATER -->
                    <div class="revenue-text">
                        <p class="item-sold">Daily Item Sold</p>
                        <p class="amount"><?php totalQuantitySold($conn)?></p>
                    </div>
                </div>
                <!-- <div class="total-revenue-container">
                    <div class="spacer"></div>MIGHT REPLACE WITH IMAGE LATER
                    <div class="revenue-text">
                        <p class="revenue">Total Revenue</p>
                        <p class="amount"><?php //totalSalesFromAllProducts($conn)?></p>
                    </div>
                </div> -->
            </div>
        </div>
        <div class="main-reports-container">
            <div class="main-reports">
                <div class="main-top-sales">
                    <div class="main-sales-header">
                        <h2>Top Sales</h2>
                        <a href="" class="main-top-sales-link">See All</a>
                    </div>
                    <div class="main-top-sales-container">                    
                    <?php topSalesDisplay($conn)?>
                    </div>
                </div>
                <div class="main-total-sales">
                    <div class="main-total-sales-header">
                        <h2>Total Sales</h2>
                        <select onchange="changeContent()" class="main-drop-down-input" id="total-sales-drop-down">
                            <option value="week" selected>Week</option>
                            
                        </select>
                    </div>
                    <div class="main-total-sales-chart">
                        <canvas id="myChart" style="width:100%;max-width:600px;"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
    </main>
    <script src="../../js/dashboard.js<?php echo "?".time()?>"></script>
    <script src="../../js/charts.js<?php echo "?".time()?>"></script>
</body>
</html>