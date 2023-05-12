function submitReceipt(e){
    let body = document.querySelector("#pos_data_table");
    let cash = document.querySelector("#cash_in_hand");
    let paymentMethod = document.querySelector("#payment_method").value;
    let total = document.querySelector("#pos_total");
    let id, name, quantity, price;
    let pricePerProduct;
    let tax;
    let success = false;
    let reference = generateRandomString();
    if(((cash.value >= total.value) && (cash.value!="")) || (paymentMethod == "gcash" || paymentMethod == "other")){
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
                            $.post('../include/server.php', {product_id:id, product_name:name, product_quantity:quantity, product_price:price, product_price_per_item: pricePerProduct, product_tax:tax, product_payment_method:paymentMethod, reference_id:reference}, (e)=>{
                                
                            });
                            break;                        
                    }
                    success = true;
                    i++;
                })
            }
            
            alert("Success");
            
        });
    }else{
        alert("You dont have enough cash.");
    }
    if(success){
        if(paymentMethod == "cash" && !(total.value == cash.value)){
            let sum = (parseInt(cash.value)-parseInt(total.value));
            alert("Change is: Php "+sum);
        }
        cash.value = "";
        total.value = "0";
        for(let i = body.childNodes.length-1;i>0;i--){
            if(i!=0){
                body.childNodes[i].remove();
            }
        }
    }
}

function getDataWithDate(needDate){
    $.post('../include/server.php', {need_date:needDate}, (e)=>{
        console.log("Hellow")
        console.log(JSON.parse(e));
        buildChart(JSON.parse(e));
    });
}