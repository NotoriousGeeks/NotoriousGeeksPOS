<?php
    require_once "db.inc.php";
    require_once "functions.inc.php";

    if(isset($_POST["submit"])){
        $name = $_POST["username"];
        $pass = $_POST["password"];
        
        if(getDataAccount($conn, $name, $pass) == "Match"){
            header("location: ../main/overview.php?login=successful");
        }
    }
?>