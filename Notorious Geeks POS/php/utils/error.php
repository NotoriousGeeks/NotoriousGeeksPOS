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
        echo "<div class'$color'>$message</div>";
    }
}
function buildAlert($errMes,$color){
    new Alert($errMes, $color);
}
    
if(is_array($_GET)){
    foreach ($_GET as $key => $value) {
        $mess = "";
        if($key == "error" && $value != "none"){
            if($value == "noinput"){
                $mess = "Please enter all the fields";
            }elseif($value == "nametolongorshort"){
                $mess = "Name must be between 5 and 20 characters";
            }elseif($value == "passwordtolongorshort"){
                $mess = "Password must be between 5 and 20 characters";
            }elseif($value == "wronginput"){
                $mess = "Wrong username or password";
            }
            buildAlert($mess, "yellow");
        }elseif ($key == "session") {
            if($value == "logout"){
                $mess = "Log out successful!";
            }
            buildAlert($mess, "green");
        }
    }
}
?>