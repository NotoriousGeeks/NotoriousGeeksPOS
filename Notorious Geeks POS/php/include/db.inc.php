<?php
    $username = "192.168.254.104";
    $user = "VMW";
    $password = "constVon=castill0";
    $dbName = "pos";

    $conn = mysqli_connect($username, $user, $password, $dbName);

    if(mysqli_connect_errno()){
        echo "Can't connect to database: " . mysqli_error($conn);
    }
?>