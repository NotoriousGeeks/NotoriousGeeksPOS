<?php
require "db.inc.php";
require "functions.inc.php";
if(isset($_POST["submitCreate"])){
    $name = $_POST['name'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm-password'];

    if($password === $confirmPassword){
        if($password != "" && $username != "" && $confirmPassword != ""){
            $result = createAccount($conn, $name, $password);
            if($result){
                header("location: ../main/employee.management.php?success=accountadded");
            }else{
                echo $result;
            }
        }else{
            header("location: ../main/employee.management.php?error=noinput");
        }
    }else{
        header("location: ../main/employee.management.php?error=passworddoesntmatch");
    }
}
if(isset($_POST["submitRecover"])){
    $name = $_POST['name'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm-password'];

    if($password === $confirmPassword){
        if($password != "" && $username != "" && $confirmPassword != ""){
            $result = recoverAccount($conn, $name, $password);
            if($result){
                header("location: ../main/employee.management.php?success=accountrecovered");
            }else{
                echo $result;
            }
        }else{
            header("location: ../main/employee.management.php?error=noinput");
        }
    }else{
        header("location: ../main/employee.management.php?error=passworddoesntmatch");
    }
}

?>