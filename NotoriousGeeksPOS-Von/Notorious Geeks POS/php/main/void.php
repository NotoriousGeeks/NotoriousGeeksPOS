<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
        if($_SESSION['user'] == ''){
            header("location: login.php?error=accessdenied");
        }          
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
    <link rel="stylesheet" href="../../css/utils/error.css<?php echo "?".time()?>">
    <link rel="stylesheet" href="../../css/main/void.css<?php echo "?".time()?>">
    <script src="../../js/server.js<?php echo "?".time()?>"></script>
    <script src="../../js/void.js<?php echo "?".time()?>"></script>
    <script src="../../js/utils/error.js<?php echo "?".time()?>"></script>
</head>
<body>
    <div class="error"><?php include "../utils/error.php"?></div>
    <div class="container">
        <div class="main">
        <button onclick="window.location.href = 'dashboard.php'" class="back-button">Back</button>
            
            <div class="void-potential-list">
                <?php
                    $res = getReferenceIdFromSales($conn);
                    echo "<table>";
                    echo "<tr><td>Reference ID</td><td>Date</td><td>Total Price</td><td>Product Name</td></tr>";                    
                    echo "<tr>";
                    foreach($res as $k){
                        foreach($k as $key => $value){
                            if($key == "reference-id"){
                                
                                echo "<div><td><label><input type='radio' name='reference-id' onclick='editRadioValue(this)' value='$value'>$value</label></td></div>";
                            }else{
                                
                                echo "<td>";
                                echo $value;
                                echo "</td>";
                            }
                        }
                        echo "</tr>";
                    }
                    echo "</table>";
                ?>
            </div>
            <div class="admin-authorization-div">
                <h2>Admin authorization</h2>
                <input type="text" name="username" placeholder="Admin Name" required><br>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <div class="admin-authorization-button-div">
                <button onclick="voidAnItem()">Void Reference ID</button>
            </div>
            
        </div>
    </div>
</body>
</html>