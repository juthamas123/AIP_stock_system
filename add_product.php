<?php 
session_start(); 
if (!isset($_SESSION['user'])) header('Location: add_product.php');

// ✅ เชื่อมฐานข้อมูล
require_once __DIR__ . '/db_connect.php';

// ✅ รายการสินค้า (เดิม)
$product_list = [
// แผ่นรั้ว
    ['code' => 'AN001', 'name' => 'แผ่นรั้วสำเร็จรูปแบบลิ่ม ขนาด 2.91 เมตร', 'unit' => 'แผ่น'],
    ['code' => 'AN002', 'name' => 'แผ่นรั้วสำเร็จรูปแบบลิ่ม ขนาด 2.42 เมตร', 'unit' => 'แผ่น'],
    ['code' => 'AN003', 'name' => 'แผ่นรั้วสำเร็จรูปแบบเรียบ ขนาด 2.91 เมตร', 'unit' => 'แผ่น'],
    ['code' => 'AN004', 'name' => 'แผ่นรั้วสำเร็จรูปแบบเรียบ ขนาด 2.42 เมตร', 'unit' => 'แผ่น'],
    // เสาไอ15
    ['code' => 'AK001', 'name' => 'เสารั้วไอ15*15*2.00 เมตร', 'unit' => 'ต้น'],
    ['code' => 'AK002', 'name' => 'เสารั้วไอ15*15*2.20 เมตร', 'unit' => 'ต้น'],
    ['code' => 'AK003', 'name' => 'เสารั้วไอ15*15*2.50 เมตร', 'unit' => 'ต้น'],
    ['code' => 'AK004', 'name' => 'เสารั้วไอ15*15*2.75 เมตร', 'unit' => 'ต้น'],
    ['code' => 'AK005', 'name' => 'เสารั้วไอ15*15*3.00 เมตร', 'unit' => 'ต้น'],
    ['code' => 'AK006', 'name' => 'เสารั้วไอ15*15*3.50 เมตร', 'unit' => 'ต้น'],
    ['code' => 'AK007', 'name' => 'เสารั้วไอ15*15*4.00 เมตร', 'unit' => 'ต้น'],
    ['code' => 'AK008', 'name' => 'เสารั้วไอ15*15*5.00 เมตร', 'unit' => 'ต้น'],
    ['code' => 'AK009', 'name' => 'เสารั้วไอ15*15*6.00 เมตร', 'unit' => 'ต้น'],
    // เสาไอ18
    ['code' => 'AP001', 'name' => 'เสาเข็มไอ18*18*2.00 เมตร', 'unit' => 'ต้น'],
    ['code' => 'AP002', 'name' => 'เสาเข็มไอ18*18*3.00 เมตร', 'unit' => 'ต้น'],
    ['code' => 'AP003', 'name' => 'เสาเข็มไอ18*18*4.00 เมตร', 'unit' => 'ต้น'],
    ['code' => 'AP004', 'name' => 'เสาเข็มไอ18*18*5.00 เมตร', 'unit' => 'ต้น'],
    ['code' => 'AP005', 'name' => 'เสาเข็มไอ18*18*6.00 เมตร', 'unit' => 'ต้น'],
    // ทับหลัง
    ['code' => 'AM001', 'name' => 'ทับหลังครอบ ขนาด 2.85 เมตร', 'unit' => 'ตัว'],
    ['code' => 'AM002', 'name' => 'ทับหลังครอบ ขนาด 2.42 เมตร', 'unit' => 'ตัว'],
    ['code' => 'AM003', 'name' => 'ทับหลังตัวที ขนาด 2.91 เมตร', 'unit' => 'ตัว'],
    // กันดิน
    ['code' => 'AR001', 'name' => 'แผ่นกันดิน ขนาด 1.00 เมตร', 'unit' => 'แผ่น'],
    ['code' => 'AR002', 'name' => 'แผ่นกันดิน ขนาด 1.42 เมตร', 'unit' => 'แผ่น'],
    ['code' => 'AR003', 'name' => 'แผ่นกันดิน ขนาด 2.00 เมตร', 'unit' => 'แผ่น'],
    ['code' => 'AR004', 'name' => 'แผ่นกันดิน ขนาด 2.42 เมตร', 'unit' => 'แผ่น'],
    ['code' => 'AR005', 'name' => 'แผ่นกันดิน ขนาด 2.91 เมตร', 'unit' => 'แผ่น'],
    ['code' => 'AR006', 'name' => 'แผ่นกันดิน ขนาด 3.00 เมตร', 'unit' => 'แผ่น'],
    ['code' => 'AR007', 'name' => 'แผ่นกันดิน ขนาด 3.50 เมตร', 'unit' => 'แผ่น'],
];

