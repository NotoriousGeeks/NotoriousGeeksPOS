<?php
    function getDataOption($conn){
        $sql = "SELECT * FROM products";
        $result = mysqli_query($conn, $sql);
        $returned = array();
        while($row = mysqli_fetch_assoc($result)){
            $returned[] = $row["name"];
        }
        return $returned;
    }
    function getDataAccount($conn, $name, $pass){
        $sql = "SELECT * FROM admin WHERE username = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 's', $name);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        if($row){
            if($row['password'] == $pass){
                $result = "Match";
            }else{
                $result = "No match";
            }
        }
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        return $result;
    }

    function addItem($conn, $name, $quantity, $price, $sold, $available, $dailygoal, $description){
        $sql = "SELECT * FROM products";
        $result = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_assoc($result)){
            $nameTemp = strtolower($row["name"]);
            if($nameTemp == strtolower($name)){
                return 0;
            }
        }
        $total = $sold * $price;
        $sql = "INSERT INTO products (`name`, `quantity`, `price`, `sold`, `available`, `soldprice`, `dailygoal`, `description`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);        
        mysqli_stmt_bind_param($stmt, 'ssssssss', $name, $quantity, $price, $sold, $available,$total, $dailygoal, $description);
        $result = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        return $result;
    }

    function editItem($conn, $name, $quantity, $price, $sold, $available, $dailygoal, $description, $oldname){
        $total = $sold * $price;
        $sql = "UPDATE `products` SET `name`=?,`quantity`=?,`price`=?,`sold`=?,`available`=?,`soldprice`=?,`dailygoal`=?,`description`=? WHERE ";
        $stmt = mysqli_prepare($conn, $sql);        
        mysqli_stmt_bind_param($stmt, 'ssssssss', $name, $quantity, $price, $sold, $available,$total, $dailygoal, $description);
        $result = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        return $result;
    }
    function removeItem($conn, $name){
        $sql = "DELETE FROM products WHERE `name` = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 's', $name);
        $result = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        return $result;
    }
?>