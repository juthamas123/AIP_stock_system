<?php
session_start();
if (!isset($_SESSION['user'])) header('Location: login.php');

// ✅ เชื่อมฐานข้อมูล
require_once __DIR__ . '/db_connect.php';

// ✅ ดึงข้อมูลสินค้าทั้งหมด
$stmt = $pdo->query("SELECT * FROM products ORDER BY product_code ASC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ✅ ฟังก์ชันกรองสินค้าแต่ละหมวด
function filterCategory($products, $prefix) {
    return array_filter($products, fn($p) => strpos($p['product_code'], $prefix) === 0);
}

// ✅ หมวดหมู่สินค้า
$categories = [
    'fence' => ['label' => '🧱 แผ่นรั้วสำเร็จรูป', 'prefix' => 'AN'],
    'post15' => ['label' => '🪵 เสารั้ว (I15)', 'prefix' => 'AK'],
    'lintel' => ['label' => '🏗️ ทับหลัง', 'prefix' => 'AM'],
    'retaining' => ['label' => '🪨 แผ่นกันดิน', 'prefix' => 'AR'],
    'pile' => ['label' => '⚙️ เสาเข็ม (I18)', 'prefix' => 'AP']
];
?>
<?php
require_once __DIR__ . '/db_connect.php'; // ✅ เชื่อมต่อฐานข้อมูล

$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// ✅ ถ้ามีคำค้นหา → ดึงเฉพาะสินค้าที่ชื่อใกล้เคียง
if ($search !== "") {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_name LIKE ?");
    $stmt->execute(["%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY product_id ASC");
}
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard - AIP</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
body { background: #f0f2f5; font-family: "Prompt", sans-serif; }

/* Sidebar */
.sidebar-wrapper { position: fixed; top: 0; left: 0; height: 100vh; width: 250px; z-index: 1050; transition: transform 0.3s ease; }
@media (max-width: 991px) {
  .sidebar-wrapper { transform: translateX(-100%); }
  .sidebar-wrapper.show { transform: translateX(0); }
}


.sidebar { height: 100%; background: #ffffff; border-right: 1px solid #e0e0e0; padding-top: 1rem; overflow-y: auto; }
.sidebar h5 { font-weight: bold; padding: 0 1rem; margin-bottom: 1rem; color: #198754; }
.sidebar a { display: flex; align-items: center; padding: 0.8rem 1rem; color: #333; text-decoration: none; border-radius: 0 50px 50px 0; margin: 0.2rem 0; transition: 0.2s; }
.sidebar a i { margin-right: 10px; width: 20px; text-align: center; }
.sidebar a.active, .sidebar a:hover { background: #198754; color: #fff; }

/* Main Content */
.content-area { margin-left: 250px; padding: 20px; transition: margin-left 0.3s ease; }
.table-container { margin: 20px 0; background: #fff; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.06); overflow-x: auto; }
.product-tabs .nav-link { color: #555; font-weight: 500; border: none; border-bottom: 3px solid transparent; margin-right: 15px; padding: 10px 15px; transition: color 0.2s; }
.product-tabs .nav-link.active { color: #198754; border-bottom: 3px solid #198754; background-color: transparent; font-weight: 600; }
.product-tabs { border-bottom: 1px solid #e0e0e0; margin-bottom: 20px; }
.product-table { width: 100%; border-collapse: collapse; font-family: "Prompt", sans-serif; color: #333; font-size: 15px; min-width: 700px; }
.product-table thead { background-color: #f7f9fa; font-weight: 600; color: #555; }
.product-table th, .product-table td { padding: 12px 15px; text-align: center; border-bottom: 1px solid #eee; white-space: nowrap; }
.product-table tbody tr:hover { background-color: #f9fdf9; transition: 0.2s; }
.product-table td img { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; }
.stock { color: #4CAF50; font-weight: bold; }
.reserved { color: #FFA726; font-weight: bold; }
.sold { color: #E53935; font-weight: bold; }

/* ปุ่ม toggle */
#toggleSidebar {
  position: fixed;
  top: 10px;
  left: 10px;
  z-index: 1100;
  display: none;
}

/* Overlay */
#overlay {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.4);
  z-index: 1049;
}
#overlay.show { display: block; }

/* Responsive */
@media (max-width: 991px) {
  #toggleSidebar { display: block; }
  .sidebar-wrapper { transform: translateX(-100%); }
  .content-area { margin-left: 0; width: 100%; }
}

/* ปุ่มออกจากระบบสีแดง */
.sidebar a.logout {
  color: #e53935 !important;
  font-weight: 600;
  transition: 0.3s;
}
.sidebar a.logout i {
  color: #e53935;
}
.sidebar a.logout:hover {
  background: #e53935 !important;
  color: #fff !important;
  border-radius: 0.5rem;
}
.sidebar a.logout:hover i {
  color: #fff;
}

/* 🔹 Main Content */
.main-content {
  margin-left: 250px;
  padding: 30px;
  transition: margin-left 0.3s ease;
}

/* ปุ่ม toggle */
#toggleSidebar {
  position: fixed;
  top: 12px;
  left: 12px;
  z-index: 1200; /* ✅ เพิ่ม z-index ให้สูงกว่าทุกอย่าง */
  display: none;
  border-radius: 8px;
}

/* Overlay */
#overlay {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.4);
  z-index: 1100; /* ✅ อยู่ใต้ปุ่ม toggle */
}
#overlay.show { display: block; }

/* Sidebar */
.sidebar-wrapper {
  position: fixed;
  top: 0;
  left: 0;
  height: 100vh;
  width: 250px;
  z-index: 1150; /* ✅ อยู่ระหว่าง overlay กับปุ่ม */
  transition: transform 0.3s ease;
}
.sidebar-wrapper.hidden {
  transform: translateX(-100%);
}

/* Responsive */
@media (max-width: 991px) {
  #toggleSidebar { display: block; }
  .content-area { margin-left: 0; width: 100%; }
}
#closeSidebar {
  display: none;
  color: #e53935;
  font-size: 22px;
  position: absolute;
  right: 15px;
  top: 10px;
  cursor: pointer;
}
@media (max-width: 991px) { #closeSidebar { display: block; } }

</style>
</head>
<body>

<!-- ปุ่มเปิดเมนู -->
<button class="btn btn-success d-lg-none" id="toggleSidebar">
  <i class="fa-solid fa-bars"></i>
</button>

<!-- Overlay -->
<div id="overlay"></div>

<!-- Sidebar -->
<div class="sidebar-wrapper " id="sidebar">
    
<div class="sidebar">
  <h5><i class="fa-solid fa-cubes me-2"></i> STOCK</h5>
  <a href="index.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
  <a href="products.php" class="active"><i class="fa-solid fa-boxes-stacked"></i> สต็อกสินค้า</a>
  <a href="add_product.php"><i class="fa-solid fa-circle-plus me-2"></i> เพิ่มสินค้า</a>
  <a href="delete_product.php"><i class="fa-solid fa-trash-can me-2"></i> ลบสินค้า</a>
  <a href="edit_product.php"><i class="fa-solid fa-edit me-2"></i> แก้ไขสินค้า</a>
  <a href="edit_reserved.php"><i class="fa-solid fa-edit me-2"></i> เพิ่ม/ลด การจอง</a>
  <a href="orders.php"><i class="fa-solid fa-list me-2"></i> รายการสั่งซื้อ/ออดอร์</a>
  <a href="shipping_manage.php"><i class="fa-solid fa-truck-fast me-2"></i> คิวขนส่ง</a>
  <a href="users.php"><i class="fa-solid fa-users me-2"></i> ผู้ใช้ระบบ(User)</a>
  <a href="admin_users.php"><i class="fa-solid fa-users me-2"></i> ผู้ใช้ระบบ(Admin)</a>
  <a href="profile.php"><i class="fa-solid fa-user me-2"></i> โปรไฟล์</a>
  <a href="admin_contact.php"><i class="fa-solid fa-envelope me-2"></i> ติดต่อ</a>
  <a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket me-2"></i> ออกจากระบบ</a>
  
  
</div>
</div>

<!-- Content -->
<div class="content-area">

<ul class="nav nav-tabs product-tabs" id="productTab" role="tablist">
    <li class="nav-item">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#all">📦 สินค้าทั้งหมด</button>
    </li>
    <?php foreach ($categories as $id => $cat): ?>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#<?= $id ?>"><?= $cat['label'] ?></button>
        </li>
    <?php endforeach; ?>
</ul>
   <div class="text-end mb-3">
            <a href="products.php" class="btn btn-outline-success btn-sm">🔄 รีเฟรชข้อมูล</a>
        </div>

        <div class="d-flex justify-content-center mb-5">
  <form method="get" action="products.php" class="d-flex align-items-center shadow-sm p-3 bg-white rounded-pill" style="width: 500px;">
    <input 
      type="text" 
      name="search" 
      class="form-control border-0 rounded-pill me-2" 
      placeholder="🔍 ค้นหาสินค้า..." 
      style="background: #f9f9f9;"
      value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
    <button class="btn btn-success rounded-pill px-4" type="submit">
      <i class="fa fa-search me-1"></i> ค้นหา
    </button>
  </form>
</div>


<div class="tab-content">
<!-- ✅ สินค้าทั้งหมด -->
<div class="tab-pane fade show active" id="all">
    <div class="table-container">
        <table class="product-table">
            <thead>
                <tr>
                    <th>รูปภาพ</th>
                    <th>รหัสสินค้า</th>
                    <th>สินค้า</th>
                    <th>ราคา</th>
                    <th>สต็อก</th>
                    <th>จอง</th>
                    <th>คงเหลือ</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><img src="img/<?= htmlspecialchars($p['image_path'] ?: 'no_image.png') ?>" alt=""></td>
                    <td><?= htmlspecialchars($p['product_code']) ?></td>
                    <td><?= htmlspecialchars($p['product_name']) ?></td>
                    <td><?= number_format($p['price'], 2) ?></td>
                    <td class="stock"><?= $p['stock'] ?></td>
                    <td class="reserved"><?= $p['reserved'] ?></td>
                    <td class="sold"><?= $p['remaining'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ✅ สินค้าแยกตามหมวด -->
<?php foreach ($categories as $id => $cat): 
$filtered = filterCategory($products, $cat['prefix']); ?>
<div class="tab-pane fade" id="<?= $id ?>">
    <div class="table-container">
        <table class="product-table">
            <thead>
                <tr>
                    <th>รูปภาพ</th>
                    <th>รหัสสินค้า</th>
                    <th>สินค้า</th>
                    <th>ราคา</th>
                    <th>สต็อก</th>
                    <th>จอง</th>
                    <th>คงเหลือ</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($filtered)): ?>
                <tr><td colspan="7">ไม่มีข้อมูลในหมวดนี้</td></tr>
            <?php else: ?>
                <?php foreach ($filtered as $p): 
$image = $p['image_path'];
if (empty($image) || !file_exists("img/" . $image)) {
    $prefix = strtoupper(substr($p['product_code'], 0, 2));
    switch ($prefix) {
        case 'AN': $image = 'no1.jpg'; break;
        case 'AK': $image = 'no3.jpg'; break;
        case 'AM': $image = 'no7.jpg'; break;
        case 'AR': $image = 'no8.jpg'; break;
        case 'AP': $image = 'no4.png'; break;
        default:   $image = 'no6.jpg'; break;
    }
} ?>
<tr>
<td><img src="img/<?= htmlspecialchars($image) ?>" alt=""></td>
<td><?= htmlspecialchars($p['product_code']) ?></td>
<td><?= htmlspecialchars($p['product_name']) ?></td>
<td><?= number_format($p['price'], 2) ?></td>
<td class="stock"><?= $p['stock'] ?></td>
<td class="reserved"><?= $p['reserved'] ?></td>
<td class="sold"><?= $p['remaining'] ?></td>
</tr>
<?php endforeach; ?>
<?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endforeach; ?>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const sidebar = document.getElementById('sidebar');
const toggleBtn = document.getElementById('toggleSidebar');
const overlay = document.getElementById('overlay');

toggleBtn.addEventListener('click', () => {
  sidebar.classList.toggle('hidden');
  overlay.classList.toggle('show');
});
overlay.addEventListener('click', () => {
  sidebar.classList.add('hidden');
  overlay.classList.remove('show');
});
</script>


<script>
const sidebar = document.getElementById('sidebar');
const toggleBtn = document.getElementById('toggleSidebar');
const overlay = document.getElementById('overlay');

// ✅ เปิด/ปิด Sidebar
toggleBtn.addEventListener('click', () => {
  sidebar.classList.toggle('show');
  overlay.classList.toggle('show');
});

overlay.addEventListener('click', () => {
  sidebar.classList.remove('show');
  overlay.classList.remove('show');
});

closeBtn.addEventListener('click', () => {
  sidebar.classList.remove('show');
  overlay.classList.remove('show');
});

</script>

</body>
</html>
