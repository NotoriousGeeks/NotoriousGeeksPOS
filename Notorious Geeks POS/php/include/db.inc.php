<?php

    $username = "localhost";
    $user = "root";
    $password = "constVon=castill0";//Put a password if you use MySQL Workbench
    $dbName = "pos";

    $conn = mysqli_connect($username, $user, $password, $dbName);

    if(mysqli_connect_errno()){
        echo "Can't connect to database: " . mysqli_error($conn);
    }
?>