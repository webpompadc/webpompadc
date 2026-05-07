<!DOCTYPE html>
<html>

<head>
  <title>Monitoring Pompa Air</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      margin: 0;
      padding: 20px;
    }

    h2 {
      margin-bottom: 10px;
    }

    .container {
      max-width: 1200px;
      margin: auto;
    }

    .card {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      margin-bottom: 20px;
    }

    .flex {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }

    .flex .card {
      flex: 1;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th {
      background: #007bff;
      color: white;
    }

    th,
    td {
      padding: 10px;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }

    input,
    button {
      padding: 10px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    button {
      background: #007bff;
      color: white;
      cursor: pointer;
    }

    button:hover {
      background: #0056b3;
    }
  </style>
</head>

<body>

  <div class="container">

    <h2>💧 Monitoring Sistem Pompa Air</h2>

    <!-- SETPOINT -->
    <div class="card">
      <h3>Setpoint Control</h3>
      <form action="/setpoint" method="POST">
        <?php echo csrf_field(); ?>
        <input type="number" name="setpoint" placeholder="Masukkan setpoint" required>
        <button type="submit">Kirim</button>
      </form>
    </div>

    <!-- GRAFIK -->
    <div class="card">
      <h3>Grafik Debit Air (PI vs Non-PI)</h3>
      <canvas id="chartDebit"></canvas>
    </div>

    <!-- TABEL -->
    <div class="card">
      <h3>Data Sensor</h3>
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Debit</th>
            <th>Arus</th>
            <th>Setpoint</th>
            <th>Non-PI</th>
            <th>Waktu</th>
          </tr>
        </thead>
        <tbody id="data-table"></tbody>
      </table>
    </div>

  </div>

  <script>
    const ctx = document.getElementById('chartDebit').getContext('2d');

    let chart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: [],
        datasets: [{
            label: 'PI (Dengan Kontrol)',
            data: [],
            borderWidth: 3,
            tension: 0.4,
            pointRadius: 3
          },
          {
            label: 'Non-PI (Tanpa Kontrol)',
            data: [],
            borderWidth: 3,
            tension: 0.4,
            pointRadius: 1
          },
          {
            label: 'Setpoint (Target)',
            data: [],
            borderDash: [10, 5],
            borderWidth: 3
          }
        ]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'top'
          },
          title: {
            display: true,
            text: 'Perbandingan Kinerja PI vs Non-PI terhadap Setpoint'
          }
        }
      }
    });

    function loadData() {
      fetch('http://127.0.0.1:8000/data-json')
        .then(res => res.json())
        .then(data => {

          let labels = [];
          let debit = [];
          let nonpi = [];
          let setpoint = [];

          data.forEach(item => {
            labels.push(item.created_at.substring(11, 19));
            debit.push(item.debit);
            nonpi.push(item.nonpi ?? 0);
            setpoint.push(item.setpoint);
          });

          chart.data.labels = labels.reverse();
          chart.data.datasets[0].data = debit.reverse();
          chart.data.datasets[1].data = nonpi.reverse();
          chart.data.datasets[2].data = setpoint.reverse();
          chart.update();

          let table = document.getElementById('data-table');
          table.innerHTML = "";

          data.forEach((item, index) => {
            table.innerHTML += `
  <tr>
    <td>${index+1}</td>
    <td>${item.debit}</td>
    <td>${item.arus}</td>
    <td>${item.setpoint}</td>
    <td>${item.nonpi ?? 0}</td>
    <td>${item.created_at.substring(11,19)}</td>
  </tr>`;
          });

        });
    }

    loadData();
    setInterval(loadData, 3000);
  </script>

</body>

</html>
<?php /**PATH C:\xampp\htdocs\webpompadc\resources\views/data.blade.php ENDPATH**/ ?>