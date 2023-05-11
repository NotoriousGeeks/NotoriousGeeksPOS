<?php 
  session_start();
  require_once "../utils/session.validator.php";
  require_once "../include/functions.inc.php";
  ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
    <link rel="stylesheet" href="../../css/main/dashboard.css">
    <script src="../../js/server.js"></script>
</head>
<body>
    <nav class="top-navbar">
        <div class="left-logo">
            <p class="left-logo-name">KOPI COLD BREW PRODUCTS</p>
        </div>
        <div class="right-content">
            <div class="right-search">
                <input type="text" class="right-search-input" value="Search" onclick="this.value = ''">
            </div>
            <div class="right-user-button-container">
                <button>
                    ADD PIC
                    <img src="" alt="">
                </button>
            </div>
        </div>
    </nav>
    <section class="sidebar">
        <div class="nav-sidebar-button-container">
            <ul>
                <li><a href="">DASHBOARD</a></li>
                <li><a href="">INVENTORY</a></li>
                <li><a href="">POS</a></li>
                <li><a href="">SETTINGS</a></li>
                <li><a href="">LOG OUT</a></li>
            </ul>
        </div>
    </section>
    <main class="main-content"> 
        <div class="main-top-content">
            <div class="main-title-top-content">
                <h2>Dashboard</h2>
            </div>
            <div class="main-drop-down-container">
                <select name="" id="" class="main-drop-down-input">
                    <option value="">May 11, 2023</option>
                    <option value="">asd</option>
                    <option value="">asd</option>
                    <option value="">asd</option>
                    <option value="">asd</option>
                </select>
            </div>
        </div>
        <div class="main-revenue-item-sold">
            <div class="revenue-item-sold-container">
                <div class="revenue-container">
                    <div class="spacer"></div><!-- MIGHT REPLACE WITH IMAGE LATER -->
                    <div class="revenue-text">
                        <p class="revenue">Revenue</p>
                        <p class="amount">Php 13,000</p>
                    </div>
                </div>
                <div class="item-sold-container">
                    <div class="spacer"></div><!-- MIGHT REPLACE WITH IMAGE LATER -->
                    <div class="revenue-text">
                        <p class="item-sold">Item Sold</p>
                        <p class="amount">89</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="main-reports-container">
            <div class="main-reports">
                <div class="main-top-sales">
                    <div class="main-sales-header">
                        <h2>Top Sales</h2>
                        <a href="">See All</a>
                    </div>
                    <div class="main-top-sales-container">
                        <div class="main-top-sales-product-solo-container">
                            <div class="main-top-sales-product-image">image</div>
                            <div class="main-top-sales-product-information">
                                <p class="main-top-sales-product-name">Spanish Latte</p>
                                <p class="main-top-sales-product-sold-container">Item Sold<span class="main-top-sales-product-sold">56</span></p>
                            </div>
                        </div>
                        <div class="main-top-sales-product-solo-container">
                            <div class="main-top-sales-product-image">image</div>
                            <div class="main-top-sales-product-information">
                                <p class="main-top-sales-product-name">Spanish Latte</p>
                                <p class="main-top-sales-product-sold-container">Item Sold<span class="main-top-sales-product-sold">56</span></p>
                            </div>
                        </div>
                        <div class="main-top-sales-product-solo-container">
                            <div class="main-top-sales-product-image">image</div>
                            <div class="main-top-sales-product-information">
                                <p class="main-top-sales-product-name">Spanish Latte</p>
                                <p class="main-top-sales-product-sold-container">Item Sold<span class="main-top-sales-product-sold">56</span></p>
                            </div>
                        </div>
                        <div class="main-top-sales-product-solo-container">
                            <div class="main-top-sales-product-image">image</div>
                            <div class="main-top-sales-product-information">
                                <p class="main-top-sales-product-name">Spanish Latte</p>
                                <p class="main-top-sales-product-sold-container">Item Sold<span class="main-top-sales-product-sold">56</span></p>
                            </div>
                        </div>
                        <div class="main-top-sales-product-solo-container">
                            <div class="main-top-sales-product-image">image</div>
                            <div class="main-top-sales-product-information">
                                <p class="main-top-sales-product-name">Spanish Latte</p>
                                <p class="main-top-sales-product-sold-container">Item Sold<span class="main-top-sales-product-sold">56</span></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="main-total-sales">
                    <div class="main-total-sales-header">
                        <h2>Total Sales</h2>
                        <select name="" id="" class="main-drop-down-input">
                            <option value="">May 11, 2023</option>
                            <option value="">asd</option>
                            <option value="">asd</option>
                            <option value="">asd</option>
                            <option value="">asd</option>
                        </select>
                    </div>
                    <div class="main-total-sales-chart">
                        <canvas id="myChart" style="width:100%;max-width:600px;"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script src="../../js/charts.js"></script>
</body>
</html>