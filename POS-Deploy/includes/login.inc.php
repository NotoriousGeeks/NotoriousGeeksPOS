<?php
    require_once __DIR__ . "/db.inc.php";
    require_once __DIR__ . "/functions.inc.php";

    if(isset($_POST["submit"])){
        $name = trim($_POST["username"]);
        $password = $_POST["password"];
        if($name == "" || $password == ""){
            header("location: ../login.php?error=noinput");
            exit();
        }elseif(strlen($name) < 5 || strlen($name) > 20){
            header("location: ../login.php?error=nametolongorshort");
            exit();
        }elseif (strlen($password) < 5 || strlen($password) > 20) {
            header("location: ../login.php?error=passwordtolongorshort");
            exit();
        }elseif (accountValidation($conn, $name, $password)) {
            session_start();
            $_SESSION["userID"] = rand(1_000_000_000,9_999_999_999);
            $id = $_SESSION["userID"];
            $_SESSION["user"] = $name;
            header("location: ../dashboard.php?id=$id&error=none");
            exit();
        } else {
            header("location: ../login.php?error=wronginput");
            exit();
        }
    }
?>