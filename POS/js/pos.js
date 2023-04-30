let item, quantity;

document.querySelector("#add").addEventListener("click", (e)=>{

    let main = document.querySelector("#display");
    let allElements = document.querySelectorAll("span");
    let tr = document.createElement("tr");
    let tdItem = document.createElement("td");
    let tdPrice = document.createElement("td");
    let tdQuantity = document.createElement("td");

    item = document.querySelector("#item").value;
    quantity = document.querySelector("#quantity").value;
    for(let i = 0;i<allElements.length;i++){
        let splitted = allElements[i].innerText.split(":");
        if(!quantity == ""){
            if((parseInt(splitted[2]) >= parseInt(quantity))){
                if(item == splitted[0]){
                    tdItem.textContent = splitted[0];   
                    tdPrice.textContent = "Php "+parseInt(splitted[1]) * quantity;
                    tdQuantity.textContent = quantity;
                    break;
                }
            }else{
                console.log("Item stock is not enough");
                return;
            }
        }else{
            return;
        }
    }
    tr.appendChild(tdItem);
    tr.appendChild(tdQuantity);
    tr.appendChild(tdPrice);
    main.appendChild(tr);
    
    //SHOW THE ITEM CHOSEN, QUANTITY, AND TOTAL PRICE;
})