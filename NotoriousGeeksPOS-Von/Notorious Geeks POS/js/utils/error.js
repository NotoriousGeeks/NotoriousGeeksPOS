function removePopUp(){
    let time = 3000;
    console.log("hello");
    setTimeout(()=>{
        try{
            document.getElementsByClassName("green")[0].remove();
        }catch(ex){
        }
    }, time);
    setTimeout(()=>{
        try{
            document.getElementsByClassName("yellow")[0].remove();
        }catch(ex){
        }
    }, time);
    setTimeout(()=>{
        try{
            document.getElementsByClassName("red")[0].remove();
        }catch(ex){
        }
    }, time);
}
removePopUp();
window.onload = ()=>{
    removePopUp();  
}