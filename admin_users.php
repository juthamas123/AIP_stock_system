<?php
session_start();
require_once 'db_connect.php';

// ✅ ตรวจว่าตาราง admin_users มีคอลัมน์ role หรือไม่
$hasRoleColumn = false;
try {
    $check = $pdo->query("SHOW COLUMNS FROM admin_users LIKE 'role'");
    if ($check->rowCount() > 0) {
        $hasRoleColumn = true;
    }
} catch (Exception $e) {
    $hasRoleColumn = false;
}

// ✅ ดึงข้อมูลสมาชิกทั้งหมดจาก admin_users
if ($hasRoleColumn) {
    $stmt = $pdo->query("SELECT id, username, email, role, created_at FROM admin_users ORDER BY id DESC");
} else {
    $stmt = $pdo->query("SELECT id, username, email, created_at FROM admin_users ORDER BY id DESC");
}
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการแอดมินทั้งหมด | AIP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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

        .sidebar h5 { font-weight: bold; padding: 0 1rem; margin-bottom: 1rem; color: #198754; }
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

        /* 🔹 Main Content */
        .content {
          margin-left: 250px;
          transition: margin-left 0.3s ease;
        }

        @media (max-width: 768px) {
          .content { margin-left: 0; }
        }

        /* 🔹 ปุ่ม Toggle Sidebar */
        #toggleSidebar {
          position: fixed;
          top: 15px;
          left: 15px;
          z-index: 1200; /* ✅ อยู่บนสุดเสมอ */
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

        /* 🔹 Table + Box */
        .card-box {
          border-radius: 1rem;
          background: #fff;
          padding: 1.5rem;
          box-shadow: 0 2px 8px rgba(0,0,0,0.05);
          transition: transform 0.2s;
        }
        .card-box:hover { transform: translateY(-5px); }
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
    </style>
</head>

<body class="bg-light">

<!-- 🔹 ปุ่ม Toggle Sidebar -->
<button class="btn d-md-none" id="toggleSidebar">
  <i class="fa-solid fa-bars"></i>
</button>

<!-- 🔹 Overlay -->
<div id="overlay"></div>

<!-- 🔹 Sidebar -->
<div class="sidebar ">
  <h5><i class="fa-solid fa-cubes me-2"></i> STOCK</h5>
  <a href="index.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
  <a href="products.php"><i class="fa-solid fa-boxes-stacked me-2"></i> สต็อกสินค้า</a>
  <a href="add_product.php"><i class="fa-solid fa-circle-plus me-2"></i> เพิ่มสินค้า</a>
  <a href="delete_product.php"><i class="fa-solid fa-trash-can me-2"></i> ลบสินค้า</a>
  <a href="edit_product.php"><i class="fa-solid fa-edit me-2"></i> แก้ไขสินค้า</a>
  <a href="edit_reserved.php"><i class="fa-solid fa-cart-plus me-2"></i> เพิ่ม/ลด การจอง</a>
  <a href="orders.php"><i class="fa-solid fa-list me-2"></i> รายการสั่งซื้อ</a>
  <a href="shipping_manage.php"><i class="fa-solid fa-truck-fast me-2"></i> คิวขนส่ง</a>
    <a href="users.php"><i class="fa-solid fa-users me-2"></i> ผู้ใช้ระบบ(User)</a>
    <a href="admin_users.php" class="active"><i class="fa-solid fa-user-shield me-2"></i>  ผู้ใช้ระบบ(Admin)</a>

  <a href="profile.php"><i class="fa-solid fa-users me-2"></i> โปรไฟล์</a>
  
  <a href="admin_contact.php"><i class="fa-solid fa-envelope me-2"></i> ติดต่อ</a> 
  <a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket me-2"></i> ออกจากระบบ</a>
</div>

<!-- 🔹 Main Content -->
<div class="content p-4 p-md-5">
  <h2 class="text-center mb-4"><i class="fa-solid fa-clipboard-list me-2"></i> จัดการผู้ใช้แอดมินทั้งหมด</h2>
   <div class="text-end mb-3">
            <a href="admin_users.php" class="btn btn-outline-success btn-sm">🔄 รีเฟรชข้อมูล</a>
        </div>
  <?php if (isset($_GET['deleted'])): ?>
      <div class="alert alert-success text-center">✅ ลบแอดมินเรียบร้อยแล้ว</div>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table table-striped table-bordered text-center align-middle shadow-sm">
      <thead class="table-dark">
        <tr>
          <th>ลำดับ</th>
          <th>ชื่อผู้ใช้</th>
          <th>อีเมล</th>
          <?php if ($hasRoleColumn): ?>
            <th>สิทธิ์</th>
          <?php endif; ?>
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
                <a href="delete_admin.php?id=<?= $user['id'] ?>" 
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('⚠️ แน่ใจหรือไม่ที่จะลบแอดมิน <?= htmlspecialchars($user['username']) ?> ?');">
                   <i class="fa-solid fa-trash"></i> ลบ
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="<?= $hasRoleColumn ? '6' : '5' ?>" class="text-muted">ยังไม่มีแอดมินในระบบ</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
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
