<?php
    include_once "../utils/header.php";
?>
        <form action="../functions/login.inc.php" method="post">
            <input type="text" name="username" placeholder="Username"><br>
            <input type="password" name="password" placeholder="Password"><br>
            <input type="submit" value="Log In" name="submit">
        </form>
<?php
    include_once "../utils/footer.php";
?>