// ✅ เพิ่ม/อัปเดตสินค้า
$err = ''; $ok = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_code = trim($_POST['product_code'] ?? '');
    $product_name = trim($_POST['product_name'] ?? '');
    $product_unit = trim($_POST['product_unit'] ?? '');
    $stock = intval($_POST['stock'] ?? 0);
    $price = floatval($_POST['price'] ?? 0);

    if (empty($product_code) || empty($product_name) || $stock <= 0) {
        $err = "⚠️ กรุณาเลือกสินค้าและระบุจำนวนที่ถูกต้อง";
    } else {
        try {
            $check = $pdo->prepare("SELECT * FROM products WHERE product_code = ?");
            $check->execute([$product_code]);
            if ($check->rowCount() > 0) {
                $stmt = $pdo->prepare("UPDATE products SET stock = stock + ?, remaining = (stock - reserved) WHERE product_code = ?");
                $stmt->execute([$stock, $product_code]);
                $ok = "✅ อัปเดตจำนวนสินค้า <b>$product_name</b> (+$stock $product_unit)";
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO products (product_code, product_name, product_unit, price, stock, reserved, remaining)
                    VALUES (?, ?, ?, ?, ?, 0, ?)
                ");
                $stmt->execute([$product_code, $product_name, $product_unit, $price, $stock, $stock]);
                $ok = "✅ เพิ่มสินค้าใหม่เรียบร้อยแล้ว: <b>$product_name</b> ($product_code) จำนวน $stock $product_unit";
            }
        } catch (PDOException $e) {
            $err = "❌ เกิดข้อผิดพลาด: " . $e->getMessage();
        }
    }
}
?>

<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>เพิ่มสินค้า - AIP</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
body {
    background: #f0f2f5;
    font-family: "Prompt", sans-serif;
}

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
.sidebar.hidden {
    transform: translateX(-100%);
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
.sidebar a.logout i {
    color: #e53935;
}
.sidebar a.logout:hover {
    background: #e53935 !important;
    color: #fff !important;
}

/* 🔹 Main Content */
.main-content {
    margin-left: 250px;
    padding: 30px;
    transition: margin-left 0.3s ease;
}
@media (max-width: 991px) {
    .main-content {
        margin-left: 0;
    }
}

/* 🔹 ปุ่ม Toggle */
#toggleSidebar {
    position: fixed;
    top: 10px;
    left: 10px;
    z-index: 1100;
}

/* 🔹 Overlay */
#overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 1040;
}
#overlay.show {
    display: block;
}

