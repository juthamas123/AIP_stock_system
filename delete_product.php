<?php
session_start();
if (!isset($_SESSION['user'])) header('Location: login.php');

// ---------------- เชื่อมฐานข้อมูล ----------------
require_once __DIR__ . '/db_connect.php'; // สมมติว่าไฟล์นี้มีอยู่จริง

$err = '';
$ok = '';

// ---------------- เมื่อมีการส่งฟอร์ม ----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_code = trim($_POST['product_code'] ?? '');
    $qty_remove = intval($_POST['qty_remove'] ?? 0);

    if (empty($product_code) || $qty_remove <= 0) {
        $err = '⚠️ กรุณาเลือกรหัสสินค้าและจำนวนที่ต้องการลบให้ถูกต้อง';
    } else {
        try {
            // ✅ ดึงข้อมูลสินค้าจากฐานข้อมูล
            $stmt = $pdo->prepare("SELECT stock, product_name, product_unit, reserved FROM products WHERE product_code = ?");
            $stmt->execute([$product_code]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$product) {
                $err = "❌ ไม่พบสินค้านี้ในฐานข้อมูล (รหัส: " . htmlspecialchars($product_code) . ")";
            } else {
                $current_stock = (int)$product['stock'];
                $current_reserved = (int)$product['reserved'];

                if ($current_stock < $qty_remove) {
                    $err = "❌ จำนวนสินค้าที่ต้องการลบมากกว่าที่มีในสต็อก (มีอยู่: $current_stock)";
                } else {
                    $new_stock = $current_stock - $qty_remove;
                    $new_remaining = max(0, $new_stock - $current_reserved); // คำนวณ remaining ใหม่

                    // ✅ อัปเดตจำนวนสินค้าใหม่
                    $stmt = $pdo->prepare("UPDATE products SET stock = ?, remaining = ? WHERE product_code = ?");
                    $stmt->execute([$new_stock, $new_remaining, $product_code]);
                    
                    $ok = "✅ ลบสินค้า <b>{$product['product_name']}</b> (รหัส: <b>" . htmlspecialchars($product_code) . "</b>) จำนวน $qty_remove {$product['product_unit']} เรียบร้อยแล้ว <br>คงเหลือ <b>$new_stock {$product['product_unit']}</b>";
                }
            }
        } catch (PDOException $e) {
             $err = "❌ ข้อผิดพลาดในการอัปเดตฐานข้อมูล: " . $e->getMessage();
        }
    }
}

// ✅ ดึงข้อมูลสินค้าทั้งหมด (ต้องดึงซ้ำหลังจาก POST เพื่อให้ตารางอัปเดต)
try {
    $stmt = $pdo->query("SELECT product_code, product_name, product_unit, stock FROM products ORDER BY product_name ASC");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // หากมีข้อผิดพลาดในการดึงข้อมูล จะแสดงข้อความแจ้งเตือน แต่หน้าเว็บจะยังทำงาน
    $err .= (empty($err) ? '' : '<br>') . "❌ ข้อผิดพลาดในการโหลดรายการสินค้า: " . $e->getMessage();
    $products = [];
}
?>
<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1"> 
    <title>ลบสินค้า - AIP</title>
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
    overflow-x: hidden;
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
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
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
            <a href="delete_product.php" class="active"><i class="fa-solid fa-trash-can me-2"></i> ลบสินค้า</a>
            <a href="edit_product.php"><i class="fa-solid fa-edit me-2"></i> แก้ไขสินค้า</a>
            <a href="edit_reserved.php"><i class="fa-solid fa-calendar-plus me-2"></i> เพิ่ม/ลดจำนวนจอง</a>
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
                <h3><i class="fa-solid fa-trash-can me-2"></i> ลบสินค้าออกจากสต็อก</h3>
                <p>เลือกสินค้าที่ต้องการลบจากคลัง และระบุจำนวน</p>
            </div>

            <?php if($err): ?><div class="alert alert-danger"><?php echo $err; ?></div><?php endif; ?>
            <?php if($ok): ?><div class="alert alert-success"><?php echo $ok; ?></div><?php endif; ?>

            <form method="post" class="card p-4 shadow">
                <div class="row">
                    <div class="col-12 col-md-6 mb-3">
                        <label for="product_code">รหัสสินค้า</label>
                        <select class="form-select" name="product_code" required>
                            <option value="">--- เลือกสินค้า ---</option>
                            <?php 
                            // ใช้การเลือกที่ตรงกับ product_code ที่ส่งมาจาก POST ในกรณีเกิด error
                            $selected_product = $_POST['product_code'] ?? '';
                            foreach ($products as $p): ?>
                                <option value="<?php echo htmlspecialchars($p['product_code']); ?>"
                                    <?php echo ($selected_product === $p['product_code']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($p['product_code']); ?> - 
                                    <?php echo htmlspecialchars($p['product_name']); ?> 
                                    (สต็อก: <?php echo htmlspecialchars($p['stock']); ?> <?php echo htmlspecialchars($p['product_unit']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <label for="qty_remove">จำนวนที่จะลบ</label>
                        <input type="number" class="form-control" name="qty_remove" min="1" value="<?php echo htmlspecialchars($_POST['qty_remove'] ?? 1); ?>" required>
                    </div>
                </div>
                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-danger"><i class="fa-solid fa-trash-can me-2"></i> ลบสินค้า</button>
                </div>
            </form>

            <h4 class="mt-5 mb-3 text-center" style="color: #dc3545;">รายการสินค้าทั้งหมด</h4>
            <div class="mx-auto"> 
                <div class="table-responsive card p-3 shadow-sm">
                    <table class="table table-striped table-bordered table-hover table-sm">
                        <thead class="table-danger text-center">
                            <tr>
                                <th>รหัสสินค้า</th>
                                <th>ชื่อสินค้า</th>
                                <th>จำนวนคงเหลือ</th>
                                <th>หน่วย</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $p): ?>
                                <tr>
                                    <td class="text-center fw-bold" style="color:#dc3545;"><?php echo htmlspecialchars($p['product_code']); ?></td>
                                    <td><?php echo htmlspecialchars($p['product_name']); ?></td>
                                    <td class="text-center"><?php echo htmlspecialchars($p['stock']); ?></td>
                                    <td class="text-center"><?php echo htmlspecialchars($p['product_unit']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
<div id="overlay"></div>

<script>
    // ใช้ ID ของ sidebar ที่เพิ่มเข้าไป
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