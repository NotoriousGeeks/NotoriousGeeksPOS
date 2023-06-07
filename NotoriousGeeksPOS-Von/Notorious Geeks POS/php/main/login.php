<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="../../img/homepage/logo.jpg">
    <title>Kopi Cold Brew</title>
    <link rel="stylesheet" href="../../css/utils/error.css<?php echo "?".time()?>">
    <link rel="stylesheet" href="../../css/main/pos.css<?php echo "?".time()?>">
    <link rel="stylesheet" href="../../css/main/login.css<?php echo "?".time()?>">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="../../js/server.js<?php echo "?".time()?>"></script>
    <script src="../../js/utils/logincolorrandomizer.js<?php echo "?".time()?>"></script>
    <script src="../../js/utils/error.js<?php echo "?".time()?>"></script>
</head>
<body>
    <div class="login-form-outer-container">
    <div class="error"><?php include "../utils/error.php"?></div>
        <div class="login-form-container">
        
            <div class="login-form-image">
                <h1 class="login-form-text">KOPI COLD BREW</h1>
            </div>
            <form action="../include/login.inc.php" class="login-form" method="POST">
                <div class="login-form-right-container">
                    <h2 class="login-form-right-text">WELCOME</h2>
                </div>
                <div>
                    <input type="text" id="username" name="username" class="login-username-input" autocomplete="off" onfocus="checkContent(this)" onchange="hasContent(this)" onfocusout="outFocus(this)">
                    <label for="username" id="login-username-tag" class="login-username-tag">Username</label>
                </div>
                <br>
                <div>
                    <input type="password" id="password" name="password" class="login-password-input" onfocus="checkContent(this)"   onchange="hasContent(this)" onfocusout="outFocus(this)">
                    <label for="password" id="login-password-tag" class="login-password-tag">Password</label>
                </div>
                <br>
                <input type="submit" name="submit" value="Log in" class="login-submit">
                <input type="button" onclick="window.location.href = 'homepage.php'" value="Back" class="login-submit">
            </form>
        </div>
    </div>
    <script src="../../js/login.js"></script>
<?php
    include_once "../utils/footer.php";
?>