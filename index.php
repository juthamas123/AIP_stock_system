<?php
session_start();
require_once __DIR__ . '/db_connect.php';

if (!isset($_SESSION['user'])) header('Location: login.php');

// ✅ ดึงข้อมูลสินค้าทั้งหมดจากฐานข้อมูลก่อนใช้
$stmt = $pdo->query("SELECT product_name, price, remaining FROM products ORDER BY product_id ASC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ✅ สรุปมูลค่าทั้งหมดในสต็อก
$totalValue = 0;
foreach($products as $p) {
  $qty = $p['remaining'] ?? 0; // ใช้ remaining เป็นจำนวนคงเหลือ
  $price = $p['price'] ?? 0;
  $totalValue += $price * $qty;
}

// ✅ คำนวณจำนวนสินค้าที่ใกล้หมด (<10 ชิ้น)
$low = 0;
foreach($products as $p){
  $qty = $p['remaining'] ?? 0;
  if($qty < 10) $low++;
}

// ✅ ยอดขายจำลอง
$monthlySales = [18000, 21000, 25000, 22000, 27000, 32000];
$months = ["ม.ค.", "ก.พ.", "มี.ค.", "เม.ย.", "พ.ค.", "มิ.ย."];

// ✅ ดึงผลรวมคงเหลือแต่ละหมวด (ใช้ในกราฟ + การ์ด)
$stmt = $pdo->query("
  SELECT 
      SUM(CASE WHEN product_name LIKE '%แผ่นรั้ว%' THEN remaining ELSE 0 END) AS total_fence,
      SUM(CASE WHEN product_name LIKE '%เสา%' THEN remaining ELSE 0 END) AS total_pole,
      SUM(CASE WHEN product_name LIKE '%ทับหลัง%' THEN remaining ELSE 0 END) AS total_roof,
      SUM(CASE WHEN product_name LIKE '%กันดิน%' THEN remaining ELSE 0 END) AS total_soil
  FROM products
");
$totals = $stmt->fetch(PDO::FETCH_ASSOC);

$totalFence = $totals['total_fence'] ?? 0;
$totalPole  = $totals['total_pole'] ?? 0;
$totalRoof  = $totals['total_roof'] ?? 0;
$totalSoil  = $totals['total_soil'] ?? 0;
?>
<?php
// ✅ ดึงยอดรวมจาก stock



// ✅ ดึงยอดรวมการจองจาก products
$stmtReserved = $pdo->query("
    SELECT 
        SUM(CASE WHEN product_name LIKE '%แผ่นรั้ว%' THEN reserved ELSE 0 END) AS reserved_fence,
        SUM(CASE WHEN product_name LIKE '%เสา%' THEN reserved ELSE 0 END) AS reserved_pole,
        SUM(CASE WHEN product_name LIKE '%ทับหลัง%' THEN reserved ELSE 0 END) AS reserved_roof,
        SUM(CASE WHEN product_name LIKE '%กันดิน%' THEN reserved ELSE 0 END) AS reserved_soil
    FROM products
");
$reservedTotals = $stmtReserved->fetch(PDO::FETCH_ASSOC);

// ✅ ดึงยอดรวม "จำนวนสต็อกจริง" (column: stock)
$stmtStock = $pdo->query("
    SELECT 
        SUM(CASE WHEN product_name LIKE '%แผ่นรั้ว%' THEN stock ELSE 0 END) AS stockFence,
        SUM(CASE WHEN product_name LIKE '%เสา%' THEN stock ELSE 0 END) AS stockPole,
        SUM(CASE WHEN product_name LIKE '%ทับหลัง%' THEN stock ELSE 0 END) AS stockRoof,
        SUM(CASE WHEN product_name LIKE '%กันดิน%' THEN stock ELSE 0 END) AS stockSoil
    FROM products
");
$stockTotals = $stmtStock->fetch(PDO::FETCH_ASSOC);

$stockFence = $stockTotals['stockFence'] ?? 0;
$stockPole  = $stockTotals['stockPole'] ?? 0;
$stockRoof  = $stockTotals['stockRoof'] ?? 0;
$stockSoil  = $stockTotals['stockSoil'] ?? 0;


$stmt = $pdo->query("SELECT id, username, email, role FROM admin_users");
$admins = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>


<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard - AIP</title>
  <base href="http://<?php echo $_SERVER['HTTP_HOST']; ?>/AIP_stock_system/">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
/* ✅ ทำให้กราฟแท่งและวงกลมเท่ากัน */


    body { background: #f0f2f5; font-family: "Prompt", sans-serif; }

    /* 🔹 Sidebar */
    .sidebar {
      height: 100vh;
      background: #ffffff;
      border-right: 1px solid #e0e0e0;
      padding-top: 1rem;
      position: fixed;
      top: 0;
      left: 0;
      width: 250px;
      transition: transform 0.3s ease;
      z-index: 1050;
    }

    /* ซ่อน sidebar บนมือถือเริ่มต้น */
    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
      }
      .sidebar.show {
        transform: translateX(0);
      }
    }

    .sidebar h5 {
      font-weight: bold;
      padding: 0 1rem;
      margin-bottom: 1rem;
    }
    .sidebar a {
      display: block;
      padding: 0.8rem 1rem;
      color: #333;
      text-decoration: none;
      border-radius: 0.5rem;
      margin: 0.2rem 0;
      transition: 0.2s;
    }
    .sidebar a.active, .sidebar a:hover {
      background: #198754;
      color: #fff;
    }

    .sidebar a.logout {
      color: #e53935 !important;
      font-weight: 600;
    }
    .sidebar a.logout:hover {
      background: #e53935 !important;
      color: #fff !important;
      border-radius: 0 50px 50px 0;
    }

    /* 🔹 Main Content */
    .col-md-10 {
      margin-left: 250px;
      transition: margin-left 0.3s ease;
    }
    @media (max-width: 768px) {
      .col-md-10 {
        margin-left: 0 !important;
      }
    }



    /* 🔹 Overlay */
    #overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.4);
      z-index: 1040;
    }
    #overlay.show { display: block; }

    .card-box {
      border-radius: 1rem;
      background: #fff;
      padding: 1.5rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      transition: transform 0.2s;
    }
    .card-box:hover { transform: translateY(-5px); }
    .chart-card {
      background: #fff;
      padding: 1.5rem;
      border-radius: 1rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .welcome-box {
      background: linear-gradient(135deg, #198754, #2eb87d);
      color: #fff;
      padding: 1.5rem;
      border-radius: 1rem;
      margin-bottom: 1.5rem;
    }

#stockPieChart {
  transform: scale(0.3);
  transform-origin: center center;
  display: block;
  margin: 7 auto;
}


  </style>
</head>

<body>

<!-- ✅ ปุ่ม Toggle -->
<button class="btn btn-success" id="toggleSidebar">
  <i class="fa-solid fa-bars"></i>
</button>

<div class="container-fluid">
  <div class="row">

    <!-- ✅ Sidebar -->
    <div class="col-md-2 sidebar">
      <h5><i class="fa-solid fa-cubes me-2"></i> STOCK </h5>
      <a href="index.php" class="active"><i class="fa-solid fa-chart-line me-2"></i> Dashboard</a>
      <a href="products.php"><i class="fa-solid fa-boxes-stacked me-2"></i> สต็อกสินค้า</a>
      <a href="add_product.php"><i class="fa-solid fa-circle-plus me-2"></i> เพิ่มสินค้า</a>
      <a href="delete_product.php"><i class="fa-solid fa-trash-can me-2"></i> ลบสินค้า</a>
      <a href="edit_product.php"><i class="fa-solid fa-edit me-2"></i> แก้ไขสินค้า</a>
      <a href="edit_reserved.php"><i class="fa-solid fa-edit me-2"></i> เพิ่ม/ลด การจอง</a>
      <a href="orders.php"><i class="fa-solid fa-list me-2"></i> รายการสั่งซื้อ/ออเดอร์</a>
      <a href="shipping_manage.php"><i class="fa-solid fa-truck-fast me-2"></i> คิวขนส่ง</a>
      <a href="users.php"><i class="fa-solid fa-users me-2"></i> ผู้ใช้ระบบ(User)</a>
      <a href="admin_users.php"><i class="fa-solid fa-users me-2"></i> ผู้ใช้ระบบ(Admin)</a>
      <a href="profile.php"><i class="fa-solid fa-user me-2"></i> โปรไฟล์</a>
      <a href="admin_contact.php"><i class="fa-solid fa-envelope me-2"></i> ติดต่อ</a>
      <a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket me-2"></i> ออกจากระบบ</a>
    </div>

    <!-- ✅ Main Content -->


      <div class="container-fluid">
    <div class="col-md-10 p-4">
        <div class="welcome-box d-flex justify-content-between align-items-center">
            <div>
                <h3>📊 ยินดีต้อนรับกลับมา!</h3>
                <p>สวัสดี <strong><?php echo $_SESSION['user']; ?></strong> | ข้อมูลคลังสินค้าของคุณอัปเดตล่าสุด</p>
            </div>
            <i class="fa-solid fa-hand-wave fa-2x"></i>
        </div>
 

          <!-- ✅ เนื้อหา -->

        <div class="text-end mb-3">
            <a href="index.php" class="btn btn-outline-success btn-sm">🔄 รีเฟรชข้อมูล</a>
        </div>
<!-- ✅ Dashboard Summary Section -->
<div class="row mt-4 mb-4 g-3">

  <!-- 🧱 จำนวนแผ่นรั้ว -->
  <div class="col-md-3">
    <div class="card text-center shadow-lg border-0" style="background: #e3f2fd; border-radius: 18px;">
      <div class="card-body">
        <i class="fa-solid fa-cubes mb-2" style="font-size: 35px; color: #0d6efd;"></i>
        <h6 class="fw-bold text-primary">จำนวนแผ่นรั้วคงเหลือทั้งหมด</h6>
        <h3 class="fw-bold mt-2 text-dark"><?= number_format($totalFence) ?></h3>
      </div>
    </div>
  </div>

  <!-- 🚧 จำนวนเสา -->
  <div class="col-md-3">
    <div class="card text-center shadow-lg border-0" style="background: #fff3cd; border-radius: 18px;">
      <div class="card-body">
        <i class="fa-solid fa-triangle-exclamation mb-2" style="font-size: 35px; color: #ffc107;"></i>
        <h6 class="fw-bold text-warning">จำนวนเสาคงเหลือทั้งหมด</h6>
        <h3 class="fw-bold mt-2 text-dark"><?= number_format($totalPole) ?></h3>
      </div>
    </div>
  </div>

  <!-- 💰 จำนวนทับหลัง -->
  <div class="col-md-3">
    <div class="card text-center shadow-lg border-0" style="background: #d1e7dd; border-radius: 18px;">
      <div class="card-body">
        <i class="fa-solid fa-cubes mb-2" style="font-size: 35px; color: #198754;"></i>
        <h6 class="fw-bold text-success">จำนวนทับหลังคงเหลือทั้งหมด</h6>
        <h3 class="fw-bold mt-2 text-dark"><?= number_format($totalRoof) ?></h3>
      </div>
    </div>
  </div>

  <!-- 📊 จำนวนแผ่นกันดิน -->
  <div class="col-md-3">
    <div class="card text-center shadow-lg border-0" style="background: #f8d7da; border-radius: 18px;">
      <div class="card-body">
        <i class="fa-solid fa-chart-column mb-2" style="font-size: 35px; color: #dc3545;"></i>
        <h6 class="fw-bold text-danger">จำนวนแผ่นกันดินคงเหลือทั้งหมด</h6>
        <h3 class="fw-bold mt-2 text-dark"><?= number_format($totalSoil) ?></h3>
      </div>
    </div>
  </div>

</div>




     <!-- ✅ ส่วนกราฟ -->
<div class="row g-4">
  <div class="col-lg-6">
    <div class="chart-card">
      <h5 class="mb-3"><i class="fa-solid fa-chart-column me-2"></i> จำนวนสินค้าคงคลัง</h5>
      <canvas id="productChart" height="200"></canvas>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="chart-card">
      <h5 class="mb-3"><i class="fa-solid fa-chart-pie me-2"></i> สัดส่วนมูลค่าสินค้า</h5>
      <canvas id="valueChart" height="200"></canvas>
    </div>
  </div>
</div>

<!-- ✅ เพิ่มตารางไว้ตรงนี้ (แทนการอยู่ข้างล่างสุด) -->
<div class="mt-4">
  <div class="card shadow-lg border-0 rounded-3">
    <div class="card-header bg-success text-white py-3 rounded-top-3">
      <h4 class="mb-0 text-center">
        <i class="fa-solid fa-users me-2"></i> ข้อมูลผู้ดูแลระบบ (Admin Users)
      </h4>
    </div>
    <div class="card-body p-4">
      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle text-center" id="adminUserTable">
          <thead class="table-dark">
            <tr>
              <th>รหัส (ID)</th>
              <th>ชื่อผู้ใช้</th>
              <th>อีเมล</th>
              <th>สิทธิ์การใช้งาน</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($admins as $admin): ?>
            <tr>
              <td><?= $admin['id'] ?></td>
              <td><?= htmlspecialchars($admin['username']) ?></td>
              <td><?= htmlspecialchars($admin['email']) ?></td>
              <td><span class="badge bg-primary"><?= ucfirst($admin['role']) ?></span></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <div class="card-footer text-muted text-end bg-light">
      <small>แสดงผลผู้ใช้ทั้งหมดจากตาราง admin_users</small>
    </div>
  </div>
</div>

<!-- ✅ Overlay -->
<div id="overlay"></div>

<!-- ✅ Toggle Script -->
<script>
  const sidebar = document.querySelector('.sidebar');
  const overlay = document.getElementById('overlay');
  const toggleBtn = document.getElementById('toggleSidebar');

  toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('show');
    overlay.classList.toggle('show');
  });

  overlay.addEventListener('click', () => {
    sidebar.classList.remove('show');
    overlay.classList.remove('show');
  });
</script>



<!-- REMOVE the duplicate "Charts" row block you added near the bottom (the one that contains another <canvas id="productChart"> and <canvas id="stockPieChart">).
     Then PLACE THIS SCRIPT BLOCK just before </body> (Chart.js is already loaded earlier in your file). -->

<script>
  // ---------------------------
  // กราฟแท่ง: จำนวนสินค้าคงคลัง (จาก remaining)
  // ---------------------------
  (function(){
    const el = document.getElementById('productChart');
    if (el) {
      new Chart(el.getContext('2d'), {
        type: 'bar',
        data: {
          labels: ['แผ่นรั้วคงเหลือ', 'เสารั้วคงเหลือ', 'ทับหลังคงเหลือ', 'กันดินคงเหลือ'],
          datasets: [{
            label: 'จำนวนคงเหลือ',
            data: [
              <?= (int)$totalFence ?>,
              <?= (int)$totalPole ?>,
              <?= (int)$totalRoof ?>,
              <?= (int)$totalSoil ?>
            ],
            backgroundColor: ['#0d6efd', '#ffc107', '#198754', '#dc3545']
          }]
        },
        options: {
          responsive: true,
          plugins: {
            title: { display: true, text: 'จำนวนสินค้าคงเหลือทั้งหมด (remaining)', font: { size: 16 } },
            legend: { display: false }
          },
          scales: { y: { beginAtZero: true } }
        }
      });
    } else {
      console.warn('productChart canvas not found');
    }
  })();

  // ---------------------------
  // กราฟวงกลม: แสดง "สต็อกจริง" (จากฟิลด์ stock) บน canvas id="valueChart"
  // ---------------------------
  (function(){
    const el2 = document.getElementById('valueChart');
    if (el2) {
      new Chart(el2.getContext('2d'), {
        type: 'pie',
        data: {
          labels: ['แผ่นรั้ว', 'เสา', 'ทับหลัง', 'กันดิน'],
          datasets: [{
            label: 'จำนวนสต็อกจริง',
            data: [
              <?= (int)$stockFence ?>,
              <?= (int)$stockPole ?>,
              <?= (int)$stockRoof ?>,
              <?= (int)$stockSoil ?>
            ],
            backgroundColor: ['#0d6efd', '#ffc107', '#198754', '#dc3545']
          }]
        },
        options: {
          responsive: true,
          plugins: {
            title: { display: true, text: 'สัดส่วนจำนวนสต็อกจริง (จากฟิลด์ stock)', font: { size: 16 } },
            legend: { position: 'top' }
          }
        }
      });
    } else {
      console.warn('valueChart canvas not found (expected to use this for stock pie)');
    }
  })();
</script>




</body>
</html>
