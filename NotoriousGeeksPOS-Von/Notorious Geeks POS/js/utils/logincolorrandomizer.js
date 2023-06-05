let random = setInterval(()=>{
    let colors=["#cd5e3c", "#cd3c3c", "#783ccd", "#3c63cd", "#3ccdcb", "#3ccd71", "#191a24"];
    let color = colors[Math.floor(Math.random() * colors.length)];
    document.querySelector("body").style.backgroundColor = color;
    document.querySelector(".login-form").style.backgroundColor = color
}, 300000);
