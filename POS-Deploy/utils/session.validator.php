<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION["userID"]) || $_SESSION["userID"] == "") {
        header("location: ../login.php?error=accessdenied");
        exit();
    }
?>