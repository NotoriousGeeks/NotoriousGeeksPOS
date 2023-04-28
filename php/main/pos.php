<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="../functions/pos.inc.php" method="post">
        POS <br>
    <label for="name">Product</label><br>
        <select name="name">
            <?php
                require_once "../functions/db.inc.php";
                require_once "../functions/functions.inc.php";
                foreach (getDataOption($conn) as $key) {
                    echo "<option value='$key'>$key</option>";
                }
            ?>
        </select><br>
        <input type="number" placeholder="Quantity"><br>
        <input type="button" name="addtoreceipt" value="Add">
        <input type="submit" name="submit" value="Pay">
    </form>
    
    <a href="overview.php">Overview</a>
    <a href="product.management.php">Manage Products</a>
</body>
</html>