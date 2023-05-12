<?php
    require_once "db.inc.php";
    $GLOBALS["con"] = $conn;
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    # LOGIN
    function accountValidation($conn, $name, $password){
        $sql = "SELECT * FROM admin WHERE admin_username = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $name);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if(mysqli_num_rows($result) == 0){
            return false;
        }else{
            $content = mysqli_fetch_assoc($result);
            $pass = $content["password"];
            if($pass == $password){
                return true;
            }
        }
        
    }

    # PRODUCT MANAGEMENT
    function getProductData($conn){
        $sql = "SELECT * FROM products";
        $result = mysqli_query($conn, $sql);
        $ret = array();
        while($row = mysqli_fetch_assoc($result)){
            $ret[] = array("id"=>$row["product_id"], "name"=>$row["product_name"], "price"=>$row["product_price"],"quantity"=>$row["product_quantity"], "category"=>$row["product_category"]);
        }
        return $ret;
    }
    function selectBuilder($forWhat){
        $values = getProductData($GLOBALS["con"]);
        $result = "";
        switch ($forWhat) {
            case 'id':
                foreach ($values as $key => $value) {
                    $result .= "<option value='".$value["id"]."'>".$value["id"]."</option>";
                }
                break;
            case 'name':
                foreach ($values as $key => $value) {
                    $result .= "<option value='".$value["name"]."'>".$value["name"]."</option>";
                    }
                
                break;
            case 'price':
                foreach ($values as $key => $value) {
                    $result .= "<option value='".$value["price"]."'>".$value["price"]."</option>";
                    }
                
                break;
            case 'quantity':
                foreach ($values as $key => $value) {
                    $result .= "<option value='".$value["quantity"]."'>".$value["quantity"]."</option>";
                    }
                
                break;
        }
        return $result;
    }
    function showData($conn){
        $sql = "SELECT * FROM products";
        $result = mysqli_query($conn, $sql);
        echo "<table border='1px'>";
        echo "<tr><td>ID</td><td>Name</td><td>Quantity</td><td>Price</td><td>Category</td></tr>";
        while($row = mysqli_fetch_assoc($result)){
            echo "<tr><td>".$row['product_id']."</td><td>".$row['product_name']."</td><td>".$row['product_quantity']."</td><td>".$row['product_price']."</td><td>".$row['product_category']."</td></tr>";
        }
        echo "</table>";
    }
    function addProduct($conn, $id, $name, $quantity, $price, $category){
        try{
            $sql = "INSERT INTO products (`product_id`, `admin_username`, `product_name`, `product_quantity`, `product_price`, `product_category`) VALUES (?,?,?,?,?,?);";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ssssss", $id, $_SESSION["user"], $name, $quantity, $price, $category);
            mysqli_stmt_execute($stmt);
            return true;
        }catch(Exception $ex){
            header("location: ../main/product.management.php?error=idexist");
            return false;
        }
    }

    function editProduct($conn, $id, $name, $quantity, $price, $category, $oldname){
        try{
            $sql = "UPDATE products SET`product_id`=?, `admin_username`=?, `product_name`=?, `product_quantity`=?, `product_price`=?, `product_category`=? WHERE `product_name`=?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sssssss", $id, $_SESSION["user"], $name, $quantity, $price, $category, $oldname);
            mysqli_stmt_execute($stmt);
            return true;
        }catch(Exception $ex){
            echo $ex;
            return false;
        }
    }
    function deleteProduct($conn, $id, $name){
        try{
            $sql = "DELETE FROM products WHERE `product_id`=? AND `product_name`=?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ss", $id,$name);
            mysqli_stmt_execute($stmt);
            return true;
        }catch(Exception $ex){
            echo $ex;
            return false;
        }
    }
    function topSalesDisplay($conn){
        try{
            $sql = "SELECT * FROM products";
            $result = mysqli_query($conn, $sql);
            echo "<table border='1px'>";
            echo "<tr><td>ID</td><td>Name</td><td>Quantity</td><td>Price</td><td>Category</td></tr>";
            while($row = mysqli_fetch_assoc($result)){
                echo "<tr><td>".$row['product_id']."</td><td>".$row['product_name']."</td><td>".$row['product_quantity']."</td><td>".$row['product_price']."</td><td>".$row['product_category']."</td></tr>";
            }
        echo "</table>";
        // <div class="main-top-sales-product-solo-container">
        //     <div class="main-top-sales-product-image"><img src="../../img/dashboard/sample.jpg" alt=""></div>
        //     <div class="main-top-sales-product-information">
        //         <p class="main-top-sales-product-name">Spanish Latte</p>
        //         <p class="main-top-sales-product-sold-container">Item Sold <span class="main-top-sales-product-sold">56</span></p>
        //     </div>
        // </div>
        }catch(Exception $ex){

        }
    }
?>