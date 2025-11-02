<?php
require 'db_connect.php';
session_start();

$stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>📩 ข้อความติดต่อ - AIP Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body { background: #f0f2f5; font-family: "Prompt", sans-serif; overflow-x: hidden; }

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
  z-index: 1050;
  transition: transform 0.3s ease;
}
.sidebar.hidden { transform: translateX(-100%); }

.sidebar h5 {
  font-weight: bold;
  padding: 0 1rem;
  margin-bottom: 1rem;
  color: #198754;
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
@media (max-width: 768px) {
  .main-content { margin-left: 0; }
}

/* 🔹 ปุ่ม Toggle Sidebar */
#toggleSidebar {
  position: fixed;
  top: 15px;
  left: 15px;
  z-index: 1200; /* ให้อยู่บนสุดเสมอ */
  background-color: #198754;
  color: #fff;
  border: none;
  border-radius: 8px;
  padding: 8px 12px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.2);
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

/* 🔹 Status Badge */
.status-badge {
  padding: 6px 12px;
  border-radius: 20px;
  font-weight: 600;
  font-size: 0.85rem;
}
.status-new {
  background: #ffc107;
  color: #333;
}
.status-read {
  background: #198754;
  color: #fff;
}

/* 🔹 Box + Table */
.card-box {
  border-radius: 1rem;
  background: #fff;
  padding: 1.5rem;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
  transition: transform 0.2s;
}
.card-box:hover { transform: translateY(-5px); }
</style>
</head>
<body>

<!-- 🔹 ปุ่ม Toggle Sidebar -->
<button class="btn d-md-none" id="toggleSidebar">
  <i class="fa-solid fa-bars"></i>
</button>

<!-- 🔹 Overlay -->
<div id="overlay"></div>

<div class="sidebar ">
  <h5><i class="fa-solid fa-cubes me-2"></i> STOCK</h5>
  <a href="index.php"><i class="fa-solid fa-chart-line me-2"></i> Dashboard</a>
  <a href="products.php"><i class="fa-solid fa-boxes-stacked me-2"></i> สต็อกสินค้า</a>
  <a href="add_product.php"><i class="fa-solid fa-circle-plus me-2"></i> เพิ่มสินค้า</a>
  <a href="delete_product.php"><i class="fa-solid fa-trash-can me-2"></i> ลบสินค้า</a>
  <a href="edit_product.php"><i class="fa-solid fa-edit me-2"></i> แก้ไขสินค้า</a>
  <a href="edit_reserved.php"><i class="fa-solid fa-cart-plus me-2"></i> เพิ่ม/ลด การจอง</a>
  <a href="orders.php"><i class="fa-solid fa-list me-2"></i> รายการสั่งซื้อ/ออเดอร์</a>
  <a href="shipping_manage.php"><i class="fa-solid fa-truck-fast me-2"></i> คิวขนส่ง</a>
  <a href="users.php"><i class="fa-solid fa-users me-2"></i> ผู้ใช้ระบบ(User)</a>
  <a href="admin_users.php"><i class="fa-solid fa-user-shield me-2"></i> ผู้ใช้ระบบ(Admin)</a>
  <a href="profile.php"><i class="fa-solid fa-user me-2"></i> โปรไฟล์</a>
  <a href="admin_contact.php" class="active"><i class="fa-solid fa-envelope me-2"></i> ติดต่อ</a>
  <a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket me-2"></i> ออกจากระบบ</a>  
</div>

<!-- 🔹 เนื้อหาหลัก -->
<div class="main-content">
  <div class="admin-header text-center">
    <h1 class="fw-bold mb-2">📩 กล่องข้อความจากผู้ติดต่อ</h1>
    <p class="mb-0">ดูรายละเอียดและจัดการข้อความร้องเรียนจากผู้ใช้งาน</p>
  </div>
   <div class="text-end mb-3">
            <a href="admin_contact.php" class="btn btn-outline-success btn-sm">🔄 รีเฟรชข้อมูล</a>
        </div>
  <div class="card p-4 bg-white mt-3">
    <?php if (count($messages) === 0): ?>
      <div class="alert alert-secondary text-center">ยังไม่มีข้อความติดต่อเข้ามา</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle">
          <thead class="table-dark">
            <tr>
              <th>ลำดับ</th>
              <th>ชื่อ</th>
              <th>อีเมล</th>
              <th style="width: 30%;">ข้อความ</th>
              <th>สถานะ</th>
              <th>วันที่ส่ง</th>
              <th>การจัดการ</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($messages as $row): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= htmlspecialchars($row['name']) ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td class="text-start"><?= nl2br(htmlspecialchars($row['message'])) ?></td>
              <td>
                <?php if ($row['status'] === 'ใหม่'): ?>
                  <span class="status-badge status-new">ใหม่</span>
                <?php else: ?>
                  <span class="status-badge status-read">อ่านแล้ว</span>
                <?php endif; ?>
              </td>
              <td><?= date("d/m/Y ", strtotime($row['created_at'])) ?></td>
              <td>
                <?php if ($row['status'] === 'ใหม่'): ?>
                  <a href="update_contact_status.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success">
                    ✅ ยังไม่ได้อ่าน
                  </a>
                <?php else: ?>
                  <button class="btn btn-sm btn-secondary" disabled>✔ เรียบร้อย</button>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

  <footer class="text-center mt-4">
    <p>© <?= date("Y") ?> ระบบจัดการสต็อกสินค้า | <small>ผู้พัฒนา: Juthamas</small></p>
  </footer>
</div>

<script>
const sidebar = document.querySelector('.sidebar');
const overlay = document.getElementById('overlay');
const toggleBtn = document.getElementById('toggleSidebar');

toggleBtn.addEventListener('click', () => {
  sidebar.classList.toggle('hidden');
  overlay.classList.toggle('show');
});

overlay.addEventListener('click', () => {
  sidebar.classList.add('hidden');
  overlay.classList.remove('show');
});
</script>

</body>
</html>
