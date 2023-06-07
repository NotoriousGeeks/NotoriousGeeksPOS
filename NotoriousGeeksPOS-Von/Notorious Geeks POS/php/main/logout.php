<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require "../include/functions.inc.php";
    require "../include/db.inc.php";
    
    session_start();
    date_default_timezone_set("Asia/Manila");
    $timeToda = date("H:i:s");
    userLogs($conn, $_SESSION["user"]);
    session_unset();
    session_destroy();
    unset($_SESSION["user"]);
    unset($_SESSION["userID"]);
    header("location: login.php?error=none&session=logout");
?>