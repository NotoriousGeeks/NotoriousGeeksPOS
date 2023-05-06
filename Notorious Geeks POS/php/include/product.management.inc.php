<?php
    require_once "functions.inc.php";
    require_once "db.inc.php";

    if(isset($_POST["addProduct"])){
        $productName = $_POST["productName"];
        $productID = $_POST["productID"];
        $productPrice = $_POST["productPrice"];
        $productQuantity = $_POST["productQuantity"];
        $productCategory = $_POST["productCategory"];

        if(addProduct($conn, $productID, $productName, $productQuantity, $productPrice, $productCategory)){
            header("location: ../main/product.management.php?success=add");
        }
    }
    if(isset($_POST["editProduct"])){
        $productID = $_POST["productID"];
        $productName = $_POST["productName"];
        $productPrice = $_POST["productPrice"];
        $productOldName = $_POST["productOldName"];
        $productQuantity = $_POST["productQuantity"];
        $productCategory = $_POST["productCategory"];
        if(editProduct($conn, $productID, $productName, $productQuantity, $productPrice, $productCategory, $productOldName)){
            header("location: ../main/product.management.php?success=edit");
        }
    }
    if(isset($_POST["deleteProduct"])){
        $productID = $_POST["productID"];
        $productName = $_POST["productName"];
        if(deleteProduct($conn, $productID, $productName)){
            header("location: ../main/product.management.php?success=delete");
        }
    }
?>