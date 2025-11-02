<?php
session_start();
require_once 'db_connect.php';

// ✅ ตรวจว่าตาราง users มีคอลัมน์ role หรือไม่
$hasRoleColumn = false;
try {
    $check = $pdo->query("SHOW COLUMNS FROM users LIKE 'role'");
    if ($check->rowCount() > 0) $hasRoleColumn = true;
} catch (Exception $e) {
    $hasRoleColumn = false;
}

// ✅ ดึงข้อมูลสมาชิกทั้งหมด
if ($hasRoleColumn) {
    $stmt = $pdo->query("SELECT id, username, email, role, created_at FROM users ORDER BY id DESC");
} else {
    $stmt = $pdo->query("SELECT id, username, email, created_at FROM users ORDER BY id DESC");
}
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>จัดการสมาชิก | แอดมิน</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
  background: #f0f2f5;
  font-family: "Prompt", sans-serif;
}

/* ----- SIDEBAR ----- */
.sidebar-wrapper {
  position: fixed;
  top: 0; left: 0;
  height: 100vh;
  width: 250px;
  background: #ffffff;
  border-right: 1px solid #e0e0e0;
  z-index: 1050;
  transition: transform 0.3s ease;
}
.sidebar-wrapper.hidden {
  transform: translateX(-100%);
}
.sidebar {
  height: 100%;
  overflow-y: auto;
  padding-top: 1rem;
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
.sidebar a.logout { color: #dc3545; font-weight: 500; }
.sidebar a.logout:hover { background: #dc3545; color: #fff; }

/* ----- MAIN CONTENT ----- */
.main-content {
  margin-left: 250px;
  padding: 40px 20px;
  transition: margin-left 0.3s ease;
}

/* ----- TOGGLE BUTTON ----- */
#toggleSidebar {
  position: fixed;
  top: 12px;
  left: 12px;
  background: #198754;
  color: #fff;
  border: none;
  border-radius: 8px;
  padding: 6px 10px;
  z-index: 1100;
  display: none;
}

/* ปุ่มปิด Sidebar (เฉพาะมือถือ) */
#closeSidebar {
  display: none;
  color: #e53935;
  font-size: 22px;
  position: absolute;
  right: 15px;
  top: 10px;
  cursor: pointer;
  transition: color 0.2s;
}
#closeSidebar:hover { color: #b71c1c; }

/* ----- OVERLAY ----- */
#overlay {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.4);
  z-index: 1049;
}
#overlay.show { display: block; }

/* ----- RESPONSIVE ----- */
@media (max-width: 991px) {
  .sidebar-wrapper { transform: translateX(-100%); }
  .main-content { margin-left: 0; }
  #toggleSidebar { display: block; }
  #closeSidebar { display: block; }
  .table-responsive { overflow-x: auto; }
}
</style>
</head>
<body>

<!-- 🔹 ปุ่มเปิดเมนู -->
<button id="toggleSidebar"><i class="fa-solid fa-bars"></i></button>
<div id="overlay"></div>

<!-- 🔹 SIDEBAR -->
<div class="sidebar-wrapper " id="sidebar">
  <i class="fa-solid fa-xmark" id="closeSidebar"></i>
  <div class="sidebar">
    <h5><i class="fa-solid fa-cubes me-2"></i> STOCK</h5>
    <a href="index.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
    <a href="products.php"><i class="fa-solid fa-boxes-stacked me-2"></i> สต็อกสินค้า</a>
    <a href="add_product.php"><i class="fa-solid fa-circle-plus me-2"></i> เพิ่มสินค้า</a>
    <a href="delete_product.php"><i class="fa-solid fa-trash-can me-2"></i> ลบสินค้า</a>
    <a href="edit_product.php"><i class="fa-solid fa-edit me-2"></i> แก้ไขสินค้า</a>
    <a href="edit_reserved.php"><i class="fa-solid fa-edit me-2"></i> เพิ่ม/ลด การจอง</a>
    <a href="orders.php"><i class="fa-solid fa-list me-2"></i> รายการสั่งซื้อ/ออร์เดอร์</a>
    <a href="shipping_manage.php"><i class="fa-solid fa-truck-fast me-2"></i> คิวขนส่ง</a>
    <a href="users.php" class="active"><i class="fa-solid fa-users me-2"></i> ผู้ใช้ระบบ(User)</a>
    <a href="admin_users.php"><i class="fa-solid fa-users me-2"></i> ผู้ใช้ระบบ(Admin)</a>
    <a href="profile.php"><i class="fa-solid fa-user me-2"></i> โปรไฟล์</a>
    <a href="admin_contact.php"><i class="fa-solid fa-envelope me-2"></i> ติดต่อ</a>
    <a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket me-2"></i> ออกจากระบบ</a>
  </div>
