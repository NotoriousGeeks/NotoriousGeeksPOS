<?php
require __DIR__ . "/db.inc.php";
require __DIR__ . "/functions.inc.php";
if(isset($_POST["submitCreate"])){
    $name = $_POST['name'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm-password'];

    if($password === $confirmPassword){
        if($password != "" && $name != "" && $confirmPassword != ""){
            $result = createAccount($conn, $name, $password);
            if($result){
                header("location: ../employee.management.php?success=accountadded");
                exit();
            }else{
                echo $result;
            }
        }else{
            header("location: ../employee.management.php?error=noinput");
            exit();
        }
    }else{
        header("location: ../employee.management.php?error=passworddoesntmatch");
        exit();
    }
}
if(isset($_POST["submitRecover"])){
    $name = $_POST['name'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm-password'];

    if($password === $confirmPassword){
        if($password != "" && $name != "" && $confirmPassword != ""){
            $result = recoverAccount($conn, $name, $password);
            if($result){
                header("location: ../employee.management.php?success=accountrecovered");
                exit();
            }else{
                echo $result;
            }
        }else{
            header("location: ../employee.management.php?error=noinput");
            exit();
        }
    }else{
        header("location: ../employee.management.php?error=passworddoesntmatch");
        exit();
    }
}

?>