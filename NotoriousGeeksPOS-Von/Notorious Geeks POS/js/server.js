function submitReceipt(e){//pos.php
    let body = document.querySelector("#pos_data_table");
    let cash = prompt("Cash");
    let total = document.querySelector(".receipt-total").textContent;
    let id, name, quantity, price;
    let pricePerProduct;
    let tax;
    let success = false;
    let reference = generateRandomString();
    if(!parseFloat(cash) < parseFloat(total)){
        document.querySelector(".receipt-money").textContent = cash;
        document.querySelector(".receipt-change").textContent = parseFloat(cash) - parseFloat(total);
        document.querySelector(".reference").textContent += reference;
    }else{
        alert("Insufficient Cash");
        return;
    }
    window.print();
    // return;
    // alert(parseFloat(cash) + parseFloat(total))
    if(((Number(cash) >= Number(total)) && (cash!=""))){
        // alert("Working")
        body.childNodes.forEach((e)=>{
            if(e.getAttribute("data-id")){
                let i = 0;
                
                e.childNodes.forEach(()=>{
                    switch(i){
                        case 0:
                            name = e.childNodes[i].textContent;
                            break;
                        case 1:
                            let tempQuantity = e.childNodes[i].textContent.split(" ");
                            quantity = tempQuantity[0];
                            id = e.childNodes[i].getAttribute("id");
                            break;
                        case 2:
                            let tempPrice = e.childNodes[i].textContent.split(" ");
                            price = tempPrice[1];
                            pricePerProduct = price / quantity;
                            tax = price * .12;
                            $.post('../include/server.php', {product_id:id, product_name:name, product_quantity:quantity, product_price:price, product_price_per_item: pricePerProduct, reference_id:reference}, (e)=>{
                                console.log(e);
                            });
                            break;                        
                    }
                    success = true;
                    i++;
                })
            }            
        });
    }else{
        alert("You don't have enough cash.");
    }
    if(success){
        if(!(total == cash)){
            let sum = (parseInt(cash)-parseInt(total));
            alert("Change is: Php "+sum);
        }
        cash = "";
        total = "0";
        for(let i = body.childNodes.length-1;i>0;i--){
            if(i!=0){
                body.childNodes[i].remove();
            }
        }
    }
}

function getDataWithDate(needDate){
    $.post('../include/server.php', {need_date:needDate}, (e)=>{
        buildChart(JSON.parse(e));//chart.js
    });
}

function voidItem(reference_id, username, password){
    let defaultValue = "account";
        if(reference_id != null){
        $.post('../include/server.php', {accountValidation:defaultValue, user:username, pass:password}, (e)=>{
            if(e){
                $.post('../include/server.php', {void:defaultValue, referenceid:reference_id}, (j)=>{
                    if(j){
                        window.location.href = "void.php?success=voidsuccess";
                    }else{
                        window.location.href = "void.php?success=voidunsuccessful";
                    }
                });
                
            }else{
                window.location.href = "void.php?error=wronginput";
                return e;
            }
        });
    }else{
        window.location.href = "void.php?error=noinputchoice";
    }
}
function getDataBasedOnCategoryButton(e){
    let data;
    let main = document.querySelector(".container_pos");
    if(main.children.length > 0){
        let lastElement = main.lastElementChild;
        while(main.children.length > 0){
            main.removeChild(lastElement);
            lastElement = main.lastElementChild;
        }
    }
    
    if(e.value == "All"){
        $.post('../include/server.php', {getCategory:"defaultValue"}, (j)=>{
            data = JSON.parse(j);
            console.log(data);
    
            data.forEach(el => {
                
                    let processed =  el.category.replace(" ", '').toLowerCase(); 
                    main.innerHTML +=   `<div class='wrapper' data-id='${el.id}' onclick='display(this)'>`+
                    `<div class='background-div-per-item ${processed}-item'></div>`+
                    `<div class='wrapper-img-container'><img class='wrapper-img' src='../../img/uploaded/${el.image}'></div>`+
                    `<div>`+
                    `<div class='pos_top_menu'>`+
                    `<h4>${el.name}</h4>`+
                    `<h4>${el.category}</h4>`+
                    `</div><div class='pos_middle_menu'>`+
                    `<h4>Price: ${el.price}</h4>`+
                    `</div><div class='pos_bottom_menu'>`+
                    `<h4>Quantity: </h4><h4 id='pos_product_quantity${el.id}'>${el.quantity}</h4>`+
                    `</div></div></div>`;
            
            });
        });
    }else{
        $.post('../include/server.php', {getCategory:"defaultValue"}, (j)=>{
            data = JSON.parse(j);
            console.log(data);
       
            data.forEach(el => {
                if(el.category == e.value){
                    let processed =  el.category.replace(" ", '').toLowerCase(); 
                    main.innerHTML +=   `<div class='wrapper' data-id='${el.id}' onclick='display(this)'>`+
                    `<div class='background-div-per-item ${processed}-item'></div>`+
                    `<div class='wrapper-img-container'><img class='wrapper-img' src='../../img/uploaded/${el.image}'></div>`+
                    `<div>`+
                    `<div class='pos_top_menu'>`+
                    `<h4>${el.name}</h4>`+
                    `<h4>${el.category}</h4>`+
                    `</div><div class='pos_middle_menu'>`+
                    `<h4>Price: ${el.price}</h4>`+
                    `</div><div class='pos_bottom_menu'>`+
                    `<h4>Quantity: </h4><h4 id='pos_product_quantity${el.id}'>${el.quantity}</h4>`+
                    `</div></div></div>`;
                }
            });
        });
    }
}