/* 🔹 กล่อง */
.welcome-box {
    background: linear-gradient(135deg, #198754, #2eb87d);
    color: #fff;
    padding: 1.5rem;
    border-radius: 1rem;
    margin-bottom: 1.5rem;
}
</style>
</head>

<body>
<!-- 🔹 ปุ่มเปิดเมนู (เฉพาะมือถือ) -->
<button class="btn btn-success d-lg-none" id="toggleSidebar">
    <i class="fa-solid fa-bars"></i>
</button>

<!-- 🔹 Overlay -->
<div id="overlay"></div>

<div class="sidebar ">
 

      <h5><i class="fa-solid fa-cubes me-2"></i> STOCK</h5>
  <a href="index.php"><i class="fa-solid fa-chart-line me-2"></i> Dashboard</a>
  <a href="products.php"><i class="fa-solid fa-boxes-stacked me-2"></i> สต็อกสินค้า</a>
    <a href="add_product.php" class="active"><i class="fa-solid fa-circle-plus"></i> เพิ่มสินค้า</a>
  <a href="delete_product.php"><i class="fa-solid fa-trash-can me-2"></i> ลบสินค้า</a>
  <a href="edit_product.php"><i class="fa-solid fa-edit me-2"></i> แก้ไขสินค้า</a>
  <a href="edit_reserved.php"><i class="fa-solid fa-cart-plus me-2"></i> เพิ่ม/ลด การจอง</a>
  <a href="orders.php"><i class="fa-solid fa-list me-2"></i> รายการสั่งซื้อ/ออเดอร์</a>
  <a href="shipping_manage.php"><i class="fa-solid fa-truck-fast me-2"></i> คิวขนส่ง</a>
  <a href="users.php"><i class="fa-solid fa-users me-2"></i> ผู้ใช้ระบบ(User)</a>
  <a href="admin_users.php"><i class="fa-solid fa-user-shield me-2"></i> ผู้ใช้ระบบ(Admin)</a>
  <a href="profile.php"><i class="fa-solid fa-user me-2"></i> โปรไฟล์</a>
  <a href="admin_contact.php"><i class="fa-solid fa-envelope me-2"></i> ติดต่อ</a>
  <a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket me-2"></i> ออกจากระบบ</a>  
</div>

<div class="main-content">
    <div class="welcome-box">
        <h3><i class="fa-solid fa-plus-circle me-2"></i> เพิ่มสินค้าใหม่</h3>
        <p>กรุณาเลือกสินค้าและระบุจำนวนเพื่อเพิ่มเข้าคลัง</p>
    </div>

    <?php if($err): ?><div class="alert alert-danger"><?php echo $err; ?></div><?php endif; ?>
    <?php if($ok): ?><div class="alert alert-success"><?php echo $ok; ?></div><?php endif; ?>

    <form method="post" class="card p-4 p-md-5">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>รหัสสินค้า (SKU)</label>
                <select class="form-select" id="product_code" name="product_code" required>
                    <option value="" selected disabled>--- เลือกสินค้า ---</option>
                    <?php foreach ($product_list as $p): ?>
                        <option value="<?= htmlspecialchars($p['code']); ?>" data-name="<?= htmlspecialchars($p['name']); ?>" data-unit="<?= htmlspecialchars($p['unit']); ?>">
                            <?= htmlspecialchars($p['code']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>ชื่อสินค้า</label>
                <input type="text" id="product_name_display" class="form-control" readonly>
                <input type="hidden" name="product_name" id="product_name">
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-md-6 mb-3">
                <label>จำนวนที่เพิ่มในคลัง</label>
                <input type="number" name="stock" class="form-control" value="1" min="1" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>หน่วยนับ</label>
                <input type="text" id="product_unit_display" class="form-control" readonly>
                <input type="hidden" name="product_unit" id="product_unit">
            </div>
        </div>

        <input type="hidden" name="price" value="0">
        <div class="text-end mt-3">
            <button type="submit" class="btn btn-success"><i class="fa-solid fa-save me-2"></i> บันทึกสินค้า</button>
        </div>
    </form>
</div>

<!-- ตารางรหัสสินค้า -->
<h4 class="mt-5 mb-3 text-center" style="color: #198754;">ตารางดูรหัสสินค้า</h4>

<!-- ✅ ตารางอยู่ตรงกลางจอทั้งแนวนอน -->
<div class="d-flex justify-content-center mb-5">
    <div class="table-responsive shadow-sm" style="max-width: 800px; width: 100%;">
        <table class="table table-striped table-bordered table-hover align-middle text-center">
            <thead class="table-success">
                <tr>
                    <th style="width:150px;">รหัสสินค้า</th>
                    <th>ชื่อสินค้า</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($product_list as $p): ?>
                    <tr>
                        <td class="text-center fw-bold text-success"><?= htmlspecialchars($p['code']); ?></td>
                        <td><?= htmlspecialchars($p['name']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const codeSelect = document.getElementById('product_code');
    const nameInput = document.getElementById('product_name');
    const nameDisplay = document.getElementById('product_name_display');
    const unitInput = document.getElementById('product_unit');
    const unitDisplay = document.getElementById('product_unit_display');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('overlay');
    const toggleBtn = document.getElementById('toggleSidebar');

    // เปลี่ยนชื่อและหน่วยสินค้า
    codeSelect.addEventListener('change', function() {
        const selected = codeSelect.options[codeSelect.selectedIndex];
        nameInput.value = selected.dataset.name;
        nameDisplay.value = selected.dataset.name;
        unitInput.value = selected.dataset.unit;
        unitDisplay.value = selected.dataset.unit;
    });

    // เปิด/ปิด Sidebar
    toggleBtn.addEventListener('click', () => {
        sidebar.classList.toggle('hidden');
        overlay.classList.toggle('show');
    });
    overlay.addEventListener('click', () => {
        sidebar.classList.add('hidden');
        overlay.classList.remove('show');
    });
});
</script>
</body>
</html>
