<?php
// -------------------------- แสดง error เพื่อ debug --------------------------
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

session_start();



// -------------------------- เชื่อมต่อฐานข้อมูล --------------------------
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "admin_dashboard";

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("<h3 style='color:red;text-align:center;'>❌ Database connection failed: " . $e->getMessage() . "</h3>");
}

// -------------------------- จัดการการเพิ่ม / ลบ / แก้ไขสถานะ --------------------------
$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // ✅ เพิ่มคิวขนส่ง
    if ($action === 'add') {
        $day_th = $_POST['day_th'] ?? '';
        $date = $_POST['date'] ?? '';
        $sender = $_POST['sender'] ?? '';
        $buyer = $_POST['buyer'] ?? '';
        $status = $_POST['status'] ?? '';
        $remark = $_POST['remark'] ?? '';

        if ($day_th && $date && $sender && $buyer && $status) {
            $stmt = $pdo->prepare("INSERT INTO shipping_queue (day_th, date, sender, buyer, status, remark, created_at) 
                                   VALUES (:day_th, :date, :sender, :buyer, :status, :remark, NOW())");
            $stmt->execute([
                ':day_th' => $day_th,
                ':date' => $date,
                ':sender' => $sender,
                ':buyer' => $buyer,
                ':status' => $status,
                ':remark' => $remark
            ]);
            $_SESSION['status_message'] = "✅ เพิ่มคิวขนส่งวัน {$day_th} สำเร็จ!";
        } else {
            $_SESSION['status_message'] = "⚠️ กรุณากรอกข้อมูลให้ครบถ้วน";
        }
    }

    // ✅ ลบคิวขนส่ง
    if ($action === 'delete') {
        $id = (int)($_POST['queue_id'] ?? 0);
        $stmt = $pdo->prepare("DELETE FROM shipping_queue WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $_SESSION['status_message'] = "🗑️ ลบคิวขนส่ง #{$id} สำเร็จ!";
    }

    // ✅ อัปเดตสถานะ
    if ($action === 'update_status') {
        $id = (int)($_POST['queue_id'] ?? 0);
        $new_status = $_POST['new_status'] ?? '';

        if ($id && $new_status) {
            $stmt = $pdo->prepare("UPDATE shipping_queue SET status = :status WHERE id = :id");
            $stmt->execute([':status' => $new_status, ':id' => $id]);
            $_SESSION['status_message'] = "✅ อัปเดตสถานะคิว #{$id} เป็น '{$new_status}' สำเร็จ!";
        }
    }

    header("Location: " . basename(__FILE__));
    exit;
}

// -------------------------- โหลดข้อมูลทั้งหมดจากฐานข้อมูล --------------------------
$stmt = $pdo->query("SELECT * FROM shipping_queue ORDER BY id DESC");
$shipping_queue = $stmt->fetchAll(PDO::FETCH_ASSOC);

// -------------------------- Dropdown --------------------------
$senders = ['แจ็ค', 'วิคเตอร์', 'เอมมี่', 'ลีโอ', 'เจมส์', 'โทนี่'];
$days_th = ['จันทร์', 'อังคาร', 'พุธ', 'พฤหัสบดี', 'ศุกร์', 'เสาร์', 'อาทิตย์'];

// -------------------------- ฟังก์ชันสถานะสี --------------------------
function get_status_class($status)
{
    return match ($status) {
        'กำลังจัดส่ง' => 'bg-blue-200 text-blue-800',
        'จัดส่งสำเร็จ' => 'bg-green-200 text-green-800',
        'รอดำเนินการ' => 'bg-yellow-200 text-yellow-800',
        default => 'bg-gray-200 text-gray-600',
    };
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>จัดการคิวขนส่ง</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root {
    --primary-color: #198754;
    --sidebar-width: 250px;
}
body {
    font-family: 'Prompt', sans-serif;
    background: #f1f5f9;
    display: flex;
    margin: 0;
}
.sidebar-wrapper {
    width: var(--sidebar-width);
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: #fff;
    border-right: 1px solid #e0e0e0;
    box-shadow: 2px 0 8px rgba(0,0,0,0.05);
}
.sidebar h5 {
    font-weight: bold;
    padding: 1rem 1.5rem;
    color: #198754;
}
.sidebar a {
    display: block;
    padding: 0.8rem 1.5rem;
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
.sidebar a i { margin-right: 8px; }
.main-content-wrapper {
    margin-left: var(--sidebar-width);
    padding: 2rem;
    width: calc(100% - var(--sidebar-width));
}
.input-style {
    padding: 0.6rem 0.8rem;
    border: 1px solid #ccc;
    border-radius: 0.4rem;
    width: 100%;
    min-height: 42px;
    font-size: 0.95rem;
}
textarea.input-style {
    resize: none;
    height: 42px;
}
select.input-style {
    font-size: 0.95rem;
    border: 1px solid #ccc;
    border-radius: 6px;
    padding: 0.6rem 0.8rem;
    background-color: #f9fafb;
}
select.input-style:hover {
    border-color: #999;
}
.status-badge {
    display: inline-block;
    margin-top: 6px;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-weight: 600;
    font-size: 0.75rem;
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
</style>
</head>
<body>

<!-- ✅ Sidebar -->
<div class="sidebar-wrapper">
  <div class="sidebar">
    <h5 class="flex items-center text-xl font-bold"><i class="fa-solid fa-cubes mr-2"></i> STOCK</h5>


      <a href="index.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
  <a href="products.php"><i class="fa-solid fa-boxes-stacked me-2"></i> สต็อกสินค้า</a>
  <a href="add_product.php"><i class="fa-solid fa-circle-plus me-2"></i> เพิ่มสินค้า</a>
  <a href="delete_product.php"><i class="fa-solid fa-trash-can me-2"></i> ลบสินค้า</a>
  <a href="edit_product.php"><i class="fa-solid fa-edit me-2"></i> แก้ไขสินค้า</a>
  <a href="edit_reserved.php"><i class="fa-solid fa-edit me-2"></i>เพิ่ม/ลด การจอง</a>
  <a href="orders.php"><i class="fa-solid fa-list me-2"></i> รายการสั่งซื้อ/ออดอร์</a>
  <a href="shipping_manage.php" class="active"><i class="fa-solid fa-truck-fast"></i> คิวขนส่ง</a>
<a href="users.php"><i class="fa-solid fa-users me-2"></i> ผู้ใช้ระบบ(User)</a>
<a href="admin_users.php"><i class="fa-solid fa-users me-2"></i> ผู้ใช้ระบบ(Admin)</a>
  <a href="profile.php"><i class="fa-solid fa-user me-2"></i> โปรไฟล์</a>

  <a href="admin_contact.php"><i class="fa-solid fa-envelope me-2"></i> ติดต่อ</a> 
  <a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket me-2"></i> ออกจากระบบ</a>
  </div>
</div>

<!-- ✅ Main -->
<div class="main-content-wrapper">
  <h1 class="text-2xl font-bold mb-6 text-gray-800 flex items-center">
    <i class="fa-solid fa-truck-fast text-green-600 mr-2"></i> จัดการคิวขนส่ง
  </h1>

  <?php if (isset($_SESSION['status_message'])): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-3 mb-6 rounded">
      <?= htmlspecialchars($_SESSION['status_message']) ?>
    </div>
    <?php unset($_SESSION['status_message']); ?>
  <?php endif; ?>

  <!-- 🧾 ฟอร์มเพิ่ม -->
  <div class="bg-white shadow-md rounded-lg p-6 mb-8">
    <h2 class="text-lg font-semibold mb-4 text-green-700">เพิ่มคิวขนส่งใหม่</h2>

    <form method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <input type="hidden" name="action" value="add">

      <div class="flex flex-col">
        <label class="block text-sm font-medium mb-1">วัน</label>
        <select name="day_th" class="input-style" required>
          <option value="">-- เลือกวัน --</option>
          <?php foreach ($days_th as $day): ?>
            <option value="<?= $day ?>"><?= $day ?></option>
          <?php endforeach; ?>
        </select>
      </div>

<!-- ① โหลด Flatpickr และภาษาไทย -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://npmcdn.com/flatpickr/dist/l10n/th.js"></script>

<div class="flex flex-col"> <label class="block text-sm font-medium mb-1 text-gray-700">วันที่</label>

  <input 
    type="text" 
    id="thaiDateInput"
    name="date" 
  class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
      placeholder="เลือกวันที่"

  required
>
</div>

<script>
  flatpickr("#thaiDateInput", {
    dateFormat: "d/m/Y",      // รูปแบบ วัน/เดือน/ปี
    locale: "th",             // ภาษาไทย
    onChange: function(selectedDates, dateStr, instance) {
      // เมื่อเลือกวันที่แล้ว แปลงเป็น พ.ศ.
      const date = selectedDates[0];
      if (date) {
        const day = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const year = date.getFullYear() + 543;
        instance.input.value = `${day}/${month}/${year}`;
      }
    }
  });
</script>


      <div class="flex flex-col">
        <label class="block text-sm font-medium mb-1">ผู้ส่ง</label>
        <select name="sender" class="input-style" required>
          <option value="">-- เลือกผู้ส่ง --</option>
          <?php foreach ($senders as $s): ?>
            <option value="<?= $s ?>"><?= $s ?></option>
          <?php endforeach; ?>
        </select>
      </div>
<div class="flex flex-col">
  <label class="block text-sm font-medium mb-1">ผู้ขาย</label>
  <select name="buyer" class="input-style" required>
    <option value="">-- เลือกผู้ขาย --</option>
    <option value="คุณเอ">คุณเอ</option>
    <option value="คุณบี">คุณบี</option>
    <option value="คุณซี">คุณซี</option>
    <option value="คุณดี">คุณดี</option>
    <option value="คุณอี">คุณอี</option>
    <option value="คุณเอฟ">คุณเอฟ</option>
  </select>
</div>
<!-- 🚚 สถานะ -->
<div class="flex flex-col">
  <label class="block text-sm font-medium mb-1">สถานะ</label>
  <select name="status" class="input-style" required>
    <option value="">-- เลือกสถานะ --</option>
    <option value="รอดำเนินการ">รอดำเนินการ</option>
    <option value="กำลังจัดส่ง">กำลังจัดส่ง</option>
    <option value="จัดส่งสำเร็จ">จัดส่งสำเร็จ</option>
  </select>
</div>

      <div class="flex flex-col">
        <label class="block text-sm font-medium mb-1">หมายเหตุ</label>
        <textarea name="remark" rows="1" class="input-style" placeholder="ระบุหมายเหตุ (ถ้ามี)"></textarea>
      </div>

      <div class="col-span-full flex justify-center mt-4">
        <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg flex items-center gap-2">
          <i class="fa-solid fa-save"></i> บันทึก
        </button>
      </div>
    </form>
  </div>

  <!-- 📋 ตาราง -->
  <div class="bg-white shadow-md rounded-lg p-6">
    <h2 class="text-lg font-semibold mb-4 text-green-700"><i class="fa-solid fa-list mr-1"></i> รายการคิวขนส่ง</h2>
    <table class="min-w-full border border-gray-200 text-sm">
      <thead class="bg-gray-100">
        <tr class="text-left text-gray-700">
          <th class="p-2 border text-center">ID</th>
          <th class="p-2 border">วัน</th>
          <th class="p-2 border">วันที่</th>
          <th class="p-2 border">ผู้ส่ง</th>
          <th class="p-2 border">ผู้ขาย</th>
          <th class="p-2 border text-center">สถานะ</th>
          <th class="p-2 border">หมายเหตุ</th>
          <th class="p-2 border text-center">ลบ</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($shipping_queue) > 0): ?>
          <?php foreach ($shipping_queue as $row): ?>
          <tr>
            <td class="border p-2 text-center font-semibold"><?= $row['id'] ?></td>
            <td class="border p-2"><?= htmlspecialchars($row['day_th']) ?></td>
            <td class="border p-2"><?= htmlspecialchars($row['date']) ?></td>
            <td class="border p-2"><?= htmlspecialchars($row['sender']) ?></td>
            <td class="border p-2"><?= htmlspecialchars($row['buyer']) ?></td>
            <td class="border p-2 text-center">
              <form method="POST" style="display:inline;">
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" name="queue_id" value="<?= $row['id'] ?>">
                <select name="new_status" class="input-style text-sm py-1" onchange="this.form.submit()">
                  <option value="รอดำเนินการ" <?= $row['status'] === 'รอดำเนินการ' ? 'selected' : '' ?>>รอดำเนินการ</option>
                  <option value="กำลังจัดส่ง" <?= $row['status'] === 'กำลังจัดส่ง' ? 'selected' : '' ?>>กำลังจัดส่ง</option>
                  <option value="จัดส่งสำเร็จ" <?= $row['status'] === 'จัดส่งสำเร็จ' ? 'selected' : '' ?>>จัดส่งสำเร็จ</option>
                </select>
              </form>
              <span class="status-badge <?= get_status_class($row['status']) ?>"><?= htmlspecialchars($row['status']) ?></span>
            </td>
            <td class="border p-2"><?= htmlspecialchars($row['remark'] ?? '') ?></td>
            <td class="border p-2 text-center">
              <form method="POST" style="display:inline;">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="queue_id" value="<?= $row['id'] ?>">
                <button type="submit" onclick="return confirm('ยืนยันการลบคิวนี้?')" class="text-red-600 hover:text-red-800">
                  <i class="fa-solid fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="8" class="text-center text-gray-500 p-3">ยังไม่มีคิวขนส่งในระบบ</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
