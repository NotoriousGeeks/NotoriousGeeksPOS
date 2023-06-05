function openForm(e){
    if(e == 0){
        document.querySelector("#creating-account").style.display = "none";
        document.querySelector("#forgot-password").style.display = "flex";
    }else{
        document.querySelector("#creating-account").style.display = "flex";
        document.querySelector("#forgot-password").style.display = "none";
    }
}