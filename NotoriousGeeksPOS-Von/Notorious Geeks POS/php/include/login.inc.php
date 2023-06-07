<?php
    require_once "../include/db.inc.php";
    require_once "../include/functions.inc.php";

    if(isset($_POST["submit"])){
        $name = $_POST["username"];
        $password = $_POST["password"];
        echo "Working";
        if(($name == "" || $password == "")){
            header("location: ../main/login.php?error=noinput");
        }elseif(strlen($name) < 5 && strlen($name) > 20){
            header("location: ../main/login.php?error=nametolongorshort");
        }elseif (strlen($password) < 5 && strlen($password) > 20) {
            header("location: ../main/login.php?error=passwordtolongorshort");
        }elseif (accountValidation($conn, $name, $password)) {
            session_start();
            $_SESSION["userID"] = rand(1_000_000_000,9_999_999_999);
            $id = $_SESSION["userID"];
            $_SESSION["user"] = $name;
            header("location: ../main/dashboard.php?id=$id&error=none");
        }elseif(!accountValidation($conn, $name, $password)){
            header("location: ../main/login.php?error=wronginput");
        }

    }
?>