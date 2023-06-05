<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="../../img/homepage/logo.jpg">
    <title>Kopi Cold Brew</title>
    <script src="../../js/server.js<?php echo "?".time()?>"></script>
</head>
<body>
    <nav class="top-navbar">
        <div class="left-logo">
            <p class="left-logo-name">KOPI COLD BREW PRODUCTS</p>
        </div>
        <div class="right-content">
            <div class="right-search">
                <input type="text" class="right-search-input" value="Search" onclick="this.value = ''">
            </div>
            <div class="right-user-button-container"></div>
        </div>
    </nav>
    <?php require "../utils/navigation.php"?>
</body>
</html>