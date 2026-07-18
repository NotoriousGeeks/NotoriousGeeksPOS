let xValues= [], yValues =[0,0,0,0,0,0,0];

let e = document.querySelector("#total-sales-drop-down");
getDataWithDate(e.value);
function buildChart(val){
    yValues = [0,0,0,0,0,0,0];
    let monday = 0, tuesday = 0, wednesday = 0, thursday = 0, friday = 0, saturday = 0, sunday = 0;
    val.forEach(element => {
        if(!element.void){
            switch(element.day){
                case "Monday":
                    monday += element.product_sales;
                    yValues[0] = monday;
                    break;
                case "Tuesday":
                    tuesday += element.product_sales;
                    yValues[1] = tuesday;
                    break;
                case "Wednesday":
                    wednesday += element.product_sales;
                    yValues[2] = wednesday;
                    break;
                case "Thursday":
                    thursday += element.product_sales;
                    yValues[3] = thursday;
                    break;
                case "Friday":
                    friday += element.product_sales;
                    yValues[4] = friday;
                    break;
                case "Saturday":
                    saturday += element.product_sales;
                    yValues[5] = saturday;
                    break;
                case "Sunday":
                    sunday += element.product_sales;
                    yValues[6] = sunday;
                    break;
            }
            xValues = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"]
        }
        
    });
    console.log(yValues);
    let barColors = ["grey", "whitesmoke","grey", "whitesmoke","grey", "whitesmoke","grey"];

    new Chart("myChart", {
    type: "bar",
    data: {
        labels: xValues,
        datasets: [{
        backgroundColor: barColors,
        data: yValues
        }]
    },
    options: {
        legend: {display: false},
        title: {
        display: true,
        text: "Weekly Sales"
        }
    }
    });
}

