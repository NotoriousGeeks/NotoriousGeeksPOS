$.ajax('try.php', //RECEIVE DATA FROM SERVER/PHP
{
    success:function(data){
        alert("DONE");
        alert(data);
        
    },
    error: function() {
        alert('There was some error performing the AJAX call!');
    }
});

//SEND DATA TO SERVER/PHP
$.post('try2.php', { asim: "Asim" }, function(response) {
    alert(response);
});  
        

