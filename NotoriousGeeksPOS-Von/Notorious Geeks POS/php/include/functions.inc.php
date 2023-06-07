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
            $admin_type = $content["admin_type"];
            if($pass == $password && $admin_type == "super"){
                $_SESSION['admin_type'] = "super";
                date_default_timezone_set("Asia/Manila");
                $timeToday = date("H:i:s");
                $_SESSION["timein"] = $timeToday;
                return true;
            }
            if($pass == $password || password_verify($password, $pass) && $admin_type == "regular"){
                $_SESSION['admin_type'] = "regular";
                date_default_timezone_set("Asia/Manila");
                $timeToday = date("H:i:s");
                $_SESSION["timein"] = $timeToday;
                return true;
            }
        }
        // mysqli_close($conn);
    }
    function userLogs($conn, $name){
        date_default_timezone_set("Asia/Manila");
        $timeToday = date("H:i:s");
        $dateToday = date("Y-m-d");

        $sql = "INSERT INTO logs (`admin_username`, `time_in`, `time_out`, `date`, `time`) VALUES (?,?,?,?,?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt,"sssss",$name, $_SESSION['timein'],$timeToday,$dateToday,$timeToday);
        mysqli_stmt_execute($stmt);
        
    }
    # PRODUCT MANAGEMENT
    function getProductData($conn){
        $sql = "SELECT * FROM products ORDER BY product_quantity ASC";
        $result = mysqli_query($conn, $sql);
        $ret = array();
        while($row = mysqli_fetch_assoc($result)){
            $ret[] = array("id"=>$row["product_id"], "name"=>$row["product_name"], "price"=>$row["product_price"],"quantity"=>$row["product_quantity"], "category"=>$row["product_category"], "image" => $row["image_url"]);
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
    function addProduct($conn, $id, $name, $quantity, $price, $category, $img){
        
        try{
            $sql = "INSERT INTO products (`product_id`, `admin_username`, `product_name`, `product_quantity`, `product_price`, `product_category`, `image_url`) VALUES (?,?,?,?,?,?,?);";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sssssss", $id, $_SESSION["user"], $name, $quantity, $price, $category, $img);
            mysqli_stmt_execute($stmt);
            // mysqli_close($conn);
            return true;
        }catch(Exception $ex){
            // echo $ex;
            header("location: ../main/product.management.php?error=idexist");
            
            // mysqli_close($conn);
            return false;
        }
    }

    function editProduct($conn, $id, $name, $quantity, $price, $category, $oldname, $img){
        try{
            $sql = "UPDATE products SET`product_id`=?, `admin_username`=?, `product_name`=?, `product_quantity`=?, `product_price`=?, `product_category`=?, `image_url`=? WHERE `product_name`=?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ssssssss", $id, $_SESSION["user"], $name, $quantity, $price, $category, $img, $oldname);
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
            $sql_select = "SELECT product_name FROM report WHERE total_quantity_sold > 0 ORDER BY `total_quantity_sold` DESC";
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
            $sql = "SELECT total_sales FROM report";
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
            $sql = "SELECT total_quantity_sold FROM report";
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

    function getReferenceIdFromSales($conn){
        $sql = "SELECT reference_id, purchase_date, product_sales, product_name FROM sales WHERE void = 0";
        $result = mysqli_query($conn, $sql);
        $res = array();
        while($row = mysqli_fetch_assoc($result)){
           
            if(count($res) > 0){
                $exist = false;
                foreach($res as $k){
                    foreach($k as $key => $value){
                        if($row["reference_id"] == $value){
                            $exist = true;
                        }
                    }
                }
                if(!$exist){
                    $res[] = array("reference-id"=>$row["reference_id"], "purchase-date"=>$row["purchase_date"], "purchase-sales"=>$row["product_sales"], "product-name"=>$row["product_name"]);
                }
            }else{
                $res[] = array("reference-id"=>$row["reference_id"], "purchase-date"=>$row["purchase_date"], "purchase-sales"=>$row["product_sales"], "product-name"=>$row["product_name"]);
            }
            
        }
        return $res;
    }

    function voidItems($conn, $referenceid){
        try{
            $sql = "SELECT * FROM sales WHERE reference_id = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "s", $referenceid);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            while($row = mysqli_fetch_assoc($result)){
                $sequel = "UPDATE report SET total_sales = total_sales - ?, total_quantity_sold = ? WHERE product_id = ?";
                $stmt = mysqli_prepare($conn, $sequel);
                mysqli_stmt_bind_param($stmt, "sss",$row["product_sales"], $row["product_quantity"], $row["product_id"]);
                mysqli_stmt_execute($stmt);

                $sequel = "UPDATE products SET product_quantity = product_quantity + ? WHERE product_id = ?";
                $stmt = mysqli_prepare($conn, $sequel);
                mysqli_stmt_bind_param($stmt, "ss",$row["product_quantity"], $row["product_id"]);
                mysqli_stmt_execute($stmt);
            }
            $sql = "UPDATE sales SET void = 1 WHERE reference_id = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "s", $referenceid);
            mysqli_stmt_execute($stmt);
        }catch(Exception $ex){
            echo $ex;
        }
    }

    function createAccount($conn, $username, $password){
        try{
            $sql = "SELECT * FROM admin WHERE admin_type = 'regular'";
            $result = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($result)){
                if($row['admin_username'] == $username){
                    header("location: ../main/employee.management.php?error=accountalreadyexist");
                }
            }

            $sql = "INSERT INTO admin (`admin_username`, `password`, `admin_type`) VALUES (?,?,'regular')";
            $stmt = mysqli_prepare($conn, $sql);
            $pass =  password_hash($password, PASSWORD_DEFAULT);
            mysqli_stmt_bind_param($stmt, "ss", $username, $pass);
            mysqli_stmt_execute($stmt);
            return true;
        }catch(Exception $ex){
            echo $ex;
            return $ex;
        }
    }
    function recoverAccount($conn, $username, $password){
        try{
            $sql = "UPDATE admin SET password = ? WHERE admin_username = ? AND admin_type = 'regular'";
            $stmt = mysqli_prepare($conn, $sql);
            $pass =  password_hash($password, PASSWORD_DEFAULT);
            mysqli_stmt_bind_param($stmt, "ss", $pass, $username);
            mysqli_stmt_execute($stmt);
            return true;
        }catch(Exception $ex){
            echo $ex;
            return $ex;
        }
    }
    function showSalesData($conn){
        $sql = "SELECT * FROM sales";
        $result = mysqli_query($conn, $sql);
        echo "<table class='main-table'>";
        echo "<tr class='head'><td>ID</td><td>Reference ID</td><td>Personel</td><td>Name</td><td>Sales</td><td>Quantity</td><td>Price</td><td>Purchase Date</td><td>Purchase Time</td><td>Void</td></tr>";
        while($row = mysqli_fetch_assoc($result)){
            echo "<tr><td>".$row['product_id']."</td><td>".$row['reference_id']."</td><td>".$row['admin_username']."</td><td>".$row['product_name']."</td><td>".$row['product_sales']."</td><td>".$row['product_quantity']."</td><td>".$row['product_price']."</td><td>".$row['purchase_date']."</td><td>".$row['purchase_time']."</td><td>".$row['void']."</td></tr>";
        }
        echo "</table>";
        // mysqli_close($conn);
    }
    function showLogsData($conn){
        $sql = "SELECT * FROM logs";
        $result = mysqli_query($conn, $sql);
        echo "<table class='main-table'>";
        echo "<tr class='head'><td>Personel</td><td>Time In</td><td>Time Out</td><td>Date</td><td>Time</td></tr>";
        while($row = mysqli_fetch_assoc($result)){
            echo "<tr><td>".$row['admin_username']."</td><td>".$row['time_in']."</td><td>".$row['time_out']."</td><td>".$row['date']."</td><td>".$row['time']."</td></tr>";
        }
        echo "</table>";
        // mysqli_close($conn);
    }
    ?>
