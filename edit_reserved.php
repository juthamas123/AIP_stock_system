<?php
session_start();
if (!isset($_SESSION['user'])) header('Location: login.php');

// ✅ เชื่อมต่อฐานข้อมูล
require_once __DIR__ . '/db_connect.php';

$err = '';
$ok = '';
$editItem = null;

// ✅ โหลดสินค้าใน dropdown
try {
    $stmt = $pdo->query("SELECT product_code, product_name FROM products ORDER BY product_name ASC");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $err = "❌ ข้อผิดพลาดในการดึงข้อมูลสินค้า: " . $e->getMessage();
    $products = [];
}

// ✅ เมื่อเลือกสินค้าเพื่อแก้ไข
if (isset($_GET['product_code']) && !$err) {
    $product_code = $_GET['product_code'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE product_code = ?");
        $stmt->execute([$product_code]);
        $editItem = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$editItem) {
            $err = "❌ ไม่พบสินค้ารหัสนี้ในฐานข้อมูล (รหัส: " . htmlspecialchars($product_code) . ")";
        }
    } catch (PDOException $e) {
        $err = "❌ ข้อผิดพลาดในการค้นหาสินค้า: " . $e->getMessage();
    }
}

// ✅ ฟังก์ชันอัปเดตจำนวนจองสินค้า (เพิ่ม/ลด)
function updateReserved($pdo, $product_code, $delta, &$err, &$ok, &$editItem) {
    $stmt = $pdo->prepare("SELECT stock, reserved FROM products WHERE product_code = ?");
    $stmt->execute([$product_code]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$item) {
        $err = "❌ ไม่พบสินค้านี้ในฐานข้อมูล";
        return;
    }

    $new_reserved = max(0, $item['reserved'] + $delta);
    $remaining = max(0, $item['stock'] - $new_reserved);

    $update = $pdo->prepare("UPDATE products SET reserved = ?, remaining = ? WHERE product_code = ?");
    $update->execute([$new_reserved, $remaining, $product_code]);

    if ($delta > 0)
        $ok = "✅ เพิ่มจำนวนจองสินค้า <b>$product_code</b> +$delta รายการ (รวมเป็น $new_reserved)";
    else
        $ok = "🗑️ ลดจำนวนจองสินค้า <b>$product_code</b> ".abs($delta)." รายการ (เหลือ $new_reserved)";

    if ($editItem && $editItem['product_code'] === $product_code) {
        $editItem['reserved'] = $new_reserved;
        $editItem['remaining'] = $remaining;
    }
}

// ✅ เมื่อกด “เพิ่มจำนวนจอง”
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_reserved']) && !$err) {
    $product_code = trim($_POST['product_code']);
    $add_reserved = intval($_POST['add_reserved']);
    if ($add_reserved < 0) $add_reserved = 0;
    updateReserved($pdo, $product_code, $add_reserved, $err, $ok, $editItem);
}

// ✅ เมื่อกด “ลดจำนวนจอง”
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reduce_reserved']) && !$err) {
    $product_code = trim($_POST['product_code']);
    $reduce_reserved = intval($_POST['reduce_reserved']);
    if ($reduce_reserved < 0) $reduce_reserved = 0;
    updateReserved($pdo, $product_code, -$reduce_reserved, $err, $ok, $editItem);
}
?>

