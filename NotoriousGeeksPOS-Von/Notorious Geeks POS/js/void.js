function voidAnItem(){
    let sendReference = document.getElementsByName("reference-id")[0].value;
    let username = document.getElementsByName("username")[0].value;
    let password = document.getElementsByName("password")[0].value;
    console.log(sendReference);
    console.log(username);
    console.log(password);
    if(username == "" && password == ""){
        alert("No input");
    }else if(!voidItem(sendReference, username, password)){
        alert("Access Denied!");
        window.location.href = "pos.php";
    }else{
        alert("Access Granted");
    }
}