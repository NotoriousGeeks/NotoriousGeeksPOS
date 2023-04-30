<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="stylesheet" href="styles.css">
    <?php
      require_once "../functions/functions.inc.php";
      require_once "../functions/db.inc.php";

      $sql = "SELECT * FROM products";
      $result = mysqli_query($conn, $sql);
      
    ?>

    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script>
      google.charts.load('current', {'packages':['bar']});
      google.charts.setOnLoadCallback(drawChart);
    
      function drawChart() {
        let data = google.visualization.arrayToDataTable([
          ['Month', 'Coffee Sales', 'Expenses', 'Profit'],
          <?php
            $month = array("Jan","Feb","Mar","Apr","May","June","July","Aug","Sept","Oct","Nov","Dec");
            $i=0;
            while($row = mysqli_fetch_assoc($result)){
              echo "[";
              $price = $row["price"];
              $quantity = $row["quantity"];
              $sold = $row["sold"];
              echo "'$month[$i]',$price,$quantity,$sold";
             
              if($i<11){
                echo "],";
              }else{
                echo "]";
              }
               $i++;
          }
      ?>
        ]);
    
        let options = {
          chart: {
            title: 'Kopi Cold Brew Products Performance: Coffee Sales, Expenses, and Profit',
            subtitle: 'January - December 2023',
          },
          bars: 'vertical',
          vAxis: {format: 'decimal'},
          height: 400,
          colors: ['#8d6e63', '#bcaaa4', '#3e2723']
        };
    
        let chart = new google.charts.Bar(document.getElementById('chart_div'));
    
        chart.draw(data, google.charts.Bar.convertOptions(options));
    
        let btns = document.getElementById('btn-group');
    
        btns.onclick = function (e) {
    
          if (e.target.tagName === 'BUTTON') {
            options.vAxis.format = e.target.id === 'none' ? '' : e.target.id;
            chart.draw(data, google.charts.Bar.convertOptions(options));
          }
        }
      }
    </script>
    

</head>
<body>
    <div id="chart_div" class="chart"></div>

</body>
</html>