<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1"> 
<title>เพิ่ม/ลด จำนวนจองสินค้า - AIP</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
body { background: #f0f2f5; font-family: "Prompt", sans-serif; overflow-x: hidden; }
.sidebar { position: fixed; height: 100vh; background: #fff; border-right: 1px solid #e0e0e0; padding-top: 1rem; width: 250px; z-index: 1050; transform: translateX(-100%); transition: transform 0.3s ease-in-out; }
.sidebar.show { transform: translateX(0); box-shadow: 0 0 10px rgba(0,0,0,0.2); }
.main-content { margin-left: 0; padding: 30px; transition: margin-left 0.3s ease; width: 100%; }
@media (min-width: 768px) { .sidebar { transform: translateX(0); position: fixed; } .main-content { margin-left: 250px; } #toggleSidebar { display: none !important; } #overlay { display: none !important; } }
.sidebar h5 { font-weight: bold; padding: 0 1rem; margin-bottom: 1rem; }
.sidebar a { display: block; padding: 0.8rem 1rem; color: #333; text-decoration: none; border-radius: 0.5rem; margin: 0.2rem 0; transition: 0.2s; }
.sidebar a.active, .sidebar a:hover { background: #198754; color: #fff; }
.welcome-box { background: linear-gradient(135deg, #198754, #2eb87d); color: #fff; padding: 1.5rem; border-radius: 1rem; margin-bottom: 1.5rem; }
.sidebar a.logout { color: #e53935 !important; font-weight: 600; }
.sidebar a.logout:hover { background: #e53935 !important; color: #fff !important; border-radius: 0.5rem; }
#toggleSidebar { position: fixed; top: 10px; left: 10px; z-index: 1100; border-radius: 8px; padding: 8px 12px; font-size: 18px; }
#overlay { display: none; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.4); z-index: 1040; }
#overlay.show { display: block; }
</style>
</head>
<body>

<button class="btn btn-success d-md-none" id="toggleSidebar"><i class="fa-solid fa-bars"></i></button>

<div class="container-fluid">
  <div class="row">
    <div class="sidebar" id="sidebar">

            <h5><i class="fa-solid fa-cubes me-2"></i> STOCK </h5>
      <a href="index.php"><i class="fa-solid fa-chart-line me-2"></i> Dashboard</a>
      <a href="products.php"><i class="fa-solid fa-boxes-stacked me-2"></i> สต็อกสินค้า</a>
      <a href="add_product.php"><i class="fa-solid fa-circle-plus me-2"></i> เพิ่มสินค้า</a>
      <a href="delete_product.php"><i class="fa-solid fa-trash-can me-2"></i> ลบสินค้า</a>
      <a href="edit_product.php"><i class="fa-solid fa-edit me-2"></i> แก้ไขสินค้า</a>
      <a href="edit_reserved.php" class="active"><i class="fa-solid fa-calendar-plus me-2"></i> เพิ่ม/ลด การจอง</a>
      <a href="orders.php"><i class="fa-solid fa-list me-2"></i> รายการสั่งซื้อ/ออเดอร์</a>
      <a href="shipping_manage.php"><i class="fa-solid fa-truck-fast me-2"></i> คิวขนส่ง</a>
      <a href="users.php"><i class="fa-solid fa-users me-2"></i> ผู้ใช้ระบบ(User)</a>
      <a href="admin_users.php"><i class="fa-solid fa-users me-2"></i> ผู้ใช้ระบบ(Admin)</a>
      <a href="profile.php"><i class="fa-solid fa-user me-2"></i> โปรไฟล์</a>
      <a href="admin_contact.php"><i class="fa-solid fa-envelope me-2"></i> ติดต่อ</a>
      <a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket me-2"></i> ออกจากระบบ</a>
    </div>

    <div class="col main-content">
      <div class="welcome-box">
        <h3><i class="fa-solid fa-calendar-plus me-2"></i> เพิ่ม/ลด จำนวนการจองสินค้า</h3>
        <p>เลือกสินค้าที่ต้องการเพิ่มหรือลดจำนวนการจอง</p>
      </div>

      <?php if($err): ?><div class="alert alert-danger"><?= $err ?></div><?php endif; ?>
      <?php if($ok): ?><div class="alert alert-success"><?= $ok ?></div><?php endif; ?>

      <form method="get" class="mb-4 card p-4">
        <label>เลือกรหัสสินค้า</label>
        <div class="input-group">
          <select name="product_code" class="form-select" required>
            <option value="">--- เลือกสินค้า ---</option>
            <?php foreach($products as $item): ?>
              <option value="<?= htmlspecialchars($item['product_code']); ?>" <?= (isset($_GET['product_code']) && $_GET['product_code'] === $item['product_code']) ? 'selected' : ''; ?>>
                <?= htmlspecialchars($item['product_code'].' - '.$item['product_name']); ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="btn btn-primary">ค้นหา</button>
        </div>
      </form>

      <?php if($editItem): ?>
      <form method="post" class="card p-4 shadow-sm">
        <input type="hidden" name="product_code" value="<?= htmlspecialchars($editItem['product_code']); ?>">
        <div class="row">
          <div class="col-md-4 mb-3">
            <label>ชื่อสินค้า</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($editItem['product_name']); ?>" readonly>
          </div>
          <div class="col-md-2 mb-3">
            <label>สต็อก</label>
            <input type="number" class="form-control" value="<?= htmlspecialchars($editItem['stock']); ?>" readonly>
          </div>
          <div class="col-md-2 mb-3">
            <label>จองอยู่</label>
            <input type="number" class="form-control" value="<?= htmlspecialchars($editItem['reserved']); ?>" readonly>
          </div>
          <div class="col-md-2 mb-3">
            <label>เพิ่ม (+)</label>
            <input type="number" name="add_reserved" class="form-control" min="0" value="0">
          </div>
          <div class="col-md-2 mb-3">
            <label>ลด (-)</label>
            <input type="number" name="reduce_reserved" class="form-control" min="0" value="0">
          </div>
        </div>
        <div class="text-end mt-3">
          <button type="submit" class="btn btn-success me-2"><i class="fa-solid fa-plus"></i> เพิ่ม</button>
          <button type="submit" class="btn btn-danger"><i class="fa-solid fa-minus"></i> ลด</button>
        </div>
      </form>
      <?php endif; ?>
    </div>
  </div>
</div>

<div id="overlay"></div>

<script>
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
const toggleBtn = document.getElementById('toggleSidebar');
toggleBtn.addEventListener('click', () => { sidebar.classList.toggle('show'); overlay.classList.toggle('show'); });
overlay.addEventListener('click', () => { sidebar.classList.remove('show'); overlay.classList.remove('show'); });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
