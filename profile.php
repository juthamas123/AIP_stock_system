<?php
session_start();
require 'db_connect.php';

$userId = $_SESSION['user_id'];
$saveMessage = "";

// ✅ ดึงข้อมูลผู้ใช้
$stmt = $pdo->prepare("SELECT username, password, email, firstname, lastname, profile_image FROM admin_users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) die("❌ ไม่พบข้อมูลผู้ใช้ในระบบ");

$username  = $user['username'] ?? '';
$email     = $user['email'] ?? '';
$firstName = $user['firstname'] ?? '';
$lastName  = $user['lastname'] ?? '';
$aboutMe   = "A passionate professional dedicated to modern web development and design principles.";
$profileImage = $user['profile_image'] ?? ''; // ✅ เพิ่มฟิลด์รูปโปรไฟล์

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newUsername = trim($_POST['username'] ?? $username);
    $email = trim($_POST['email'] ?? '');
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName = trim($_POST['lastName'] ?? '');
    $aboutMe = trim($_POST['aboutMe'] ?? '');

    // ✅ อัปโหลดรูปโปรไฟล์
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/profile_images/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileTmp = $_FILES['profile_image']['tmp_name'];
        $fileName = time() . '_' . basename($_FILES['profile_image']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($fileTmp, $targetPath)) {
            $profileImage = $targetPath;

            // ✅ บันทึกลงฐานข้อมูล
            $stmt = $pdo->prepare("UPDATE admin_users SET profile_image = ? WHERE id = ?");
            $stmt->execute([$profileImage, $userId]);
        }
    }

    $saveMessage = "✅ ข้อมูลถูกบันทึกเรียบร้อยแล้ว";
    $username = $newUsername;
}

$displayName = trim("$firstName $lastName");
if ($displayName === "") $displayName = ucfirst($username);
$profileName = $displayName;
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>โปรไฟล์ - AIP Settings</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root {
  --primary-color: #198754;
  --bg-color: #f1f5f9;
}
body {
  font-family: 'Prompt', sans-serif;
  background-color: var(--bg-color);
  color: #333;
}
.sidebar-wrapper {
  position: fixed;
  top: 0; left: 0;
  height: 100vh;
  width: 250px;
  background: #fff;
  border-right: 1px solid #e0e0e0;
  box-shadow: 2px 0 15px rgba(0,0,0,0.05);
  z-index: 1050;
  transition: transform 0.3s ease;
}
.sidebar-wrapper.hidden { transform: translateX(-100%); }

