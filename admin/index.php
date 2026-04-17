<?php 
include 'admin_header.php'; 
include 'config.php';

// Fetch counts
$totalProducts = $conn->query("SELECT COUNT(*) AS count FROM products")->fetch_assoc()['count'];
$totalCollections = $conn->query("SELECT COUNT(*) AS count FROM collecations")->fetch_assoc()['count'];
$totalUsers = $conn->query("SELECT COUNT(*) AS count FROM users")->fetch_assoc()['count'];

// Fetch recent products (limit 5)
$recentProducts = $conn->query("SELECT p.name AS product_name, c.name AS collection_name, p.price 
                                FROM products p 
                                JOIN collecations c ON p.C_id=c.C_id
                                ORDER BY p.P_id DESC LIMIT 5");

// Fetch recent users (limit 5)
$recentUsers = $conn->query("SELECT name, email, created_at FROM users ORDER BY id DESC LIMIT 5");

// User registration day-wise for last 30 days
$dates = [];
$registrations = [];
for ($i=29; $i>=0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $dates[] = date('d M', strtotime($date));
    
    $count = $conn->query("SELECT COUNT(*) AS count FROM users WHERE DATE(created_at)='$date'")->fetch_assoc()['count'];
    $registrations[] = (int)$count;
}
?>


<section class="view" id="view-dashboard" style="width: 80vw;margin-left: auto;">
  <h2>Welcome back, Admin</h2>
  <div class="grid-3">
    <div class="card kpi">
      <div class="kpi-label">Total Products</div>
      <div class="kpi-value" id="kpiProducts"><?= $totalProducts ?></div>
      <div class="kpi-sub">All collections</div>
    </div>
    <div class="card kpi">
      <div class="kpi-label">Collections</div>
      <div class="kpi-value" id="kpiCollections"><?= $totalCollections ?></div>
      <div class="kpi-sub">Total collections</div>
    </div>
    <div class="card kpi">
      <div class="kpi-label">Users</div>
      <div class="kpi-value" id="kpiUsers"><?= $totalUsers ?></div>
      <div class="kpi-sub">Registered users</div>
    </div>
  </div>

    <div class="card">
        <div class="card-header">
            <h3>User Registrations (Last 30 Days)</h3>
        </div>
        <canvas id="userChart" width="900" height="320"></canvas>
    </div>


  <div class="card">
    <div class="card-header between">
      <h3>Recent Products</h3>
    </div>
    <div class="table-wrap">
      <table class="table" id="recentProductsTable">
        <thead>
          <tr><th>#</th><th>Product</th><th>Collection</th><th>Price</th></tr>
        </thead>
        <tbody>
          <?php 
          $i=1;
          while($row = $recentProducts->fetch_assoc()){
              echo "<tr>
                      <td>{$i}</td>
                      <td>{$row['product_name']}</td>
                      <td>{$row['collection_name']}</td>
                      <td>\${$row['price']}</td>
                    </tr>";
              $i++;
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-header between">
      <h3>Recent Users</h3>
    </div>
    <div class="table-wrap">
      <table class="table" id="recentUsersTable">
        <thead>
          <tr><th>#</th><th>Name</th><th>Email</th><th>Joined</th></tr>
        </thead>
        <tbody>
          <?php 
          $i=1;
          while($row = $recentUsers->fetch_assoc()){
              echo "<tr>
                      <td>{$i}</td>
                      <td>{$row['name']}</td>
                      <td>{$row['email']}</td>
                      <td>{$row['created_at']}</td>
                    </tr>";
              $i++;
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('userChart').getContext('2d');
const userChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($dates) ?>,
        datasets: [{
            label: 'Users Registered',
            data: <?= json_encode($registrations) ?>,
            backgroundColor: 'rgba(46, 204, 113,0.2)',
            borderColor: 'rgba(46, 204, 113,1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive:true,
        plugins: { legend: { display: true } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>
