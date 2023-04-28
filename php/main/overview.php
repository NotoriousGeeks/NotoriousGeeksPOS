<?php
    if(isset($_GET["login"])){
        if(!$_GET["login"] == "successful"){
            header("location: login.php?error=wronglogin");
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notorious Geeks</title>
</head>
<body>
    overview<br><br>
    1.
    <table>
        <tr>
            <td>Product</td>
            <td>Quantity on hand</td>
            <td>Sales</td>
            <td>Daily goal</td>
        </tr>
    <?php
        require_once "../functions/functions.inc.php";
        require_once "../functions/db.inc.php";

        $sql = "SELECT * FROM products";
        $result = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_assoc($result)){
            $name = $row["name"];
            $quantity = $row["quantity"];
            $sold = $row["sold"];
            $dailygoal = $row["dailygoal"];
            echo "<tr><td>$name</td><td>$quantity</td><td>$sold</td><td>$dailygoal</td></tr>";
        }
    ?>
    </table>
    <a href="product.management.php">Manage Products</a>
    <a href="pos.php">Point-of-Sales</a>
</body>
</html>