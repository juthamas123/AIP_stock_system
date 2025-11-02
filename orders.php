<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "admin_dashboard";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// ✅ ลบออร์เดอร์
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_order'])) {
    $order_id = intval($_POST['delete_order']);
    $conn->query("DELETE FROM order_items WHERE order_id = $order_id");
    $conn->query("DELETE FROM orders WHERE order_id = $order_id");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ✅ อัปเดตสถานะออร์เดอร์
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = $_POST['order_status'];
    $stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE order_id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    $stmt->execute();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ✅ ดึงข้อมูลทั้งหมดของออร์เดอร์
$sql = "SELECT * FROM orders ORDER BY order_id DESC";
$result = $conn->query($sql);

// ✅ Map ชื่อสินค้า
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

// ✅ Map สถานะ
$all_statuses = [
    'pending' => '🕒 รอเช็คสินค้า',
    'processing' => '⏳ กำลังดำเนินการ/จอง',
    'shipped' => '🚚 กำลังจัดส่ง',
    'completed' => '✅ จัดส่งสำเร็จ',
    'cancelled' => '❌ ยกเลิก'
];

$status_colors = [
    'pending' => 'warning',
    'processing' => 'info',
    'shipped' => 'primary',
    'completed' => 'success',
    'cancelled' => 'danger'
];
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>รายการออร์เดอร์ - AIP</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
body { background:#f0f2f5; font-family:"Prompt",sans-serif; }
.sidebar { height:100vh; background:#fff; border-right:1px solid #ddd; position:fixed; width:240px; padding-top:1rem; }
.sidebar a { display:block; padding:.8rem 1rem; color:#333; text-decoration:none; border-radius:.5rem; margin:.2rem 0; }
.sidebar a.active,.sidebar a:hover { background:#198754; color:#fff; }
.content-wrapper { margin-left:260px; padding:40px 20px; }
.table th { background:#198754; color:white; }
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
<body>

<!-- ✅ Sidebar -->
<div class="sidebar">


        <h5><i class="fa-solid fa-cubes me-2"></i> STOCK </h5>
  <a href="index.php"><i class="fa-solid fa-chart-line me-2"></i> Dashboard</a>
      <a href="products.php"><i class="fa-solid fa-boxes-stacked me-2"></i> สต็อกสินค้า</a>
      <a href="add_product.php"><i class="fa-solid fa-circle-plus me-2"></i> เพิ่มสินค้า</a>
      <a href="delete_product.php"><i class="fa-solid fa-trash-can me-2"></i> ลบสินค้า</a>
      <a href="edit_product.php"><i class="fa-solid fa-edit me-2"></i> แก้ไขสินค้า</a>
      <a href="edit_reserved.php"><i class="fa-solid fa-edit me-2"></i> เพิ่ม/ลด การจอง</a>
        <a href="orders.php" class="active"><i class="fa-solid fa-file-invoice me-2"></i> รายการสั่งซื้อ/ออเดอร์</a>
      <a href="shipping_manage.php"><i class="fa-solid fa-truck-fast me-2"></i> คิวขนส่ง</a>
      <a href="users.php"><i class="fa-solid fa-users me-2"></i> ผู้ใช้ระบบ(User)</a>
      <a href="admin_users.php"><i class="fa-solid fa-users me-2"></i> ผู้ใช้ระบบ(Admin)</a>
      <a href="profile.php"><i class="fa-solid fa-user me-2"></i> โปรไฟล์</a>
      <a href="admin_contact.php"><i class="fa-solid fa-envelope me-2"></i> ติดต่อ</a>
      <a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket me-2"></i> ออกจากระบบ</a>

  
</div>

<!-- ✅ Content -->
<div class="content-wrapper">
<div class="content">
<h3 class="mb-4"><i class="fa-solid fa-box me-2"></i> รายการออร์เดอร์</h3>
   <div class="text-end mb-3">
            <a href="orders.php" class="btn btn-outline-success btn-sm">🔄 รีเฟรชข้อมูล</a>
        </div>
<div class="card p-3 shadow-sm">
  <div class="table-responsive">
    <table class="table table-bordered align-middle text-center">
      <thead>
        <tr>
          <th>ลำดับ</th>
          <th>วันที่</th>
          <th>ชื่อผู้ใช้</th>
          <th>รายการสินค้า</th>
          <th>หมายเหตุ</th>
          <th>สถานะ</th>
          <th>จัดการสินค้า</th>
          <th>ลบ</th>
        </tr>
      </thead>
<tbody>
<?php if ($result->num_rows > 0): $i=1; ?>
  <?php while ($order = $result->fetch_assoc()): ?>
    <?php
      // ✅ ตรวจสอบว่ามีสินค้าใน order_items หรือไม่
      $stmt = $conn->prepare("SELECT product_name, quantity FROM order_items WHERE order_id=?");
      $stmt->bind_param("i", $order['order_id']);
      $stmt->execute();
      $items = $stmt->get_result();
      if ($items->num_rows === 0) continue; // ❌ ไม่มีสินค้า -> ไม่แสดง
    ?>

    <tr>
      <td><?= $i++ ?></td>
      <td><?= date('d/m/Y', strtotime($order['order_date'])) ?></td>
      <td><?= htmlspecialchars($order['username'] ?? '-') ?></td>

      <!-- ✅ แสดงรายการสินค้า -->
      <td class="text-start">
        <?php 
          $productList = [];
          while ($item = $items->fetch_assoc()) {
              $code = trim($item['product_name']);
              $name = $product_name_map[$code] ?? $code;
              $qty  = intval($item['quantity']);

              // ✅ ข้ามสินค้าที่ชื่อว่า "ไม่มีรายการสินค้า" หรือว่าง
              if ($code === '' || $code === 'ไม่มีรายการสินค้า' || $name === 'ไม่มีรายการสินค้า') continue;

              $productList[] = "$code $name ($qty)";
          }

          // ✅ ถ้าไม่มีสินค้าจริงเลย (เช่นทุกตัวคือ "ไม่มีรายการสินค้า") → ข้ามทั้งออร์เดอร์
          if (count($productList) === 0) continue;

          // ✅ ถ้ามีแค่ 1 รายการ → แสดงบรรทัดเดียว
          if (count($productList) === 1) {
              echo htmlspecialchars($productList[0]);
          } 
          // ✅ ถ้ามีมากกว่า 1 → แสดงเป็นลิสต์
          else {
              echo "<ul class='mb-0'>";
              foreach ($productList as $p) echo "<li>" . htmlspecialchars($p) . "</li>";
              echo "</ul>";
          }
        ?>
      </td>

      <td><?= empty($order['coupon_code']) ? '-' : htmlspecialchars($order['coupon_code']) ?></td>
      <td>
        <form method="POST">
          <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
          <select name="order_status" class="form-select form-select-sm border-success mb-2" onchange="this.form.submit()">
            <?php foreach ($all_statuses as $key => $label): ?>
              <option value="<?= $key ?>" <?= ($key == strtolower($order['order_status'])) ? 'selected' : '' ?>>
                <?= $label ?>
              </option>
            <?php endforeach; ?>
          </select>
          <input type="hidden" name="update_status" value="1">
          <span class="badge bg-<?= $status_colors[strtolower($order['order_status'])] ?? 'secondary' ?>">
            <?= $all_statuses[strtolower($order['order_status'])] ?? 'ไม่ทราบ' ?>
          </span>
        </form>
      </td>
      <td>
        <a href="order_manage.php?id=<?= $order['order_id'] ?>" class="btn btn-primary btn-sm">
          🛠️ จัดการสินค้า
        </a>
      </td>
      <td>
        <form method="POST" onsubmit="return confirm('ลบออร์เดอร์นี้ทั้งหมดหรือไม่?');">
          <button type="submit" name="delete_order" value="<?= $order['order_id'] ?>" class="btn btn-danger btn-sm">
            🗑️ ลบ
          </button>
        </form>
      </td>
    </tr>
  <?php endwhile; ?>
<?php endif; ?>
</tbody>

    </table>
  </div>
</div>

<footer class="text-center mt-4">
  <small>© <?= date('Y') ?> ระบบจัดการสต็อกสินค้า | พัฒนาโดย <b>Juthamas</b></small>
</footer>

</div>
</div>
</body>
</html>
