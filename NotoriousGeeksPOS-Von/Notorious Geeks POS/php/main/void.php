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
    <script src="../../js/server.js<?php echo "?".time()?>"></script>
    <script src="../../js/void.js<?php echo "?".time()?>"></script>
</head>
<body>
    <div class="container">
        <div class="main">
            <!-- <form action="../include./void.inc.php"> -->
            <div>
                <?php
                    $res = getReferenceIdFromSales($conn);
                    echo "<table>";
                    echo "<tr><td>Reference ID</td><td>Date</td><td>Total Price</td><td>Product Name</td></tr>";                    
                    echo "<tr>";
                    foreach($res as $k){
                        foreach($k as $key => $value){
                            if($key == "reference-id"){
                                
                                echo "<div><td><label><input type='radio' name='reference-id' value='$value'>$value</label></td></div>";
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
            <div>
                <h2>Admin authorization</h2>
                <input type="text" name="username" placeholder="Admin Name"><br>
                <input type="password" name="password" placeholder="Password">
            </div>
            <div>
                <button onclick="voidAnItem()">Void Reference ID</button>
            </div>
            <!-- </form> -->
        </div>
    </div>
</body>
</html>