<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    require "../utils/error.php";
    require "../include/db.inc.php";
    require_once "../include/functions.inc.php";
    
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../css/utils/navigation.css<?php echo "?".time()?>">
    <link rel="stylesheet" href="../../css/utils/error.css<?php echo "?".time()?>">
    <link rel="stylesheet" href="../../css/main/product.management.css<?php echo "?".time()?>">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="../../js/server.js<?php echo "?".time()?>"></script>
    
    
</head>
<body>
    <?php require "../utils/navigation.php"?>    
    
    
    <div class="main-content">
      
    <div>
        <h1>Product Management</h1>
        <div id="product-buttons-container">
            <button onclick="displayContents(this)" class="addButtons">Add</button>
            <button onclick="displayContents(this)" class="editButtons">Edit</button>
            <button onclick="displayContents(this)" class="deleteButtons">Delete</button>
        </div>
        
        <form action="../include/product.management.inc.php" method="post" id="addForm">
            <h3>ADD</h3>
            <div>
                <label>Product ID</label><br>
                <input type="text" name="productID" id="productID" required>
            </div>
            <div>
                <label>Product Name</label><br>
                <input type="text" name="productName" id="productName" required>
            </div>
            <div>
                <label>Product Price</label><br>
                <input type="text" name="productPrice" id="productPrice" required>
            </div>
            <div>
                <label>Product Quantity</label><br>
                <input type="text" name="productQuantity" id="productQuantity" required>
            </div>
            <div>
                <label>Product Category</label><br>
                <select name="productCategory" id="productCategory">
                    <option value="" selected>Select Category</option>
                    <option value="Sandwich">Sandwich</option>
                    <option value="Cold Brew">Cold Brew</option>
                    <option value="Soda Series">Soda Series</option>
                    <option value="Blended">Blended</option>
                    <option value="Add Ons">Add Ons</option>
                    <option value="Milky Series">Milky Series</option>
                    <option value="Milktea">Milktea</option>
                    <option value="Pastries">Pastries</option>
                </select>
            </div>
            <div>
                <input type="submit" value="Add Product" name="addProduct">
            </div>

            
        </form>
        
        <form action="../include/product.management.inc.php" method="post" id="editForm">
            <h3>EDIT</h3>
            <div>
                <label>Product ID</label><br>
                <input type="text" name="productID" id="productID" required>
            </div>
            <div>
                <label>Product Old Name</label><br>
                <select name="productOldName" id="productOldName">
                    <option value="" selected>Select Category</option>
                    <?php
                        
                        echo selectBuilder($conn, "name");
                    ?>
                </select>
            </div>
            <div>
                <label>Product New Name</label><br>
                <input type="text" name="productName" id="productName" required>
            </div>
            <div>
                <label>Product Price</label><br>
                <input type="text" name="productPrice" id="productPrice" required>
            </div>
            <div>
                <label>Product Quantity</label><br>
                <input type="text" name="productQuantity" id="productQuantity" required>
            </div>
            <div>
                <label>Product Category</label><br>
                <select name="productCategory" id="productCategory">
                    <option value="" selected>Select Category</option>
                    <option value="Sandwich">Sandwich</option>
                    <option value="Cold Brew">Cold Brew</option>
                    <option value="Soda Series">Soda Series</option>
                    <option value="Blended">Blended</option>
                    <option value="Add Ons">Add Ons</option>
                    <option value="Milky Series">Milky Series</option>
                    <option value="Milktea">Milktea</option>
                    <option value="Pastries">Pastries</option>
                </select>
            </div>
            <div>
                <input type="submit" value="Edit Product" name="editProduct">
            </div>

            
        </form>
        
        <form action="../include/product.management.inc.php" method="post" id="deleteForm">
            <h3>DELETE</h3>
            <div>
            <label>Product ID</label><br>
                <select name="productID" id="productID">
                    <option value="" selected>Select Category</option>
                    <?php
                        echo selectBuilder($conn, "id");
                    ?>
                </select>
            </div>
            <div>
            <label>Product Name</label><br>
                <select name="productName" id="productName">
                    <option value="" selected>Select Category</option>
                    <?php
                        echo selectBuilder($conn, "name");
                    ?>
                </select>
            </div>
            <div>
                <input type="submit" value="Delete Product" name="deleteProduct">
            </div>
            
        </form>
    </div>
    <div>
    <?php 
        echo "Welcome " . $_SESSION['user']. "!";
        showData($conn); 
    ?>
    </div>
    </div>
    <!-- <script src="../../js/product.management.js"></script> -->
    <script src="../../js/product.management.js<?php echo "?".time()?>"></script>
<?php
    require "../utils/footer.php";
?>
