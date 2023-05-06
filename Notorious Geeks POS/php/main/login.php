<?php
    include_once "../utils/header.php";
    include "../utils/error.php";
?>
    <form action="../include/login.inc.php" method="POST">
        <label for="username">
            Username
            <input type="text" id="username" name="username" autocomplete="off">
        </label>
        <br>
        <label for="password">
            Password
            <input type="password" id="password" name="password">
        </label>
        <br>
        <input type="submit" name="submit" value="Log in">
    </form>
<?php
    include_once "../utils/footer.php";
?>