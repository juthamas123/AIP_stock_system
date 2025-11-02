<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "admin_dashboard";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// ✅ รับค่า order_id
if (!isset($_GET['id'])) die("❌ ไม่พบหมายเลขออร์เดอร์");
$order_id = intval($_GET['id']);

$message = ""; // สำหรับแสดงผลข้อความสำเร็จ

// ✅ จัดการ POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_code = $_POST['product_code'] ?? '';
    $qty = intval($_POST['quantity'] ?? 0);

    // 📦 จองสินค้า → เพิ่ม reserved 
    if (isset($_POST['reserve'])) {
        // อัปเดต stock และ reserved ก่อน
        $conn->query("UPDATE products 
                      SET 
                        
                          reserved = reserved + $qty
                      WHERE product_code = '$product_code'");
        // อัปเดต remaining หลังจากนั้น
        $conn->query("UPDATE products 
                      SET remaining = GREATEST(stock - reserved, 0)
                      WHERE product_code = '$product_code'");

        $message = "✅ จองสินค้าและอัปเดตสต็อกเรียบร้อยแล้ว";
    }

    // ✂️ ตัดสต็อก → ลด stock และ reserved ด้วย
    if (isset($_POST['deduct'])) {
        $conn->query("UPDATE products 
                      SET 
                          stock = GREATEST(stock - $qty, 0),
                          reserved = GREATEST(reserved - $qty, 0)
                      WHERE product_code = '$product_code'");
        // อัปเดต remaining หลังจากนั้น
        $conn->query("UPDATE products 
                      SET remaining = GREATEST(stock - reserved, 0)
                      WHERE product_code = '$product_code'");

        $message = "✅ ตัดสต็อกเรียบร้อยแล้ว";
    }

    // 📝 แก้จำนวนสินค้าในออร์เดอร์
    if (isset($_POST['update_qty'])) {
        $conn->query("UPDATE order_items 
                      SET quantity = $qty 
                      WHERE order_id = $order_id 
                      AND product_name = '$product_code'");
        $message = "💾 อัปเดตจำนวนสินค้าเรียบร้อยแล้ว";
    }

    // 🗑️ ลบรายการสินค้า
    if (isset($_POST['delete_item'])) {
        $conn->query("DELETE FROM order_items 
                      WHERE order_id = $order_id 
                      AND product_name = '$product_code'");
        $message = "🗑️ ลบรายการสินค้าสำเร็จแล้ว";
    }
}


// ✅ ดึงข้อมูลออร์เดอร์
$order = $conn->query("SELECT * FROM orders WHERE order_id = $order_id")->fetch_assoc();
if (!$order) die("❌ ไม่พบข้อมูลออร์เดอร์");

$items = $conn->query("SELECT * FROM order_items WHERE order_id = $order_id");

// ✅ แปลงรหัสสินค้าเป็นชื่อ
$product_name_map = [
    'AN001' => 'แผ่นรั้วสำเร็จรูปแบบลิ่ม ขนาด 2.91',
    'AN003' => 'แผ่นรั้วสำเร็จรูปแบบเรียบ ขนาด 2.91',
    'AN002' => 'แผ่นรั้วสำเร็จรูปแบบลิ่ม ขนาด 2.42',
    'AN004' => 'แผ่นรั้วสำเร็จรูปแบบเรียบ ขนาด 2.42',
    'AM001' => 'ทับหลังครอบ 2.85',
    'AM003' => 'ทับหลังตัวที 2.91',
    'AM002' => 'ทับหลังครอบ 2.42',
    'AK001' => 'เสารั้วไอ15 2.00',
    'AK002' => 'เสารั้วไอ15 2.20',
    'AK003' => 'เสารั้วไอ15 2.50',
    'AK004' => 'เสารั้วไอ15 2.75',
    'AK005' => 'เสารั้วไอ15 3.00',
    'AK006' => 'เสารั้วไอ15 3.50',
    'AK007' => 'เสารั้วไอ15 4.00',
    'AK008' => 'เสารั้วไอ15 5.00',
    'AK009' => 'เสารั้วไอ15 6.00',
    'AP001' => 'เสาเข็มไอ18*18 2.00',
    'AP002' => 'เสาเข็มไอ18*18 3.00',
    'AP003' => 'เสาเข็มไอ18*18 4.00',
    'AP004' => 'เสาเข็มไอ18*18 5.00',
    'AP005' => 'เสาเข็มไอ18*18 6.00',
    'AR001' => 'แผ่นกันดิน ขนาด 1.00',
    'AR002' => 'แผ่นกันดิน ขนาด 1.42',
    'AR003' => 'แผ่นกันดิน ขนาด 2.00',
    'AR004' => 'แผ่นกันดิน ขนาด 2.42',
    'AR005' => 'แผ่นกันดิน ขนาด 2.91',
    'AR006' => 'แผ่นกันดิน ขนาด 3.00',
    'AR007' => 'แผ่นกันดิน ขนาด 3.50',
];
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>จัดการออร์เดอร์ #<?= $order_id ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
body {
  background: #f0f2f5;
  font-family: "Prompt", sans-serif;
}
.container {
  max-width: 1000px;
  margin-top: 40px;
  background: #fff;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
.table th {
  background-color: #198754;
  color: white;
}
.alert-success {
  background-color: #d1e7dd;
  color: #0f5132;
  border: 1px solid #badbcc;
  border-radius: 8px;
  padding: 10px;
}
</style>
</head>
<body>

<div class="container">
  <h3><i class="fa-solid fa-gear me-2"></i> จัดการออร์เดอร์ #<?= $order_id ?></h3>
  <p>
    ผู้สั่งซื้อ: <b><?= htmlspecialchars($order['username']) ?></b> |
    วันที่: <?= date('d/m/Y', strtotime($order['order_date'])) ?>
  </p>

  <?php if ($message): ?>
    <div class="alert-success mb-3 text-center fw-bold">
      <?= htmlspecialchars($message) ?>
    </div>
  <?php endif; ?>

  <table class="table table-bordered align-middle text-center">
    <thead>
      <tr>
        <th>รหัสสินค้า</th>
        <th>ชื่อสินค้า</th>
        <th>จำนวน</th>
        <th>จัดการ</th>
        <th>ลบ</th>
      </tr>
    </thead>
    <tbody>
    <?php if ($items->num_rows > 0): ?>
      <?php while ($it = $items->fetch_assoc()): 
        $code = $it['product_name'];
        $name = $product_name_map[$code] ?? $code;
      ?>
      <tr>
        <td><?= htmlspecialchars($code) ?></td>
        <td><?= htmlspecialchars($name) ?></td>
        <td>
          <form method="POST" class="d-inline-block">
            <input type="hidden" name="product_code" value="<?= $code ?>">
            <input type="number" name="quantity" value="<?= $it['quantity'] ?>" class="form-control form-control-sm d-inline-block text-center" style="width:80px">
            <button type="submit" name="update_qty" class="btn btn-info btn-sm mt-1">💾 บันทึก</button>
          </form>
        </td>
        <td>
          <form method="POST" class="d-inline-block">
            <input type="hidden" name="product_code" value="<?= $code ?>">
            <input type="hidden" name="quantity" value="<?= $it['quantity'] ?>">
            <button type="submit" name="reserve" class="btn btn-warning btn-sm">📦 จอง</button>
            <button type="submit" name="deduct" class="btn btn-success btn-sm">✂️ ตัดสต็อก</button>
          </form>
        </td>
        <td>
          <form method="POST" onsubmit="return confirm('ต้องการลบสินค้ารายการนี้หรือไม่?');">
            <input type="hidden" name="product_code" value="<?= $code ?>">
            <button type="submit" name="delete_item" class="btn btn-danger btn-sm">🗑️ ลบ</button>
          </form>
        </td>
      </tr>
      <?php endwhile; else: ?>
      <tr><td colspan="5" class="text-muted">ไม่มีสินค้าในออร์เดอร์นี้</td></tr>
    <?php endif; ?>
    </tbody>
  </table>

  <a href="orders.php" class="btn btn-secondary mt-3">
    <i class="fa-solid fa-arrow-left"></i> กลับหน้ารายการออร์เดอร์
  </a>
</div>

</body>
</html>
