<?php
require "db.inc.php";
require "functions.inc.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if(isset($_POST['id'])){
    $sql = "SELECT * FROM products WHERE product_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $_POST["id"]);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while($row = mysqli_fetch_assoc($result)){
        echo json_encode(array("id"=>$row["product_id"], "name"=>$row["product_name"], "price"=>$row["product_price"],"quantity"=>$row["product_quantity"], "category"=>$row["product_category"]));
    }
}

if(isset($_POST['product_name'])){
    $sql = "UPDATE products SET product_quantity = product_quantity - ? WHERE product_id = ? ";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $_POST["product_quantity"], $_POST["product_id"]);
    mysqli_stmt_execute($stmt);
    date_default_timezone_set("Asia/Manila");

    $dateToday = date("Y-m-d H:i:s");
    $sql = "INSERT INTO sales (`product_id`,`reference_id`, `admin_username`, `product_name`, `product_sales`, `product_quantity`, `product_tax`, `product_price`, `payment_method`, `purchase_date`) VALUES (?,?,?,?,?,?,?,?,?,?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt,"ssssssssss",$_POST["product_id"],$_POST["reference_id"],$_SESSION["user"],$_POST["product_name"], $_POST["product_price"], $_POST["product_quantity"], $_POST["product_tax"], $_POST["product_price_per_item"], $_POST["product_payment_method"], $dateToday);
    mysqli_stmt_execute($stmt);
    echo "name";
}

