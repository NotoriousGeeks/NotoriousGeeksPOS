let radioType = null;
function editRadioValue(e){
    radioType = e.value;
}
function voidAnItem(){
    // let sendReference = document.getElementsByName("reference-id")[0].value;
    let username = document.getElementsByName("username")[0].value;
    let password = document.getElementsByName("password")[0].value;
    console.log(username);
    console.log(password);
    if(username == "" && password == ""){
        alert("No input");
    }
    voidItem(radioType, username, password);
}