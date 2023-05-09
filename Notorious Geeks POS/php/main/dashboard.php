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
    <title>Dashboard</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="stylesheet" href="../../css/main/dashboard.css">
    <script src="../node_modules/jquery/dist/jquery.min.js"></script>
    <script src="../../js/logout.js"></script>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript" src="../../js/charts.js"></script>
</head>
<body>
    <?php include_once "../utils/error.php";?>
    <div id="chart_div" class="chart"></div>
    <button onclick="window.location.href = 'logout.php'">Log Out</button>
    <button onclick="window.location.href = 'product.management.php'">Manage Products</button>
      <?php 
      if(is_array($_GET)){
        echo json_encode($_GET);  
        foreach ($_GET as $key => $value) {
          echo $key . ": " . $value . "<br>";
        }
      }else{
        echo $_GET;
      }
      ?>
</body>
</html>