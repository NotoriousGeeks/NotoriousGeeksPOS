<?php
    if($_SESSION["userID"] == ""){
        header("location: ../main/login.php?error='none'");
    }
?>