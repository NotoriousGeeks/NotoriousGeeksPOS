<?php
    require_once "functions.inc.php";
    require_once "db.inc.php";

    if(isset($_POST["add"])){
        $name = $_POST["name"];
        $quantity = $_POST["quantity"];
        $price = $_POST["price"];
        $sold = $_POST["sold"];
        $available = $_POST["available"];
        $dailygoal = $_POST["dailygoal"];
        $description = $_POST["description"];
        if(!$description){
            $description = "N/A";
        }
        if(addItem($conn, $name, $quantity, $price, $sold, $available, $dailygoal, $description)){
            echo "Successfully added";
        }else{
            echo "Item already exist";
        }
    }elseif(isset($_POST["edit"])){
        $name = $_POST["name"];
        $quantity = $_POST["quantity"];
        $price = $_POST["price"];
        $sold = $_POST["sold"];
        $available = $_POST["available"];
        $dailygoal = $_POST["dailygoal"];
        $oldname = $_POST["oldname"];
        $description = $_POST["description"];
        if(!$description){
            $description = "N/A";
        }
        if(editItem($conn, $name, $quantity, $price, $sold, $available, $dailygoal, $description, $oldname)){
            echo "Successfully edit";
        }else{
            echo "Unknown Error";
        }
    }elseif(isset($_POST["remove"])){
        $name = $_POST["name"];
        if(removeItem($conn, $name)){
            echo "Successfully deleted";
        }else{
            echo "Unknown Error";
        }
    }
?>