function displayContents(e){
    document.querySelector("#addForm").style.display="none";
    document.querySelector("#editForm").style.display="none";
    document.querySelector("#deleteForm").style.display="none";
    switch(e.getAttribute("class")){
        case "addButtons":
            document.querySelector("#addForm").style.display="block";
            break;
        case "editButtons":
            document.querySelector("#editForm").style.display="block";
            break;
        case "deleteButtons":
            document.querySelector("#deleteForm").style.display="block";
            break;
    }
}