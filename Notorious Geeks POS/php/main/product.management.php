<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    require "../utils/header.php";
    echo "Welcome " . $_SESSION['user']. "!";
    require "../utils/error.php";
    require_once "../include/db.inc.php";
    require_once "../include/functions.inc.php";
    showData($conn);
    
?>
    <h1>Product Management</h1>
    <h3>ADD</h3>
    <form action="../include/product.management.inc.php" method="post">
        <div>
            <label>Product ID</label>
            <input type="text" name="productID" id="productID" required>
        </div>
        <div>
            <label>Product Name</label>
            <input type="text" name="productName" id="productName" required>
        </div>
        <div>
            <label>Product Price</label>
            <input type="text" name="productPrice" id="productPrice" required>
        </div>
        <div>
            <label>Product Quantity</label>
            <input type="text" name="productQuantity" id="productQuantity" required>
        </div>
        <div>
            <label>Product Category</label>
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
    <h3>EDIT</h3>
    <form action="../include/product.management.inc.php" method="post">
        <div>
            <label>Product ID</label>
            <input type="text" name="productID" id="productID" required>
        </div>
        <div>
            <label>Product Old Name</label>
            <select name="productOldName" id="productOldName">
                <option value="" selected>Select Category</option>
                <?php
                    echo selectBuilder("name");
                ?>
            </select>
        </div>
        <div>
            <label>Product New Name</label>
            <input type="text" name="productName" id="productName" required>
        </div>
        <div>
            <label>Product Price</label>
            <input type="text" name="productPrice" id="productPrice" required>
        </div>
        <div>
            <label>Product Quantity</label>
            <input type="text" name="productQuantity" id="productQuantity" required>
        </div>
        <div>
            <label>Product Category</label>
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
    <h3>EDIT</h3>
    <form action="../include/product.management.inc.php" method="post">
        <div>
        <label>Product ID</label>
            <select name="productID" id="productID">
                <option value="" selected>Select Category</option>
                <?php
                    echo selectBuilder("id");
                ?>
            </select>
        </div>
        <div>
        <label>Product Name</label>
            <select name="productName" id="productName">
                <option value="" selected>Select Category</option>
                <?php
                    echo selectBuilder("name");
                ?>
            </select>
        </div>
        <div>
            <input type="submit" value="Delete Product" name="deleteProduct">
        </div>
        
          
    </form>
    <button onclick="window.location.href = 'logout.php'">Log Out</button>
    <button onclick="window.location.href = 'pos.php'">Point-of-sale</button>
    <button onclick="window.location.href = 'dashboard.php'">Dashboard</button>
    <!-- <script src="../../js/product.management.js"></script> -->
<?php
    require "../utils/footer.php";
?>
