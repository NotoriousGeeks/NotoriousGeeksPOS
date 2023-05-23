<?php
    require "db.inc.php";
    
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
        // mysqli_close($conn);
    }

    # PRODUCT MANAGEMENT
    function getProductData($conn){
        $sql = "SELECT * FROM products";
        $result = mysqli_query($conn, $sql);
        $ret = array();
        while($row = mysqli_fetch_assoc($result)){
            $ret[] = array("id"=>$row["product_id"], "name"=>$row["product_name"], "price"=>$row["product_price"],"quantity"=>$row["product_quantity"], "category"=>$row["product_category"]);
        }
        // mysqli_close($conn);
        return $ret;
    }
    function selectBuilder($conn, $forWhat){
        $values = getProductData($conn);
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
        // mysqli_close($GLOBALS['con']);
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
        // mysqli_close($conn);
    }
    function addProduct($conn, $id, $name, $quantity, $price, $category){
        try{
            $sql = "INSERT INTO products (`product_id`, `admin_username`, `product_name`, `product_quantity`, `product_price`, `product_category`) VALUES (?,?,?,?,?,?);";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ssssss", $id, $_SESSION["user"], $name, $quantity, $price, $category);
            mysqli_stmt_execute($stmt);
            // mysqli_close($conn);
            return true;
        }catch(Exception $ex){
            header("location: ../main/product.management.php?error=idexist");
            
            // mysqli_close($conn);
            return false;
        }
    }

    function editProduct($conn, $id, $name, $quantity, $price, $category, $oldname){
        try{
            $sql = "UPDATE products SET`product_id`=?, `admin_username`=?, `product_name`=?, `product_quantity`=?, `product_price`=?, `product_category`=? WHERE `product_name`=?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sssssss", $id, $_SESSION["user"], $name, $quantity, $price, $category, $oldname);
            mysqli_stmt_execute($stmt);
            // mysqli_close($conn);
            return true;
        }catch(Exception $ex){
            echo $ex;
            // mysqli_close($conn);
            return false;
        }
    }
    function deleteProduct($conn, $id, $name){
        try{
            $sql = "DELETE FROM products WHERE `product_id`=? AND `product_name`=?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ss", $id,$name);
            mysqli_stmt_execute($stmt);
            // mysqli_close($conn);
            return true;
        }catch(Exception $ex){
            echo $ex;
            // mysqli_close($conn);
            return false;
        }
    }
    function topSalesDisplay($conn){
        try{
            $sql_select = "SELECT product_name FROM report ORDER BY `total_quantity_sold` DESC";
            $res = mysqli_query($conn, $sql_select);
            while($ro = mysqli_fetch_assoc($res)){
                $name = $ro["product_name"];
                $sql = "SELECT * FROM report WHERE `product_name`=?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "s",$name);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                $resArray;
                
                $isTrue = false;
                while($row = mysqli_fetch_assoc($result)){
                    $product_name = $row["product_name"];
                    $product_quantity = $row["total_quantity_sold"];
                    $resArray = array($product_name, $product_quantity);
                    $isTrue = true;
                }
                if(!mysqli_fetch_assoc($result) && $isTrue){
                    echo '<div class="main-top-sales-product-solo-container">';
                    echo '   <div class="main-top-sales-product-image"><img src="../../img/dashboard/sample.jpg" alt=""></div>';
                    echo '    <div class="main-top-sales-product-information">';
                    echo "       <p class='main-top-sales-product-name'>$resArray[0]</p>";
                    echo "        <p class='main-top-sales-product-sold-container'>Item Sold <span class='main-top-sales-product-sold'>$resArray[1]</span></p>";
                    echo '   </div>';
                    echo '</div>'; 
                }
            }
        }catch(Exception $ex){
            echo $ex;
        }
    }
    function totalSalesFromAllProducts($conn){
        try{
            $sql = "SELECT `total_sales` FROM report";
            $result = mysqli_query($conn, $sql);
            $resArray= 0;
            while($row = mysqli_fetch_assoc($result)){
                $resArray += $row["total_sales"];
            }
            echo number_format($resArray, 2, '.', ',');
        }catch(Exception $ex){
            echo $ex;
        }
    }
    function totalQuantitySold($conn){
        try{
            $sql = "SELECT `total_quantity_sold` FROM report";
            $result = mysqli_query($conn, $sql);
            $resArray= 0;
            while($row = mysqli_fetch_assoc($result)){
                $resArray += $row["total_quantity_sold"];
            }
            echo $resArray;
        }catch(Exception $ex){
            echo $ex;
        }
    }
?>
