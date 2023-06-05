
let time = document.querySelector(".time_setter");
time = setInterval(()=>{
    let d = new Date();
    const days = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
    let seconds = d.getSeconds() < 10?"0"+d.getSeconds():d.getSeconds();
    let minutes = d.getMinutes() < 10?"0"+d.getMinutes():d.getMinutes();
    let hours = d.getHours() < 10?"0"+d.getHours():d.getHours();
    let day = d.getDate() < 10?"0"+d.getDate():d.getDate();
    let month = d.getMonth() < 10?"0"+(d.getMonth()+1):d.getMonth()+1;
    document.querySelector(".time_setter").textContent = days[d.getDay()]+", "+d.getFullYear() +"/"+day+"/"+month+" "+hours+":"+minutes+":"+seconds;
},1000)


