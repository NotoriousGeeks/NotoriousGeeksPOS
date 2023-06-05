
function display(e){
    createNewData(e.getAttribute("data-id"));
    
}

function runOnce(){
    let table = document.createElement("table");
    table.setAttribute("id", "pos_data_table");
    let tableBody = document.querySelector(".display");
    let tr = document.createElement("tr");
    let tdName = document.createElement("td");
    let tdPrice = document.createElement("td");
    let tdQuantity = document.createElement("td");
    tdName.textContent = "Name";
    tdPrice.textContent = "Price";
    tdQuantity.textContent = "Quantity";
    tr.appendChild(tdName);
    tr.appendChild(tdQuantity);
    tr.appendChild(tdPrice);
    table.appendChild(tr);
    tableBody.appendChild(table);
}

function createNewData(e){
    let table = document.getElementById("pos_data_table");
    let tr = document.createElement("tr");
    let td = document.createElement("td");
    let tdPrice = document.createElement("td");
    let tdQuantity = document.createElement("td");
    $.post('../include/server.php', { id: e }, function(response) {
        let result = JSON.parse(response);
        let ifExist = document.getElementById(e);
        // let posTotal = document.querySelector("#pos_total");
        let receiptTotal = document.querySelector(".receipt-total");
        if(ifExist == null){
            td.textContent = result['name'];
            tdQuantity.textContent = 1 +" x";
            tdQuantity.setAttribute("id", result["id"]);
            tdPrice.textContent = "Php "+result["price"];
            tdPrice.setAttribute("id", "price"+result["id"]);
            tr.setAttribute("onclick", "minus(this)");
            tr.setAttribute("data-id", e);
            tr.appendChild(td);
            tr.appendChild(tdQuantity);
            tr.appendChild(tdPrice);
            table.appendChild(tr);
            // posTotal.value = Number(posTotal.value) + Number(result["price"]);
            receiptTotal.textContent = Number(receiptTotal.textContent) + Number(result["price"]);
        }else{
            let tdAddQuantity = document.getElementById(e);
            let tdProcessedQuantity = tdAddQuantity.textContent.split(" ");
            tdAddQuantity.textContent = (parseInt(tdProcessedQuantity[0])+1)+" x";
            
            let tdAddPrice = document.getElementById("price"+e);
            let tdProcessedPrice = tdAddPrice.textContent.split(" ");
            tdAddPrice.textContent = "Php "+ (parseInt(tdProcessedPrice[1]) + (parseInt(tdProcessedPrice[1]) / (parseInt(tdProcessedQuantity[0]))));
            // posTotal.value = (parseInt(posTotal.value) + parseInt(tdProcessedPrice[1])/tdProcessedQuantity[0]);
            receiptTotal.textContent = (parseInt(receiptTotal.textContent) + parseInt(tdProcessedPrice[1])/tdProcessedQuantity[0]);
        }
        let displayQuantity = document.querySelector("#pos_product_quantity"+e);
        displayQuantity.textContent = parseInt(displayQuantity.textContent) - 1;
    }); 
    
}

function minus(e){
        // let posTotal = document.querySelector("#pos_total");
        let receiptTotal = document.querySelector(".receipt-total");

        let tdPrice = document.getElementById("price"+e.getAttribute("data-id"));
        let tdQuantity = document.getElementById(e.getAttribute("data-id"));
        let tdProcessedQuantity = tdQuantity.textContent.split(" ");
        let tdProcessedPrice = tdPrice.textContent.split(" ");
        let displayQuantity = document.querySelector("#pos_product_quantity"+e.getAttribute("data-id"));

        tdQuantity.textContent = (parseInt(tdProcessedQuantity[0]) - 1) + " x";
        tdPrice.textContent = "Php "+(parseInt(tdProcessedPrice[1]) - (parseInt(tdProcessedPrice[1]) / (parseInt(tdProcessedQuantity[0]))));
        // posTotal.value = (parseInt(posTotal.value) - parseInt(tdProcessedPrice[1])/tdProcessedQuantity[0]);
        receiptTotal.textContent = (parseInt(receiptTotal.textContent) - parseInt(tdProcessedPrice[1])/tdProcessedQuantity[0])
        displayQuantity.textContent = parseInt(displayQuantity.textContent) + 1;

        if(tdPrice.textContent == "Php 0" && tdQuantity.textContent == "0 x"){
            e.remove();
        }
}
function changeCashVisibility(e){
    e.value == "cash"?$("#cash_in_hand").css("display", "inline"):$("#cash_in_hand").css("display", "none");
}

function generateRandomString(strLength = 20) {
    let characters = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    let randomString = "";
    for (let i = 0; i < strLength; i++) {
        randomString += characters[(Math.floor(Math.random() * (characters.length - 1)))];
    }
    return randomString;
}

function printReceipt(){
    let printContents = document.getElementById("printReceipt");
    let printWindow = window.open('', '', 'left=0, top=0, width=800, height=500, toolbar=0, scrollbars=0, status=0');
    printWindow.document.write(printContents.innerHTML);
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
}

runOnce();
// let callMe = setTimeout(() => {
//     printReceipt();
// }, 2000);