</div>

<!-- 🔹 MAIN CONTENT -->
<div class="main-content">
  <div class="container-fluid">
    <h2 class="text-center mb-4">📋 จัดการสมาชิกทั้งหมด</h2>
   <div class="text-end mb-3">
            <a href="users.php" class="btn btn-outline-success btn-sm">🔄 รีเฟรชข้อมูล</a>
        </div>
    <?php if (isset($_GET['deleted'])): ?>
      <div class="alert alert-success text-center">✅ ลบสมาชิกเรียบร้อยแล้ว</div>
    <?php endif; ?>

    <div class="table-responsive shadow-sm">
      <table class="table table-striped table-bordered text-center align-middle">
        <thead class="table-dark">
          <tr>
            <th>ลำดับ</th>
            <th>ชื่อผู้ใช้</th>
            <th>อีเมล</th>
            <?php if ($hasRoleColumn): ?><th>สิทธิ์</th><?php endif; ?>
            <th>วันที่สมัคร</th>
            <th>จัดการ</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($users) > 0): ?>
            <?php foreach ($users as $index => $user): ?>
              <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($user['username']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>

                <?php if ($hasRoleColumn): ?>
                  <td>
                    <?= ($user['role'] ?? 'user') === 'admin'
                      ? '<span class="badge bg-danger">แอดมิน</span>'
                      : '<span class="badge bg-success">ผู้ใช้</span>' ?>
                  </td>
                <?php endif; ?>

                <td><?= htmlspecialchars($user['created_at'] ?? '-') ?></td>
                <td>
                  <a href="delete_user.php?id=<?= $user['id'] ?>" 
                     class="btn btn-sm btn-danger"
                     onclick="return confirm('⚠️ แน่ใจหรือไม่ที่จะลบสมาชิก <?= htmlspecialchars($user['username']) ?> ?');">
                     <i class="fa-solid fa-trash"></i> ลบ
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="<?= $hasRoleColumn ? '6' : '5' ?>" class="text-muted">ยังไม่มีสมาชิก</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
    <footer class="text-center mt-4">
    <p>© <?= date("Y") ?> ระบบจัดการสต็อกสินค้า | <small>ผู้พัฒนา: Juthamas</small></p>
  </footer>
</div>

<script>
// ✅ Sidebar Toggle (มือถือ)
const sidebar = document.getElementById('sidebar');
const toggleBtn = document.getElementById('toggleSidebar');
const overlay = document.getElementById('overlay');
const closeBtn = document.getElementById('closeSidebar');

toggleBtn.addEventListener('click', () => {
  const isHidden = sidebar.classList.contains('hidden');
  if (isHidden) {
    sidebar.classList.remove('hidden');
    overlay.classList.add('show');
  } else {
    sidebar.classList.add('hidden');
    overlay.classList.remove('show');
  }
});

overlay.addEventListener('click', () => {
  sidebar.classList.add('hidden');
  overlay.classList.remove('show');
});

closeBtn.addEventListener('click', () => {
  sidebar.classList.add('hidden');
  overlay.classList.remove('show');
});
</script>

</body>
</html>
