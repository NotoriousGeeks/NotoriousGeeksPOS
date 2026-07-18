<?php
    require_once "utils/session.validator.php";
    if (!isset($_SESSION["admin_type"]) || $_SESSION["admin_type"] !== "super") {
        header("location: dashboard.php?error=accessdenied");
        exit();
    }
    
    require "utils/error.php";
    require "includes/db.inc.php";
    require_once "includes/functions.inc.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="img/homepage/logo.jpg">
    <title>Kopi Cold Brew</title>
    <link rel="stylesheet" href="css/utils/navigation.css<?php echo "?".time()?>">
    <link rel="stylesheet" href="css/utils/error.css<?php echo "?".time()?>">
    <link rel="stylesheet" href="css/main/product.management.css<?php echo "?".time()?>">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="js/server.js<?php echo "?".time()?>"></script>
    <script src="js/utils/error.js<?php echo "?".time()?>"></script>
    
    
</head>
<body>
    <nav class="top-navbar">
        <div class="left-logo">
            <p class="left-logo-name">KOPI COLD BREW PRODUCTS</p>
        </div>
        <div class="right-content">
            <div class="right-search">
                <h3>INVENTORY MANAGER</h3>
            </div>
            <div class="right-user-button-container"></div>
        </div>
    </nav>
    <?php 
        if($_SESSION["admin_type"] == "super"){
            require "utils/navigation.php";
        }else{
            require "utils/cashier.navigation.php";
        }
    ?>  
    
    
    <div class="main-content">
      
    <div>
        <div class="pm-title-and-buttons">
            <div>
                <h2 class="pm-title">PRODUCT LIST</h2>
            </div>
            <div id="product-buttons-container">
                <button onclick="displayContents(this)" class="addButtons">Add</button>
                <button onclick="displayContents(this)" class="editButtons">Edit</button>
                <button onclick="displayContents(this)" class="deleteButtons">Delete</button>
            </div>
        </div>
        <div class="pm-display-div">
            <div>
                <select name="pm-dropdown-display" id="pm-dropdown-display" onchange="getDataBasedOnCategory(this)">
                    <option value="all" selected>All</option>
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
            <div class="display-all-content-div"></div>
        </div>
        <form action="includes/product.management.inc.php" method="post" enctype="multipart/form-data" id="addForm">
            <h3>ADD</h3>
            <div>
                <div>Product ID</div>
                <input type="text" name="productID" id="productID" required>
            </div>
            <div>
                <div>Product Name</div>
                <input type="text" name="productName" id="productName" required>
            </div>
            <div>
                <div>Product Price</div>
                <input type="text" name="productPrice" id="productPrice" required>
            </div>
            <div>
                <div>Product Quantity</div>
                <input type="text" name="productQuantity" id="productQuantity" required>
            </div>
            <div class="dontinclude">
                <div>Product Category</div>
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
            <div class="dontinclude">
                <div>Image</div><br>
                <input type="file" name="productImage" required>
            </div>
            <div class="dontinclude">
                <input type="submit" value="Add Product" name="addProduct">
            </div>

            
        </form>
        
        <form action="includes/product.management.inc.php" method="post" enctype="multipart/form-data" id="editForm">
            <div class="editDiv">
                <h3>EDIT</h3>
                <div>
                    <div>Product ID</div>
                    <select name="productID" id="productID" required>
                        <option value="" selected>Select Category</option>
                        <?php
                            echo selectBuilder($conn, "id");
                        ?>
                    </select>
                </div>
                <div>
                    <div>Product Old Name</div>
                    <select name="productOldName" id="productOldName" required>
                        <option value="" selected>Select Category</option>
                        <?php
                            echo selectBuilder($conn, "name");
                        ?>
                    </select>
                </div>
                <div>
                    <div>Product New Name</div>
                    <input type="text" name="productName" id="productName" required>
                </div>
                <div>
                    <div>Product Price</div>
                    <input type="text" name="productPrice" id="productPrice" required>
                </div>
                <div>
                    <div>Product Quantity</div>
                    <input type="text" name="productQuantity" id="productQuantity" required>
                </div>
                <div>
                    <div>Product Category</div>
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
                    <div>Image</div><br>
                    <input type="file" name="productImage" required>
                </div>
                <div>
                    <input type="submit" value="Edit Product" name="editProduct">
                </div>
            </div>
            <div>
                <?php showData($conn)?>
            </div>
            <div></div>
        </form>
        
        <form action="includes/product.management.inc.php" method="post" id="deleteForm">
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
    <!-- <div>
    <?php 
        // echo "Welcome " . $_SESSION['user']. "!";
        // showData($conn); 
    ?>
    </div> -->
    </div>
    <!-- <script src="js/product.management.js"></script> -->
    <script src="js/product.management.js<?php echo "?".time()?>"></script>
<?php
    require "utils/footer.php";
?>
