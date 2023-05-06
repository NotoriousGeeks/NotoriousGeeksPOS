<?php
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
?>