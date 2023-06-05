function hasContent(e){
    if(e.value == ""){
        document.querySelector(".login-"+e.name+"-tag").style.transform = "translate3d(-73px, 0, 0)";
    }else{
        document.querySelector(".login-"+e.name+"-tag").style.transform = "translate3d(-73px, -20px, 0)";
    }
}

function checkContent(e){
    if(e.value == ""){
        document.querySelector(".login-"+e.name+"-tag").style.transform = "translate3d(-73px, -20px, 0)";
    }
}

function outFocus(e){
    if(e.value == ""){
        document.querySelector(".login-"+e.name+"-tag").style.transform = "translate3d(-73px, 0, 0)";
        }
}