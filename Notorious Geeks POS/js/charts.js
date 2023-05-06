google.charts.load('current', {'packages':['bar']});
      google.charts.setOnLoadCallback(drawChart);
    
      function drawChart() {
        let data = google.visualization.arrayToDataTable([
          ['Month', 'Coffee Sales', 'Expenses', 'Profit'],
          ['January', 1000, 350, 300 ],
          ['February', 1500, 400, 700],
          ['March', 500, 50, 150],
          ['April', 700, 200, 100],
          ['May', 1000, 400, 200],
          ['June', 1170, 460, 250],
          ['July', 660, 1120, 300],
          ['August', 1030, 540, 350],
          ['September', 900, 480, 300],
          ['October', 1000, 500, 400],
          ['November', 1500, 580, 900],
          ['December', 2500, 700, 1500]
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