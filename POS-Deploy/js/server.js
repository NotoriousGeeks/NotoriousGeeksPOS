function showToast(message, type = 'info') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.setAttribute('id', 'toast-container');
        document.body.appendChild(container);
    }
    
    let toast = document.createElement('div');
    toast.className = `toast-message toast-${type}`;
    toast.innerText = message;
    
    container.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.add('show');
    }, 10);
    
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => {
            toast.remove();
        }, 300);
    }, 3000);
}

// Stores pending transaction data while modal is open
let _pendingTransaction = null;

function submitReceipt(e){//pos.php
    let body = document.querySelector("#pos_data_table");
    let cashInput = document.querySelector("#receipt-cash-input");
    let cash = cashInput ? cashInput.value.trim() : "";
    let total = document.querySelector(".receipt-total").textContent;

    if (body.childNodes.length <= 1) {
        showToast("Receipt is empty. Please select products first.", "error");
        return;
    }

    if (cash === "" || isNaN(cash) || parseFloat(cash) < 0) {
        showToast("Please enter a valid Cash amount received.", "error");
        return;
    }

    if (parseFloat(cash) < parseFloat(total)) {
        showToast("Insufficient Cash", "error");
        return;
    }

    // Store transaction state for confirmation step
    let reference = generateRandomString();
    _pendingTransaction = { cash, total, reference };

    // Populate and show the modal
    document.getElementById("modal-total").textContent  = "Php " + parseFloat(total).toFixed(2);
    document.getElementById("modal-cash").textContent   = "Php " + parseFloat(cash).toFixed(2);
    document.getElementById("modal-change").textContent = "Php " + (parseFloat(cash) - parseFloat(total)).toFixed(2);
    document.getElementById("checkout-modal").style.display = "flex";
}

function cancelTransaction() {
    document.getElementById("checkout-modal").style.display = "none";
    _pendingTransaction = null;
}

function confirmTransaction() {
    if (!_pendingTransaction) return;

    let { cash, total, reference } = _pendingTransaction;
    let body = document.querySelector("#pos_data_table");
    let cashInput = document.querySelector("#receipt-cash-input");
    let id, name, quantity, price, pricePerProduct, tax;
    let success = false;

    // Update receipt sidebar with final values before printing
    document.querySelector(".receipt-money").textContent = parseFloat(cash).toFixed(2);
    document.querySelector(".receipt-change").textContent = (parseFloat(cash) - parseFloat(total)).toFixed(2);
    document.querySelector(".reference").textContent = "Reference ID: " + reference;

    // Hide modal
    document.getElementById("checkout-modal").style.display = "none";

    // Print receipt
    window.print();

    // Send AJAX for each product in the receipt
    body.childNodes.forEach((row) => {
        if (row.getAttribute("data-id")) {
            let i = 0;
            row.childNodes.forEach(() => {
                switch(i){
                    case 0:
                        name = row.childNodes[i].textContent;
                        break;
                    case 1:
                        let tempQuantity = row.childNodes[i].textContent.split(" ");
                        quantity = tempQuantity[0];
                        id = row.childNodes[i].getAttribute("id");
                        break;
                    case 2:
                        let tempPrice = row.childNodes[i].textContent.split(" ");
                        price = tempPrice[1];
                        pricePerProduct = price / quantity;
                        tax = price * .12;
                        $.post('includes/server.php', {product_id:id, product_name:name, product_quantity:quantity, product_price:price, product_price_per_item: pricePerProduct, reference_id:reference}, (e) => {
                            console.log(e);
                        });
                        break;
                }
                success = true;
                i++;
            });
        }
    });

    setTimeout(() => {
        if (success) {
            let sum = (parseFloat(cash) - parseFloat(total)).toFixed(2);
            showToast("Transaction complete! Change: Php " + sum, "success");
            if (cashInput) cashInput.value = "";
            document.querySelector(".receipt-total").textContent = "0";
            document.querySelector(".receipt-money").textContent = "0";
            document.querySelector(".receipt-change").textContent = "0";
            document.querySelector(".reference").textContent = "Reference ID:";
            for (let i = body.childNodes.length - 1; i > 0; i--) {
                body.childNodes[i].remove();
            }
        }
        _pendingTransaction = null;
    }, 1000);
}

function getDataWithDate(needDate){
    $.post('includes/server.php', {need_date:needDate}, (e)=>{
        let data = JSON.parse(e);
        buildChart(data);//chart.js
    });
}

function voidItem(reference_id, username, password, callback){
    let defaultValue = "account";
    $.post('includes/server.php', {accountValidation:defaultValue, username:username, password:password}, (authResponse)=>{
        if(authResponse.trim() === "1"){
            $.post('includes/server.php', {void:defaultValue, referenceid:reference_id}, (voidResponse)=>{
                if(voidResponse.trim() === "1"){
                    callback(true);
                } else {
                    callback(false, "Void database update failed.");
                }
            });
        }else{
            callback(false, "Invalid admin username or password.");
        }
    });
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
        $.post('includes/server.php', {getCategory:"defaultValue"}, (j)=>{
            data = JSON.parse(j);
            console.log(data);
    
            data.forEach(el => {
                
                    let processed =  el.category.replace(" ", '').toLowerCase(); 
                    main.innerHTML +=   `<div class='wrapper' data-id='${el.id}' onclick='display(this)'>`+
                    `<div class='background-div-per-item ${processed}-item'></div>`+
                    `<div class='wrapper-img-container'><img class='wrapper-img' src='img/uploaded/${el.image}'></div>`+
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
        $.post('includes/server.php', {getCategory:"defaultValue"}, (j)=>{
            data = JSON.parse(j);
            console.log(data);
       
            data.forEach(el => {
                if(el.category == e.value){
                    let processed =  el.category.replace(" ", '').toLowerCase(); 
                    main.innerHTML +=   `<div class='wrapper' data-id='${el.id}' onclick='display(this)'>`+
                    `<div class='background-div-per-item ${processed}-item'></div>`+
                    `<div class='wrapper-img-container'><img class='wrapper-img' src='img/uploaded/${el.image}'></div>`+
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

window.addEventListener('DOMContentLoaded', () => {
    let params = new URLSearchParams(window.location.search);
    if(params.get('success') === 'voidsuccess') {
        showToast("Transaction voided successfully and inventory updated.", "success");
    }
});