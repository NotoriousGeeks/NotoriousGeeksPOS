function displayContents(e){
    document.querySelector("#addForm").style.display="none";
    document.querySelector("#editForm").style.display="none";
    document.querySelector(".pm-display-div").style.display="none";
    // document.querySelector("#deleteForm").style.display="none";
    switch(e.getAttribute("class")){
        case "addButtons":
            document.querySelector("#addForm").style.display="block";
            document.querySelector(".pm-title").textContent="ADD PRODUCT/S";
            break;
        case "editButtons":
            document.querySelector("#editForm").style.display="block";
            document.querySelector(".pm-title").textContent="EDIT PRODUCT/S";
            break;
        // case "deleteButtons":
        //     document.querySelector("#deleteForm").style.display="block";
        //     break;
    }
}
function getDataBasedOnCategory(category){
    let content;
    let main = document.querySelector(".display-all-content-div");
    let requestContent
    try{
        if(category == "all"){
            requestContent = category;
            console.log(category);
        }else{
            requestContent = category.value;
        }
    }catch(ex){

    }
    try{
        $.post('../include/server.php', {need_category:requestContent}, (e)=>{
            
            content = JSON.parse(e);
            if(main.hasChildNodes){
                while(main.firstChild){
                    main.removeChild(main.firstChild);  
                }
            }
            for(let i = 0;i<content.length;i++){
                

                let div1 = document.createElement("div");
                let div2 = document.createElement("div");
                let img = document.createElement("img");
                
                if(parseInt(content[i]["product_quantity"]) <= 50 && parseInt(content[i]["product_quantity"]) > 25){
                    div1.setAttribute("class", "display-all-content-solo mid-danger");
                }else if(parseInt(content[i]["product_quantity"]) <= 25){
                    div1.setAttribute("class", "display-all-content-solo danger");
                }else{
                    div1.setAttribute("class", "display-all-content-solo");
                }

                img.setAttribute("class", "display-all-content-img");
                img.setAttribute("src", "../../img/uploaded/"+content[i]["image_url"]);

                div2.setAttribute("class", "display-all-content-text");
                div2.innerText = "Name:"+content[i]["product_name"]+"\r\n"+" Stocks left: "+content[i]["product_quantity"];
                
                div1.appendChild(img);
                div1.appendChild(div2);
                main.appendChild(div1);
            }
        });
    }catch(error){
        console.log(error);
    }
}
function getDataBasedOnCategoryFirst(category){
    let content;
    let main = document.querySelector(".display-all-content-div");
    try{
        $.post('../include/server.php', {need_category:category}, (e)=>{
            
            content = JSON.parse(e);
            
            for(let i = 0;i<content.length;i++){
                

                let div1 = document.createElement("div");
                let div2 = document.createElement("div");
                let img = document.createElement("img");
                
                if(parseInt(content[i]["product_quantity"]) <= 50 && parseInt(content[i]["product_quantity"]) > 25){
                    div1.setAttribute("class", "display-all-content-solo mid-danger");
                }else if(parseInt(content[i]["product_quantity"]) <= 25){
                    div1.setAttribute("class", "display-all-content-solo danger");
                }else{
                    div1.setAttribute("class", "display-all-content-solo");
                }
                img.setAttribute("class", "display-all-content-img");
                img.setAttribute("src", "../../img/uploaded/"+content[i]["image_url"]);

                div2.setAttribute("class", "display-all-content-text");
                div2.innerText = "Name:"+content[i]["product_name"]+"\r\n"+" Stocks left: "+content[i]["product_quantity"];
                
                div1.appendChild(img);
                div1.appendChild(div2);
                main.appendChild(div1);
            }
        });
    }catch(error){
        console.log(error);
    }
}
getDataBasedOnCategoryFirst("all");