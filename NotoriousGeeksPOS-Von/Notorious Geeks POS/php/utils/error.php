<?php
    require_once "../include/db.inc.php";
    require_once "../include/functions.inc.php";

class Alert{
    private $errMes;
    private $col;
    function __construct($errMes, $color){
        $this->errMes = $errMes;
        $this->col = $color;
        $this->bodyOfAlert();
    }

    function bodyOfAlert(){
        $color = $this->col;
        $message = $this->errMes;            
        echo "<div class='$color' onload='this.remove()' onclick='this.remove()'>$message.</div>";
    }
}
function buildAlert($errMes,$color){
    new Alert($errMes, $color);
}
    
if(is_array($_GET)){
    foreach ($_GET as $key => $value) {
        $mess = "";
        if($key == "error" && $value != "none"){
            switch ($value) {
                case 'noinput':
                    $mess = "Please enter all the fields";
                    break;
                case 'nametolongorshort':
                    $mess = "Name must be between 5 and 20 characters";
                    break;
                case 'passwordtolongorshort':
                    $mess = "Password must be between 5 and 20 characters";
                    break;
                case 'wronginput':
                    $mess = "Wrong username or password";
                    break;
                case 'idexist':
                    $mess = "Product ID already exist.";
                    break;
                case 'accessdenied':
                    $mess = "Access denied.";
                    break;
                case 'invalidfile':
                    $mess = "Invalid file type";
                    break;
                case 'passworddoesntmatch':
                    $mess = "Password doesn't match";
                    break;
                case 'accountalreadyexist':
                    $mess = "Account already exist";
                    break; 
                case 'voidunsuccessful':
                    $mess = "Void unsuccessful";
                    break;  
                case 'noinputchoice':
                    $mess = 'Please select an item';
                    break;
            }
            buildAlert($mess, "yellow");
        }elseif ($key == "session") {
            switch($value){
                case 'logout':
                    $mess = "Log out successful!";
                    break;
            }
            buildAlert($mess, "green");
        }elseif ($key == "success") {
            switch($value){
                case 'add':
                    $mess = "Item added successful!";
                    break;
                case 'edit':
                    $mess = "Item edited successful!";
                    break;
                case 'delete':
                    $mess = "Item deleted successful!";
                    break;
                case 'accountadded':
                    $mess = "Account added";
                    break;
                case 'accountrecovered':
                    $mess = "Account edit successful";
                    break;
                case 'voidsuccess':
                    $mess = "Void Successful";
                    break;
            }
            buildAlert($mess, "green");
        }
    }
}
?>