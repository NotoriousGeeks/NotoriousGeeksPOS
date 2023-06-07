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
    <link rel="stylesheet" href="../../css/main/logs.history.css<?php echo "?".time()?>">
    <link rel="stylesheet" href="../../css/utils/navigation.css">
    <script src="../../js/server.js<?php echo "?".time()?>"></script>
    <script src="../../js/utils/error.js<?php echo "?".time()?>"></script>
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
    <?php require "../utils/navigation.php"?>
    <main class="main-content">
        
        <h2>Logs and History</h2>
        
        
        <?php 
            echo "<h3 class='table-type'>Products</h3>";
            showSalesData($conn);
            echo "<h3 class='table-type'>User</h3>";
            showLogsData($conn);
        ?>
        
    </main>
</body>
</html>