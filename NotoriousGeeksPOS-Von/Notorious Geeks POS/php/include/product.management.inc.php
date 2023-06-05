<?php
    require_once "functions.inc.php";
    require_once "db.inc.php";

    if(isset($_POST["addProduct"])){
        $productName = $_POST["productName"];
        $productID = $_POST["productID"];
        $productPrice = $_POST["productPrice"];
        $productQuantity = $_POST["productQuantity"];
        $productCategory = $_POST["productCategory"];       

        $imgExtension = pathinfo($_FILES['productImage']['name'], PATHINFO_EXTENSION);
        $imgExtensionLowered = strtolower($imgExtension);
        $fileExtensionAllowed = array("jpg", "jpeg", "png");
        if(in_array($imgExtensionLowered, $fileExtensionAllowed)){
            $newImageName = uniqid("IMG-",true).".".$imgExtensionLowered;
            $imgUploadPath = "../../img/uploaded/" . $newImageName;
            move_uploaded_file($_FILES["productImage"]['tmp_name'], $imgUploadPath);
            if(addProduct($conn, $productID, $productName, $productQuantity, $productPrice, $productCategory, $newImageName)){
                header("location: ../main/product.management.php?success=add");
            }
        }else{
            header("location: ../main/product.management.php?error=invalidfile");
        }

        
    }
    if(isset($_POST["editProduct"])){
        $productID = $_POST["productID"];
        $productName = $_POST["productName"];
        $productPrice = $_POST["productPrice"];
        $productOldName = $_POST["productOldName"];
        $productQuantity = $_POST["productQuantity"];
        $productCategory = $_POST["productCategory"];

        $imgExtension = pathinfo($_FILES['productImage']['name'], PATHINFO_EXTENSION);
        $imgExtensionLowered = strtolower($imgExtension);
        $fileExtensionAllowed = array("jpg", "jpeg", "png");
        echo in_array($imgExtensionLowered, $fileExtensionAllowed);
        if(in_array($imgExtensionLowered, $fileExtensionAllowed)){
            $newImageName = uniqid("IMG-",true).".".$imgExtensionLowered;
            $imgUploadPath = "../../img/uploaded/" . $newImageName;
            move_uploaded_file($_FILES["productImage"]['tmp_name'], $imgUploadPath);
            if(editProduct($conn, $productID, $productName, $productQuantity, $productPrice, $productCategory, $productOldName, $newImageName)){
                header("location: ../main/product.management.php?success=edit");
            }
        }else{
            header("location: ../main/product.management.php?error=invalidfile");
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