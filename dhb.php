<?php
session_start();

// If logout is clicked
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: FRUITZYDRINK.php"); // back to admin login
    exit();
}

// Optional: block access if not logged in
if (!isset($_SESSION['admin'])) {
    header("Location:admin.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
    body { display: flex; height: 100vh; background: #f8f9fa; }

    /* Sidebar */
    .sidebar {
      width: 220px;
      background: #fff;
      border-right: 1px solid #ddd;
      padding: 20px;
    }
    .sidebar h2 {
      color: #2c7a7b;
      margin-bottom: 20px;
    }
    .sidebar ul { list-style: none; }
    .sidebar ul li {
      padding: 12px;
      margin-bottom: 10px;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s;
    }
    .sidebar ul li:hover {
      background: #e6fffa;
    }

    /* Main Content */
    .main {
      flex: 1;
      padding: 30px;
    }
    .main h2 {
      margin-bottom: 20px;
      color: #333;
    }

    /* Chart container */
    .chart-container {
      width: 100%;
      max-width: 700px;
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      margin-bottom: 30px;
    }

    /* Orders Table */
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      overflow: hidden;
    }
    table th, table td {
      padding: 12px;
      border: 1px solid #ddd;
      text-align: left;
    }
    table th {
      background: #2c7a7b;
      color: #fff;
    }
    table tr:hover {
      background: #f1f1f1;
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
  <h2>Dashboard</h2>
  <ul>
    <li>Sales & Orders</li>
    <li>Settings</li>
    <li>
      <a href="FRUITZYDRINK.php?logout=true" style="color: red; text-decoration: none;">Logout</a>
    </li>
  </ul>
</div>


  <!-- Main Content -->
  <div class="main">
    <h2>Sales Overview</h2>
    <div class="chart-container">
      <canvas id="salesChart"></canvas>
    </div>

   <h2>Orders Overview</h2>
<table>
  <thead>
    <tr>
      <th>Order ID</th>
      <th>Fruit Juice</th>
      <th>Date</th>
      <th>Status</th>
      <th>Total</th>
    </tr>
  </thead>
  <tbody>
    <?php
      include 'db_connect.php';

      // query the orders table
$sql = "SELECT id, product_name, quantity, order_date, status,
               (quantity * price) AS total
        FROM orders
        ORDER BY order_date DESC";



      $result = mysqli_query($conn, $sql);

      if ($result && mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
              echo "<tr>
                      <td>#{$row['id']}</td>
                      <td>{$row['product_name']} x {$row['quantity']}</td>
                      <td>{$row['order_date']}</td>
                      <td>{$row['status']}</td>
                      <td>₱{$row['total']}</td>
                    </tr>";
          }
      } else {
          echo "<tr><td colspan='5'>No orders yet.</td></tr>";
      }
    ?>
  </tbody>
</table>


  </div>

  <script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['Mango', 'Strawberry', 'Lemon', 'Cucumber', 'Pineapple'],
        datasets: [{
          label: 'Top Fruit Juice Sales',
          data: [240, 139, 980, 390, 480],
          backgroundColor: [
            'orange', 'pink', 'yellow', 'green', 'gold'
          ],
          borderRadius: 6
        }]
      },
      options: {
        responsive: true,
        scales: {
          y: {
            beginAtZero: true,
            ticks: { stepSize: 200 }
          }
        }
      }
    });
  </script>
</body>
</html>
