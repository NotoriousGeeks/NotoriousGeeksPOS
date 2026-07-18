<?php
    require_once "utils/session.validator.php";
    if (!isset($_SESSION["admin_type"]) || $_SESSION["admin_type"] !== "super") {
        header("location: dashboard.php?error=accessdenied");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/main/employee.management.css<?php echo "?".time()?>">
    <link rel="stylesheet" href="css/utils/error.css<?php echo "?".time()?>">
    <script src="js/utils/error.js<?php echo "?".time()?>"></script>
    <script src="js/employee.management.js<?php echo "?".time()?>"></script>
</head>
<body>
    <?php require "utils/error.php"?>
    <main>
        
        <form action="includes/employee.management.inc.php" method="post" id="creating-account">
            <div class="back-button">
                <button type="button" onclick="window.location.href='dashboard.php'">Back</button>
            </div>
            <h2 class="title">Create Account</h2><br><br>

            <div>                
                <label for="">Name</label><br>
                <input type="text" placeholder="Name" name="name"><br>
            </div>

            <div>
                <label for="">Password</label><br>
                <input type="password" placeholder="Password" name="password"><br>
            </div>

            <div>
                <label for="">Confirm Password</label><br>
                <input type="password" placeholder="Confirm Password" name="confirm-password"><br>
            </div>

            <div class="buttons">
                <input type="submit" name="submitCreate" value="Create Account">
                <input type="button" value="Forgot Password?" onclick="openForm(0)">
            </div>
        </form>
        <form action="includes/employee.management.inc.php" method="post" id="forgot-password">
            <div class="back-button">
                <button type="button" onclick="window.location.href='dashboard.php'">Back</button>
            </div>
            <h2 class="title">Recover Account</h2><br>
            <div>
                <label for="">Name of the account</label><br>
                <input type="text" placeholder="Name" name="name"><br>
            </div>
            <div>
                <label for="">Password</label><br>
                <input type="password" placeholder="Password" name="password"><br>
            </div>
            <div>
                <label for="">Confirm Password</label><br>
                <input type="password" placeholder="Confirm Password" name="confirm-password"><br>
            </div>
                <div class="buttons">
                    <input type="submit" name="submitRecover" value="Change password">
                    <input type="button" value="Create account" onclick="openForm(1)">
                </div>
            </div>
        </form>
    </main>
</body>
</html>