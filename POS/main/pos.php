<?php
    include_once "../utils/header.php";
?>

    <form action="../functions/pos.inc.php" method="post">
        POS 
        <br>
        <label for="name">Product</label><br>
        <select name="name" id="item">
            <?php
                require_once "../functions/db.inc.php";
                require_once "../functions/functions.inc.php";
                foreach (getDataOption($conn) as $key) {
                    echo "<option value='$key'>$key</option>";
                }
            ?>
        </select><br>
        <input type="number" placeholder="Quantity" id="quantity" required><br>

        <input type="button" id="add" name="add" value="Add">
        <input type="submit" name="submit" value="Pay">
    </form>
    <table id="display">
        <tr>
            <td>Item</td>
            <td>Quantity</td>
            <td>Price</td>
        </tr>
    </table>
    <?php
        require_once "../functions/functions.inc.php";
        require_once "../functions/db.inc.php";

        $sql = "SELECT * FROM products";
        $result = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_assoc($result)){
            $name = $row["name"];
            $quantity = $row["quantity"];
            $price = $row["price"];
            echo "<span class='invi' style='display:none; visibility:hidden;'>$name:$price:$quantity</span><br>";
        }
    ?>
    <a href="overview.php">Overview</a>
    <a href="product.management.php">Manage Products</a>
    <a href="purchase.history.php">Purchase History</a>
    <script src="../js/pos.js"></script>
<?php
    include_once "../utils/footer.php";
?>