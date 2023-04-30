<?php
    $username = "root";
    $password = "constVon=castill0";
    $dbname = "pos";
    $servername = "localhost";

    $conn = mysqli_connect($servername, $username, $password, $dbname);
    if(mysqli_connect_errno()){
        echo "Failed to connect to MySQL: " . mysqli_connect_error();
        exit();
    }
?>