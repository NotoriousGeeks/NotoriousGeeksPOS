function displayContents(e){
    document.querySelector("#addForm").style.display="none";
    document.querySelector("#editForm").style.display="none";
    document.querySelector(".pm-display-div").style.display="none";
    document.querySelector("#deleteForm").style.display="none";
    
    // Clean up active classes from tab buttons
    document.querySelectorAll("#product-buttons-container button").forEach((btn) => {
        btn.classList.remove("active");
    });
    
    // Highlight selected tab button
    e.classList.add("active");

    switch(e.getAttribute("class").split(" ")[0]){
        case "addButtons":
            document.querySelector("#addForm").style.display="block";
            document.querySelector(".pm-title").textContent="ADD PRODUCT/S";
            break;
        case "editButtons":
            document.querySelector("#editForm").style.display="flex";
            document.querySelector(".pm-title").textContent="EDIT PRODUCT/S";
            break;
        case "deleteButtons":
            document.querySelector("#deleteForm").style.display="block";
            document.querySelector(".pm-title").textContent="DELETE PRODUCT/S";
            break;
        default:
            document.querySelector(".pm-display-div").style.display="block";
            document.querySelector(".pm-title").textContent="ALL PRODUCTS";
            break;
    }
}

function createProductCard(product) {
    let div1 = document.createElement("div");
    let div2 = document.createElement("div");
    let img = document.createElement("img");
    
    let qty = parseInt(product["product_quantity"]);
    if(qty <= 50 && qty > 25){
        div1.setAttribute("class", "display-all-content-solo mid-danger");
    }else if(qty <= 25){
        div1.setAttribute("class", "display-all-content-solo danger");
    }else{
        div1.setAttribute("class", "display-all-content-solo");
    }

    img.setAttribute("class", "display-all-content-img");
    img.setAttribute("src", "img/uploaded/" + product["image_url"]);

    div2.setAttribute("class", "display-all-content-text");
    
    let infoDiv = document.createElement("div");
    infoDiv.innerText = "Name: " + product["product_name"] + "\nStocks: " + product["product_quantity"];
    div2.appendChild(infoDiv);
    
    let editBtn = document.createElement("button");
    editBtn.innerText = "Edit Details";
    editBtn.setAttribute("class", "pm-card-edit-btn");
    editBtn.setAttribute("type", "button");
    editBtn.setAttribute("data-id", product["product_id"]);
    editBtn.setAttribute("data-name", product["product_name"]);
    editBtn.setAttribute("data-price", product["product_price"]);
    editBtn.setAttribute("data-quantity", product["product_quantity"]);
    editBtn.setAttribute("data-category", product["product_category"]);
    
    editBtn.onclick = function(event) {
        event.stopPropagation();
        prefillEditForm(this);
    };
    
    div2.appendChild(editBtn);
    div1.appendChild(img);
    div1.appendChild(div2);
    
    return div1;
}

function prefillEditForm(btn) {
    let editTabBtn = document.querySelector(".editButtons");
    if(editTabBtn) {
        displayContents(editTabBtn);
    }
    
    let idSelect = document.querySelector("#editForm select[name='productID']");
    let nameSelect = document.querySelector("#editForm select[name='productOldName']");
    
    if(idSelect) {
        idSelect.value = btn.getAttribute("data-id");
    }
    if(nameSelect) {
        nameSelect.value = btn.getAttribute("data-name");
    }
    
    let newNameInput = document.querySelector("#editForm input[name='productName']");
    let priceInput = document.querySelector("#editForm input[name='productPrice']");
    let quantityInput = document.querySelector("#editForm input[name='productQuantity']");
    let categorySelect = document.querySelector("#editForm select[name='productCategory']");
    
    if(newNameInput) newNameInput.value = btn.getAttribute("data-name");
    if(priceInput) priceInput.value = btn.getAttribute("data-price");
    if(quantityInput) quantityInput.value = btn.getAttribute("data-quantity");
    if(categorySelect) categorySelect.value = btn.getAttribute("data-category");
}

function getDataBasedOnCategory(category){
    let content;
    let main = document.querySelector(".display-all-content-div");
    let requestContent;
    try{
        if(category == "all"){
            requestContent = category;
        }else{
            requestContent = category.value;
        }
    }catch(ex){
        console.log(ex);
    }
    try{
        $.post('includes/server.php', {need_category:requestContent}, (e)=>{
            content = JSON.parse(e);
            if(main.hasChildNodes){
                while(main.firstChild){
                    main.removeChild(main.firstChild);  
                }
            }
            for(let i = 0;i<content.length;i++){
                let card = createProductCard(content[i]);
                main.appendChild(card);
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
        $.post('includes/server.php', {need_category:category}, (e)=>{
            content = JSON.parse(e);
            for(let i = 0;i<content.length;i++){
                let card = createProductCard(content[i]);
                main.appendChild(card);
            }
        });
    }catch(error){
        console.log(error);
    }
}

getDataBasedOnCategoryFirst("all");