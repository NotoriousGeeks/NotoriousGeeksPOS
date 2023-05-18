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
    mysqli_close($conn);
}

if(isset($_POST['product_name'])){
    try{
        $sql = "UPDATE products SET product_quantity = product_quantity - ? WHERE product_id = ? ";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $_POST["product_quantity"], $_POST["product_id"]);
        mysqli_stmt_execute($stmt);
        date_default_timezone_set("Asia/Manila");

        $dateToday = date("Y-m-d");
        $timeToday = date("H:i:s");
        $sql = "INSERT INTO sales (`product_id`,`reference_id`, `admin_username`, `product_name`, `product_sales`, `product_quantity`, `product_tax`, `product_price`, `payment_method`, `purchase_date`,`purchase_time`) VALUES (?,?,?,?,?,?,?,?,?,?,?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt,"sssssssssss",$_POST["product_id"],$_POST["reference_id"],$_SESSION["user"],$_POST["product_name"], $_POST["product_price"], $_POST["product_quantity"], $_POST["product_tax"], $_POST["product_price_per_item"], $_POST["product_payment_method"], $dateToday, $timeToday);
        mysqli_stmt_execute($stmt);

        $p_name = $_POST["product_name"];
        $sql = "SELECT * FROM report WHERE product_name = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $p_name);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if($row = mysqli_fetch_assoc($result)){
            $sql = "UPDATE report SET `total_sales` = total_sales + ?, `total_quantity_sold` = total_quantity_sold + ?, `total_tax` = total_tax + ? WHERE `product_name` = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ssss", $_POST["product_price"], $_POST["product_quantity"], $_POST["product_quantity"], $p_name);
            mysqli_stmt_execute($stmt);
        }else{
            $sql = "INSERT INTO report (`product_name`, `product_id`, `total_sales`, `total_quantity_sold`, `total_tax`, `product_price_per_unit`, `sales_date`) VALUES (?,?,?,?,?,?,?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sssssss", $_POST["product_name"], $_POST["product_id"], $_POST["product_price"], $_POST["product_quantity"], $_POST["product_tax"], $_POST["product_price_per_item"], $dateToday);
            mysqli_stmt_execute($stmt);
            
        }
    }catch(Exception $ex){
        echo $ex;
    }

}
if(isset($_POST['need_date'])){
    try{
        if($_POST['need_date']){
            $this_day = date("Y-m-d", strtotime('sunday last week'));  
            $last_day = date("Y-m-d", strtotime('sunday this week'));  
            $sql = "SELECT * FROM sales WHERE purchase_date BETWEEN ? AND ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ss", $this_day, $last_day);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $arr = array();
            while($row = mysqli_fetch_assoc($result)){
                $dateToText = new DateTime($row["purchase_date"]);
                $dateResult = $dateToText->format("l");

                $arr[] = array("sales_id"=>$row["sales_id"],"product_id"=>$row["product_id"], "reference_id"=>$row["reference_id"], "product_name"=>$row["product_name"], "product_price"=>$row["product_price"],"product_sales"=>$row["product_sales"], "product_quantity"=>$row["product_quantity"], "product_tax"=>$row["product_tax"],"payment_method"=>$row["payment_method"], "purchase_date"=>$row["purchase_date"], "purchase_time"=>$row["purchase_time"], "day"=>$dateResult);
            }
            echo json_encode($arr);
        }
    }catch(Exception $ex){
        echo $ex;
    }
    mysqli_close($conn);
}
if(isset($_POST[''])){
    
}