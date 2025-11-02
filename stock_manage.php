<?php
session_start();
require_once __DIR__ . '/db_connect.php';

// ------------------ ฟังก์ชันหลัก ------------------ //
$orderData = null;
$orderId = null;
$message = "";

// ✅ ดึงข้อมูลสินค้าในออเดอร์ตาม order_id
if (isset($_POST['fetch_order'])) {
    $orderId = intval($_POST['order_id']);
    $sql = "
        SELECT o.order_id, oi.product_name, oi.quantity,
               p.product_code, p.product_name AS full_name, p.stock, p.reserved, p.remaining
        FROM orders o
        JOIN order_items oi ON o.order_id = oi.order_id
        JOIN products p ON oi.product_name = p.product_code
        WHERE o.order_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$orderId]);
    $orderData = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (!$orderData) $message = "❌ ไม่พบข้อมูลออเดอร์หมายเลข $orderId";
}

// ✅ เพิ่มการจองสินค้า (เปลี่ยนสถานะ orders → processing)
if (isset($_POST['reserve_order'])) {
    $orderId = intval($_POST['order_id']);
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("SELECT product_name, quantity FROM order_items WHERE order_id=?");
        $stmt->execute([$orderId]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($items as $item) {
            $code = $item['product_name'];
            $qty = $item['quantity'];
            $update = $pdo->prepare("UPDATE products SET reserved = reserved + ?, remaining = remaining - ? WHERE product_code=?");
            $update->execute([$qty, $qty, $code]);
        }

        $pdo->prepare("UPDATE orders SET order_status='processing' WHERE order_id=?")->execute([$orderId]);
        $pdo->commit();
        $message = "✅ เพิ่มการจองสำหรับออเดอร์ #$orderId สำเร็จ!";
    } catch (Exception $e) {
        $pdo->rollback();
        $message = "❌ เกิดข้อผิดพลาดในการจอง: " . $e->getMessage();
    }
}

// ✅ ตัดสต็อกสินค้า (เปลี่ยนสถานะ orders → completed)
if (isset($_POST['deduct_order'])) {
    $orderId = intval($_POST['order_id']);
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("SELECT product_name, quantity FROM order_items WHERE order_id=?");
        $stmt->execute([$orderId]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($items as $item) {
            $code = $item['product_name'];
            $qty = $item['quantity'];
            $update = $pdo->prepare("UPDATE products SET stock = stock - ?, reserved = reserved - ? WHERE product_code=?");
            $update->execute([$qty, $qty, $code]);
        }

        $pdo->prepare("UPDATE orders SET order_status='completed' WHERE order_id=?")->execute([$orderId]);
        $pdo->commit();
        $message = "✅ ตัดสต็อกออเดอร์ #$orderId สำเร็จ!";
    } catch (Exception $e) {
        $pdo->rollback();
        $message = "❌ เกิดข้อผิดพลาดในการตัดสต็อก: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>จัดการสต็อกและออเดอร์ - AIP</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
body { font-family: "Prompt", sans-serif; background: #f0f2f5; }
.card { border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.08); }
.stock { color: #4CAF50; font-weight: bold; }
.reserved { color: #FFA726; font-weight: bold; }
.remaining { color: #E53935; font-weight: bold; }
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
</style>
</head>
<body class="p-4">

<div class="container">
  <h3 class="text-center mb-4"><i class="fa-solid fa-boxes me-2"></i> ระบบตัดสต็อกและการจองจากออเดอร์</h3>

  <?php if (!empty($message)): ?>
    <div class="alert alert-info text-center"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <!-- ฟอร์มค้นหา -->
  <div class="card p-3 mb-4">
    <form method="POST" class="d-flex justify-content-center">
      <input type="number" name="order_id" class="form-control w-25 me-2" placeholder="กรอกเลขออเดอร์ เช่น 63" required>
      <button type="submit" name="fetch_order" class="btn btn-success">
        <i class="fa-solid fa-search"></i> ดึงข้อมูลออเดอร์
      </button>
    </form>
  </div>

  <!-- แสดงผลรายการ -->
  <?php if ($orderData): ?>
  <div class="card p-4">
    <h5 class="mb-3">🧾 ออเดอร์ <?= htmlspecialchars($orderId) ?></h5>
    <table class="table table-bordered text-center">
      <thead class="table-success">
        <tr>
          <th>รหัสสินค้า</th>
          <th>ชื่อสินค้า</th>
          <th>จำนวน</th>
          <th>สต็อก</th>
          <th>จอง</th>
          <th>คงเหลือ</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orderData as $item): ?>
        <tr>
          <td><?= htmlspecialchars($item['oder_id']) ?></td>
          <td><?= htmlspecialchars($item['full_name']) ?></td>
          <td><?= htmlspecialchars($item['quantity']) ?></td>
          <td class="stock"><?= htmlspecialchars($item['stock']) ?></td>
          <td class="reserved"><?= htmlspecialchars($item['reserved']) ?></td>
          <td class="remaining"><?= htmlspecialchars($item['remaining']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="text-center mt-3">
      <form method="POST" class="d-inline">
        <input type="hidden" name="order_id" value="<?= $orderId ?>">
        <button type="submit" name="reserve_order" class="btn btn-warning">
          <i class="fa-solid fa-cart-plus"></i> เพิ่มการจอง
        </button>
      </form>
      <form method="POST" class="d-inline">
        <input type="hidden" name="order_id" value="<?= $orderId ?>">
        <button type="submit" name="deduct_order" class="btn btn-success">
          <i class="fa-solid fa-check"></i> ตัดสต็อก
        </button>
      </form>
    </div>
  </div>
  <?php endif; ?>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>
