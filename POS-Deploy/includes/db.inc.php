<?php

    $host     = "sql102.infinityfree.com";
    $user     = "if0_42438928";
    $password = "4rFjUZdvPK";
    $dbName   = "if0_42438928_pos";

    $conn = mysqli_connect($host, $user, $password, $dbName);

    if (mysqli_connect_errno()) {
        die("Database connection failed: " . mysqli_connect_error());
    }
?>