.sidebar h5 {
  font-weight: bold;
  padding: 1rem;
  border-bottom: 1px solid #f3f3f3;
}
.sidebar a {
  display: flex; align-items: center;
  padding: 0.75rem 1.25rem;
  margin: 0.25rem 1rem;
  color: #374151;
  border-radius: 0.5rem;
  text-decoration: none;
  font-weight: 500;
}
.sidebar a:hover { background: #f0fdf4; color: var(--primary-color); }
.sidebar a.active { background: var(--primary-color); color: #fff; }
.sidebar a.logout { color: #ef4444; margin-top: auto; }
.sidebar a.logout:hover { background: #ef4444; color: #fff; }

.main-content { margin-left: 250px; min-height: 100vh; transition: margin-left 0.3s ease; }

/* ปุ่มเปิดเมนู (มือถือ) */
#toggleSidebar {
  position: fixed;
  top: 12px; left: 12px;
  z-index: 1100;
  display: none;
  background: #198754;
  color: white;
  border-radius: 8px;
  padding: 6px 10px;
}

/* ปุ่มปิดเมนู (มือถือ) */
#closeSidebar {
  display: none;
  color: #ef4444;
  font-size: 22px;
  position: absolute;
  right: 16px;
  top: 12px;
  z-index: 1060;
  cursor: pointer;
  transition: color 0.2s;
}
#closeSidebar:hover { color: #b91c1c; }

/* Overlay */
#overlay {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.4);
  z-index: 1049;
}
#overlay.show { display: block; }

/* Responsive */
@media (max-width: 991px) {
  .sidebar-wrapper { transform: translateX(-100%); }
  .main-content { margin-left: 0; }
  #toggleSidebar { display: block; }
  #closeSidebar { display: block; }
}
</style>
</head>
<body>

<!-- ปุ่มเปิดเมนู (เฉพาะมือถือ) -->
<button id="toggleSidebar"><i class="fa-solid fa-bars"></i></button>
<div id="overlay"></div>

<!-- ✅ Sidebar -->
<div class="sidebar-wrapper " id="sidebar">
    <div class="sidebar" id="sidebar">
    <h5><i class="fa-solid fa-cubes me-2"></i> STOCK</h5>
    <a href="index.php"><i class="fa-solid fa-chart-line mr-2"></i> Dashboard</a>
    <a href="products.php"><i class="fa-solid fa-boxes-stacked me-2"></i> สต็อกสินค้า</a>
    <a href="add_product.php"><i class="fa-solid fa-circle-plus me-2"></i> เพิ่มสินค้า</a>
    <a href="delete_product.php"><i class="fa-solid fa-trash-can me-2"></i> ลบสินค้า</a>
    <a href="edit_product.php"><i class="fa-solid fa-edit me-2"></i> แก้ไขสินค้า</a>
    <a href="edit_reserved.php"><i class="fa-solid fa-edit me-2"></i> เพิ่ม/ลด การจอง</a>
    <a href="orders.php"><i class="fa-solid fa-list me-2"></i> รายการสั่งซื้อ</a>
    <a href="shipping_manage.php"><i class="fa-solid fa-truck-fast me-2"></i> คิวขนส่ง</a>
    <a href="users.php"><i class="fa-solid fa-users me-2"></i> ผู้ใช้ระบบ(User)</a>
    <a href="admin_users.php"><i class="fa-solid fa-users me-2"></i> ผู้ใช้ระบบ(Admin)</a>
    <a href="profile.php" class="active"><i class="fa-solid fa-user mr-2"></i> โปรไฟล์</a>
    <a href="admin_contact.php"><i class="fa-solid fa-envelope me-2"></i> ติดต่อ</a>
    <a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket me-2"></i> ออกจากระบบ</a>
  </div>
</div>

<!-- ✅ Main Content -->
<div class="main-content">
  <section class="relative block h-96">
    <div class="absolute top-0 w-full h-full bg-cover bg-center"
         style="background-image: url('https://images.unsplash.com/photo-1499336315816-097655dcfbda?auto=format&fit=crop&w=1600&q=80');">
      <div class="absolute inset-0 bg-black opacity-40"></div>
    </div>
  </section>

  <section class="relative py-16 bg-blueGray-200 -mt-48">
    <div class="container mx-auto px-4 sm:px-6">
      <div class="flex flex-wrap">

        <!-- ✅ ฟอร์มแก้ไข -->
        <div class="w-full lg:w-8/12 px-4">
          <div class="bg-white shadow-xl rounded-2xl p-8">
            <?php if ($saveMessage): ?>
              <div id="save-success-message"
                   class="bg-emerald-500 text-white font-bold text-center py-3 rounded-lg mb-4">
                <?= htmlspecialchars($saveMessage) ?>
              </div>
            <?php endif; ?>

            <h3 class="text-xl font-bold mb-6 text-gray-700 flex items-center">
              <i class="fa-solid fa-gear text-green-600 mr-3"></i> แก้ไขบัญชีผู้ใช้
            </h3>

            <form method="POST" enctype="multipart/form-data">
              <h6 class="text-gray-400 text-sm font-bold uppercase mb-2">ข้อมูลผู้ดูแลระบบ</h6>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                  <label class="text-xs font-bold uppercase mb-1 block">ชื่อผู้ใช้</label>
                  <input type="text" name="username" value="<?= htmlspecialchars($username) ?>"
                         class="w-full border rounded-lg px-3 py-2 shadow-sm">
                </div>
                <div>
                  <label class="text-xs font-bold uppercase mb-1 block">อีเมล</label>
                  <input type="email" name="email" value="<?= htmlspecialchars($email) ?>"
                         class="w-full border rounded-lg px-3 py-2 shadow-sm">
                </div>
            
              </div>

              <div class="mb-6">
                <label class="text-xs font-bold uppercase mb-1 block">รูปโปรไฟล์</label>
                <input type="file" name="profile_image" accept="image/*"
                       class="w-full border rounded-lg px-3 py-2 shadow-sm">
              </div>

              <hr class="my-6">

              <h6 class="text-gray-400 text-sm font-bold uppercase mb-2">เกี่ยวกับฉัน</h6>
              <div class="mb-6">
                <label class="text-xs font-bold uppercase mb-1 block">บอกฉันเกี่ยวกับคุณ</label>
                <textarea name="aboutMe" rows="4"
                          class="w-full border rounded-lg px-3 py-3 shadow-sm"><?= htmlspecialchars($aboutMe) ?></textarea>
              </div>

              <div class="text-right">
                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white font-bold px-5 py-2 rounded-lg shadow-md">
                  <i class="fa-solid fa-floppy-disk mr-2"></i> บันทึก
                </button>
              </div>
            </form>
          </div>
        </div>

        <!-- ✅ โปรไฟล์แสดงผล -->
        <div class="w-full lg:w-4/12 px-4 mt-8 lg:mt-0">
          <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
            <img src="https://cdn.pixabay.com/photo/2018/08/14/09/59/mountains-3605113_1280.jpg"
                 class="w-full h-48 object-cover">

            <div class="flex justify-center -mt-12">
              <?php if (!empty($profileImage) && file_exists($profileImage)): ?>
                <img src="<?= htmlspecialchars($profileImage) ?>" 
                     class="rounded-full w-24 h-24 object-cover border-4 border-white shadow-lg">
              <?php else: ?>
                <div class="bg-green-600 text-white font-bold text-2xl rounded-full w-24 h-24 flex items-center justify-center shadow-lg border-4 border-white">
                  <?= htmlspecialchars(substr($username, 0, 1)) ?>
                </div>
              <?php endif; ?>
            </div>

            <div class="text-center mt-4 pb-6 px-6">
              <h3 class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($profileName ?? '') ?></h3>
              <p class="text-gray-400 text-sm mt-1">
                <i class="fa-solid fa-envelope mr-1"></i> <?= htmlspecialchars($email) ?>
              </p>
              <hr class="my-4">
              <p class="text-sm text-gray-600 leading-relaxed"><?= htmlspecialchars($aboutMe) ?></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
// ✅ Sidebar toggle (มือถือ)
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
if (closeBtn) closeBtn.addEventListener('click', () => {
  sidebar.classList.add('hidden');
  overlay.classList.remove('show');
});

// ✅ ซ่อนข้อความบันทึกหลัง 3 วินาที
const msg = document.getElementById('save-success-message');
if (msg) {
  setTimeout(() => {
    msg.style.opacity = '0';
    setTimeout(() => msg.remove(), 600);
  }, 3000);
}
</script>
</body>
</html>
