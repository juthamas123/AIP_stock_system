<?php
session_start();
if (!isset($_SESSION['user'])) header('Location: login.php');

// ✅ เชื่อมต่อฐานข้อมูล
require_once __DIR__ . '/db_connect.php';

$err = '';
$ok = '';
$editItem = null;

// ✅ ดึงสินค้าทั้งหมดไว้ใน Dropdown
try {
    $stmt = $pdo->query("SELECT product_code, product_name FROM products ORDER BY product_name ASC");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $err = "❌ ข้อผิดพลาดในการดึงข้อมูลสินค้า: " . $e->getMessage();
    $products = [];
}

// ✅ ถ้ามีการเลือกสินค้าเพื่อแก้ไข (หรือมีการ POST แต่การแก้ไขไม่สำเร็จ จะได้โหลดข้อมูลเดิมกลับมา)
if (isset($_GET['product_code']) || (isset($_POST['product_code']) && !isset($ok))) {
    $product_code = isset($_GET['product_code']) ? $_GET['product_code'] : $_POST['product_code'];
    
    // ดึงข้อมูลสินค้าล่าสุดเพื่อแสดงในฟอร์ม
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

// ✅ เมื่อผู้ใช้กดบันทึกการแก้ไข
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($err)) {
    $product_code = trim($_POST['product_code'] ?? '');
    $product_name = trim($_POST['product_name'] ?? '');
    $product_unit = trim($_POST['product_unit'] ?? '');
    $stock = intval($_POST['stock'] ?? 0);
    $price = floatval($_POST['price'] ?? 0);

    if (empty($product_code) || empty($product_name)) {
        $err = '⚠️ กรุณากรอกข้อมูลสินค้าให้ครบถ้วน';
    } else {
        try {
            // ✅ อัปเดตข้อมูลสินค้าในฐานข้อมูล
            // NOTE: สูตร remaining = (stock - reserved) จะถูกคำนวณอัตโนมัติจากฐานข้อมูล
            $stmt = $pdo->prepare("
                UPDATE products 
                SET product_name = ?, product_unit = ?, price = ?, stock = ?, remaining = (stock - reserved)
                WHERE product_code = ?
            ");
            $stmt->execute([$product_name, $product_unit, $price, $stock, $product_code]);

            $ok = "✅ อัปเดตข้อมูลสินค้า <b>" . htmlspecialchars($product_code) . "</b> เรียบร้อยแล้ว!";
            
            // โหลดข้อมูลล่าสุดกลับมาแสดงหลังการอัปเดตสำเร็จ
            $stmt = $pdo->prepare("SELECT * FROM products WHERE product_code = ?");
            $stmt->execute([$product_code]);
            $editItem = $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            $err = "❌ ข้อผิดพลาดในการอัปเดตข้อมูล: " . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1"> 
<title>แก้ไขสินค้า - AIP</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
/* ---------------------------------------------------- */
/* CSS ที่ปรับปรุงใหม่สำหรับ Responsive         */
/* ---------------------------------------------------- */
body { 
    background: #f0f2f5; 
    font-family: "Prompt", sans-serif; 
    overflow-x: hidden; /* ป้องกันการเลื่อนแนวนอนที่ไม่ต้องการ */
}

/* Sidebar: ตั้งค่าเริ่มต้นสำหรับมือถือ (Offcanvas) */
.sidebar {
  height: 100vh;
  background: #ffffff;
  border-right: 1px solid #e0e0e0;
  padding-top: 1rem;
  position: fixed;
  top: 0;
  left: 0;
  width: 250px;
  z-index: 1050; 
  /* ซ่อนโดย default */
  transform: translateX(-100%); 
  transition: transform 0.3s ease-in-out;
}

.sidebar.show {
  transform: translateX(0); /* แสดงเมื่อมีคลาส show */
  box-shadow: 0 0 10px rgba(0,0,0,0.2);
}

.main-content {
  margin-left: 0; /* เริ่มต้นด้วย 0 สำหรับมือถือ */
  padding: 30px;
  width: 100%; 
  min-height: 100vh;
}

/* Media Query สำหรับ Desktop/Tablet (ขนาด 768px ขึ้นไป) */
@media (min-width: 768px) {
  .sidebar {
    transform: translateX(0); /* แสดง Sidebar ถาวรบน Desktop */
    position: fixed;
  }
  .main-content {
    /* เว้นที่ว่างสำหรับ Sidebar 250px */
    margin-left: 250px; 
  }
  #toggleSidebar {
    /* ซ่อนปุ่ม Toggle บน Desktop */
    display: none !important; 
  }
}

/* ---------------------------------------------------- */
/* CSS ทั่วไป (คงไว้/ปรับเล็กน้อย)            */
/* ---------------------------------------------------- */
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
.welcome-box {
  background: linear-gradient(135deg, #198754, #2eb87d);
  color: #fff;
  padding: 1.5rem;
  border-radius: 1rem;
  margin-bottom: 1.5rem;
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
/* 🔹 ปุ่ม Toggle Sidebar */
#toggleSidebar {
  position: fixed;
  top: 10px;
  left: 10px;
  z-index: 1100;
  border-radius: 8px;
  padding: 8px 12px;
  font-size: 18px;
}

/* 🔹 Overlay มืดตอนเปิด Sidebar */
#overlay {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.4);
  z-index: 1040;
}
#overlay.show {
  display: block;
}

.card-box, .card {
  border-radius: 1rem;
  background: #fff;
  padding: 1.5rem;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
  transition: transform 0.2s;
}

/* ปรับปรุงการแสดงผลในฟอร์มบนมือถือ */
.row > div {
    padding-left: 0.5rem;
    padding-right: 0.5rem;
}
</style>
</head>
<body>
    <button class="btn btn-success d-md-none" id="toggleSidebar">
    <i class="fa-solid fa-bars"></i>
</button>

<div class="container-fluid">
    <div class="row">
        <div class="sidebar" id="sidebar"> 
        <h5><i class="fa-solid fa-cubes me-2"></i> STOCK</h5>
        <a href="index.php"><i class="fa-solid fa-chart-line me-2"></i> Dashboard</a>
        <a href="products.php"><i class="fa-solid fa-boxes-stacked me-2"></i> สต็อกสินค้า</a>
        <a href="add_product.php"><i class="fa-solid fa-circle-plus me-2"></i> เพิ่มสินค้า</a>
        <a href="delete_product.php"><i class="fa-solid fa-trash-can me-2"></i> ลบสินค้า</a>
        <a href="edit_product.php" class="active"><i class="fa-solid fa-edit me-2"></i> แก้ไขสินค้า</a>
        <a href="edit_reserved.php"><i class="fa-solid fa-calendar-plus me-2"></i> เพิ่ม/ลด การจอง</a>
        <a href="orders.php"><i class="fa-solid fa-list me-2"></i>  รายการสั่งซื้อ/ออดอร์</a>
        <a href="shipping_manage.php"><i class="fa-solid fa-truck-fast me-2"></i> คิวขนส่ง</a>
        <a href="users.php"><i class="fa-solid fa-users me-2"></i> ผู้ใช้ระบบ(User)</a>
        <a href="admin_users.php"><i class="fa-solid fa-users me-2"></i> ผู้ใช้ระบบ(Admin)</a>
        <a href="profile.php"><i class="fa-solid fa-user me-2"></i> โปรไฟล์</a>
        <a href="admin_contact.php"><i class="fa-solid fa-envelope me-2"></i> ติดต่อ</a>
        <a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket me-2"></i> ออกจากระบบ</a> 
    </div>

    <div class="col main-content">
        <div class="welcome-box">
            <h3><i class="fa-solid fa-pen-to-square me-2"></i> แก้ไขข้อมูลสินค้า</h3>
            <p>เลือกสินค้าที่ต้องการแก้ไขจากรายชื่อด้านล่าง</p>
        </div>

        <?php if($err): ?><div class="alert alert-danger"><?php echo $err; ?></div><?php endif; ?>
        <?php if($ok): ?><div class="alert alert-success"><?php echo $ok; ?></div><?php endif; ?>

        <form method="get" class="mb-4 card p-4">
            <label>เลือกรหัสสินค้า</label>
            <div class="input-group">
                <select name="product_code" class="form-select" required>
                    <option value="">--- เลือกสินค้า ---</option>
                    <?php foreach($products as $item): ?>
                        <option value="<?php echo htmlspecialchars($item['product_code']); ?>" 
                            <?php echo (isset($_GET['product_code']) && $_GET['product_code']===$item['product_code'])?'selected':''; ?>>
                            <?php echo htmlspecialchars($item['product_code'].' - '.$item['product_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary">ค้นหา</button>
            </div>
        </form>

        <?php if($editItem): ?>
        <form method="post" class="card p-4 shadow">
            <input type="hidden" name="product_code" value="<?php echo htmlspecialchars($editItem['product_code']); ?>">
            <div class="row">
                <div class="col-12 col-md-6 mb-3">
                    <label>ชื่อสินค้า</label>
                    <input type="text" name="product_name" class="form-control" value="<?php echo htmlspecialchars($editItem['product_name']); ?>" required>
                </div>
                <div class="col-12 col-md-3 mb-3">
                    <label>จำนวนในสต็อก</label>
                    <input type="number" name="stock" class="form-control" value="<?php echo htmlspecialchars($editItem['stock']); ?>" required min="0">
                </div>
                <div class="col-12 col-md-3 mb-3">
                    <label>หน่วย</label>
                    <input type="text" name="product_unit" class="form-control" value="<?php echo htmlspecialchars($editItem['product_unit']); ?>" required>
                </div>
                <div class="col-12 col-md-3 mb-3">
                    <label>ราคา (บาท)</label>
                    <input type="number" name="price" step="0.01" class="form-control" value="<?php echo htmlspecialchars($editItem['price']); ?>" required>
                </div>
                <div class="col-12 col-md-3 mb-3">
                    <label>จำนวนจองปัจจุบัน</label>
                    <input type="number" class="form-control" value="<?php echo htmlspecialchars($editItem['reserved']); ?>" readonly>
                </div>
                <div class="col-12 col-md-3 mb-3">
                    <label>สินค้าคงเหลือ (คำนวณ)</label>
                    <input type="number" class="form-control" value="<?php echo htmlspecialchars($editItem['remaining']); ?>" readonly>
                </div>
            </div>
            <div class="text-end mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-save me-2"></i> บันทึกการแก้ไข
                </button>
            </div>
        </form>
        <?php endif; ?>
    </div>
</div>
<div id="overlay"></div>

<script>
    const sidebar = document.getElementById('sidebar');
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
</body>
</html>