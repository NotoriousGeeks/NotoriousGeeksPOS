<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    product management<br><br>
    3.
    Add
    <form action="../functions/product.management.inc.php" method="post">
        <input type="text" name="name" placeholder="Product Name" required><br>
        <input type="number" name="quantity" placeholder="Quantity" required><br>
        <input type="number" name="price" placeholder="Price" required><br>
        <input type="number" name="sold" placeholder="Product Sold" required><br>
        <input type="number" name="available" placeholder="Available Product" required><br>
        <input type="number" name="dailygoal" placeholder="Daily Goal" required><br>
        <textarea name="description" cols="30" rows="10" placeholder="Brief Description 200 char max including white space (Optional)"></textarea><br>
        <input type="submit" name="add" value="Add">
    </form>
    Edit
    <form action="../functions/product.management.inc.php" method="post">
        <input type="text" name="name" placeholder="Product Name" required><br>
        <label for="oldname">Old Name</label><br>
        <select name="oldname">
            <?php
                require_once "../functions/db.inc.php";
                require_once "../functions/functions.inc.php";
                foreach (getDataOption($conn) as $key) {
                    echo "<option value='$key'>$key</option>";
                }
            ?>
        </select><br>
        <input type="number" name="quantity" placeholder="Quantity" required><br>
        <input type="number" name="price" placeholder="Price" required><br>
        <input type="number" name="sold" placeholder="Product Sold" required><br>
        <input type="number" name="available" placeholder="Available Product" required><br>
        <input type="number" name="dailygoal" placeholder="Daily Goal" required><br>
        <textarea name="description" cols="30" rows="10" placeholder="Brief Description 200 char max including white space (Optional)"></textarea><br>
        <input type="submit" name="edit" value="Edit">
    </form>
    remove
    <form action="../functions/product.management.inc.php" method="post">
    <label for="name">Name</label><br>
        <select name="name">
            <?php
                require_once "../functions/db.inc.php";
                require_once "../functions/functions.inc.php";
                foreach (getDataOption($conn) as $key) {
                    echo "<option value='$key'>$key</option>";
                }
            ?>
        </select><br>
        <input type="submit" name="remove" value="Remove">

    </form>
    <a href="overview.php">Overview</a>
    <a href="pos.php">Point-of-Sales</a>
</body>
</html>