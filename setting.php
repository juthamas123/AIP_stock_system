<?php
session_start();

// ตรวจสอบว่าผู้ใช้ล็อกอินแล้วหรือไม่
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    // ถ้ายังไม่ได้ล็อกอิน ให้เปลี่ยนเส้นทางกลับไปหน้าล็อกอิน
    header('Location: login.php');
    exit;
}

// ผู้ใช้ล็อกอินแล้ว: ดึงชื่อผู้ใช้มาแสดงผล
$username = $_SESSION['user'];

// กำหนดชื่อโปรไฟล์ (สามารถเปลี่ยนเป็นชื่อเต็มได้ถ้ามีข้อมูลในฐานข้อมูล)
$profileName = "{$username} (Admin)";

// **********************************************
// ส่วนของการจัดการ POST (จำลองการบันทึกข้อมูล)
// **********************************************
$saveMessage = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ดึงข้อมูลที่ส่งมาจากฟอร์ม (ตอนนี้ยังไม่ได้บันทึกจริง)
    $newUsername = $_POST['username'] ?? $username;
    $email = $_POST['email'] ?? 'N/A';
    $firstName = $_POST['firstName'] ?? 'N/A';
    $lastName = $_POST['lastName'] ?? 'N/A';
    $aboutMe = $_POST['aboutMe'] ?? 'N/A';
    
    // โค้ดสำหรับบันทึกข้อมูลจริง (ในชีวิตจริง) จะอยู่ที่นี่
    // เช่น: saveUserToDatabase($newUsername, $email, $firstName, $lastName);

    // ในตัวอย่างนี้ เราจะแสดงข้อความแจ้งเตือน (แทนการใช้ alert() ที่ถูกห้าม)
    $saveMessage = "Changes for user '{$newUsername}' saved successfully (simulated).";

    // อัปเดต $username สำหรับการแสดงผลทันที (ถ้ามีการเปลี่ยนชื่อ)
    if ($newUsername !== $username) {
        $username = $newUsername;
        $profileName = "{$username} (Admin)";
    }
}

// **********************************************
// ** การตั้งค่า Sidebar (AIP) **
// **********************************************
// ปรับปรุง HTML สำหรับ Sidebar

?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตั้งค่า - AIP Settings</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

     <style>
    body { background: #f0f2f5; font-family: "Prompt", sans-serif; }
    .sidebar {
      height: 100vh;
      background: #ffffff;
      border-right: 1px solid #e0e0e0;
      padding-top: 1rem;
      position: sticky;
      top: 0;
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
    .card-box {
      border-radius: 1rem;
      background: #fff;
      padding: 1.5rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      transition: transform 0.2s;
    }
    .card-box:hover { transform: translateY(-5px); }
    .card-box i {
      font-size: 2rem;
      color: #871919ff;
    }
    .chart-card {
      background: #fff;
      padding: 1.5rem;
      border-radius: 1rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .welcome-box {
      background: linear-gradient(135deg, #198754, #2eb87d);
      color: #fff;
      padding: 1.5rem;
      border-radius: 1rem;
      margin-bottom: 1.5rem;
    }
    /* ปุ่มออกจากระบบเป็นสีแดง */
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
    border-radius: 0 50px 50px 0;
}
.sidebar a.logout:hover i {
    color: #fff;
}

  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
<div class="col-md-2 sidebar">
  <h5><i class="fa-solid fa-cubes me-2"></i> AIP</h5>
  <a href="index.php" class="active"><i class="fa-solid fa-chart-line me-2"></i> Dashboard</a>
  <a href="products.php"><i class="fa-solid fa-boxes-stacked me-2"></i> สต็อกสินค้า</a>
  <a href="add_product.php"><i class="fa-solid fa-circle-plus me-2"></i> เพิ่มสินค้า</a>
  <a href="delete_product.php"><i class="fa-solid fa-trash-can me-2"></i> ลบสินค้า</a>
  <a href="edit_product.php"><i class="fa-solid fa-edit me-2"></i> แก้ไขสินค้า</a>
  <a href="edit_reserved.php"><i class="fa-solid fa-edit me-2"></i> จอง/เพิ่มคำสั่งซื้อใหม่</a>
  <a href="orders.php"><i class="fa-solid fa-list me-2"></i> รายการสั่งซื้อ/ออดอร์</a>
  <a href="shipping_manage.php"><i class="fa-solid fa-truck-fast me-2"></i> คิวขนส่ง</a>
  <a href="users.php"><i class="fa-solid fa-users me-2"></i> ผู้ใช้ระบบ</a>
  <a href="profile.php"><i class="fa-solid fa-user me-2"></i> โปรไฟล์</a>
  <a href="setting.php"><i class="fa-solid fa-gear me-2"></i> ตั้งค่า</a>
  <a href="admin_contact.php"><i class="fa-solid fa-envelope me-2"></i> ติดต่อ</a> 
  <a href="register.php"><i class="fa-solid fa-user-plus me-2"></i> สมัครสมาชิก</a>
  <a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket me-2"></i> ออกจากระบบ</a>
</div> </div> </div>


<div class="main-content-wrapper">
    <main class='profile-page'>
        <section class='relative block h-500-px profile-page-section'>
            <div
                class='absolute top-0 w-full h-full bg-center bg-cover'
                style="background-image: url('https://images.unsplash.com/photo-1499336315816-097655dcfbda?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=2710&q=80');">
                <span
                    id='blackOverlay'
                    class='w-full h-full absolute opacity-50 bg-black'>
                </span>
            </div> </div> 
            
            <div
                class='top-auto bottom-0 left-0 right-0 w-full absolute pointer-events-none overflow-hidden h-16'
                style="transform: translateZ(0);">
                <svg
                    class='absolute bottom-0 overflow-hidden'
                    xmlns='http://www.w3.org/2000/svg'
                    preserveAspectRatio='none'
                    version='1.1'
                    viewBox='0 0 2560 100'
                    x='0'
                    y='0'>
                    <polygon
                        class='text-blueGray-200 fill-current'
                        points='2560 0 2560 100 0 100'>
                    </polygon>
                </svg>
            </div>
        </section>
        
        <section class='relative py-16 bg-blueGray-200'>
            <div class='container mx-auto px-4 -mt-64'>
                <div class="flex flex-wrap">
                    
                    <div class="w-full lg:w-8/12 px-4">
                        <div class="relative flex flex-col min-w-0 break-words w-full mb-6 shadow-xl rounded-lg bg-white border-0">
                            <?php if ($saveMessage): ?>
                                <div id="save-success-message" class="bg-emerald-500 text-white font-bold text-center py-3 rounded-t-lg">
                                    <?php echo htmlspecialchars($saveMessage); ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="rounded-t bg-white mb-0 px-6 py-6">
                                <div class="text-center flex justify-between items-center">
                                    <h6 class="text-blueGray-700 text-xl font-bold">Account Settings</h6>
                                    <button form="settingsForm" class="bg-emerald-500 hover:bg-emerald-600 active:bg-emerald-700 text-white font-bold uppercase text-xs px-4 py-2 rounded-lg shadow-md hover:shadow-lg focus:outline-none ease-linear transition-all duration-150" type="submit">
                                        <i class="fas fa-save mr-2"></i> Save Changes
                                    </button>
                                </div>
                            </div>
                            <div class="flex-auto px-4 lg:px-10 py-10 pt-0">
                                <form id="settingsForm" method="POST"> 
                                    <h6 class="text-blueGray-400 text-sm mt-3 mb-6 font-bold uppercase">
                                        User Information
                                    </h6>
                                    <div class="flex flex-wrap">
                                        
                                        <div class="w-full lg:w-6/12 px-4">
                                            <div class="relative w-full mb-3">
                                                <label class="block uppercase text-blueGray-600 text-xs font-bold mb-2" for="input-username">
                                                    Username
                                                </label>
                                                <input type="text" id="input-username" name="username" value="<?php echo htmlspecialchars($username); ?>" class="border px-3 py-3 placeholder-blueGray-300 text-blueGray-600 bg-white rounded-lg text-sm shadow focus:outline-none focus:ring w-full ease-linear transition-all duration-150" />
                                            </div>
                                        </div>
                                        
                                        <div class="w-full lg:w-6/12 px-4">
                                            <div class="relative w-full mb-3">
                                                <label class="block uppercase text-blueGray-600 text-xs font-bold mb-2" for="input-email">
                                                    Email address
                                                </label>
                                                <input type="email" id="input-email" name="email" value="juthamaspromwong@gmail.com" placeholder="jesse@example.com" class="border px-3 py-3 placeholder-blueGray-300 text-blueGray-600 bg-white rounded-lg text-sm shadow focus:outline-none focus:ring w-full ease-linear transition-all duration-150" />
                                            </div>
                                        </div>

                                        <div class="w-full lg:w-6/12 px-4">
                                            <div class="relative w-full mb-3">
                                                <label class="block uppercase text-blueGray-600 text-xs font-bold mb-2" for="input-first-name">
                                                    First Name
                                                </label>
                                                <input type="text" id="input-first-name" name="firstName" placeholder="First Name" class="border px-3 py-3 placeholder-blueGray-300 text-blueGray-600 bg-white rounded-lg text-sm shadow focus:outline-none focus:ring w-full ease-linear transition-all duration-150" />
                                            </div>
                                        </div>
                                        
                                        <div class="w-full lg:w-6/12 px-4">
                                            <div class="relative w-full mb-3">
                                                <label class="block uppercase text-blueGray-600 text-xs font-bold mb-2" for="input-last-name">
                                                    Last Name
                                                </label>
                                                <input type="text" id="input-last-name" name="lastName" placeholder="Last Name" class="border px-3 py-3 placeholder-blueGray-300 text-blueGray-600 bg-white rounded-lg text-sm shadow focus:outline-none focus:ring w-full ease-linear transition-all duration-150" />
                                            </div>
                                        </div>
                                    </div>

                                    <hr class="mt-6 border-b-1 border-blueGray-300" />

                                    <h6 class="text-blueGray-400 text-sm mt-3 mb-6 font-bold uppercase">
                                        About Me
                                    </h6>
                                    <div class="flex flex-wrap">
                                        <div class="w-full px-4">
                                            <div class="relative w-full mb-3">
                                                <label class="block uppercase text-blueGray-600 text-xs font-bold mb-2" for="about-me">
                                                    Tell us about yourself
                                                </label>
                                                <textarea id="about-me" name="aboutMe" rows="4" class="border px-3 py-3 placeholder-blueGray-300 text-blueGray-600 bg-white rounded-lg text-sm shadow focus:outline-none focus:ring w-full ease-linear transition-all duration-150">
A passionate professional dedicated to modern web development and design principles.
                                                </textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex justify-end mt-4">
                                        <button form="settingsForm" class="bg-emerald-500 hover:bg-emerald-600 active:bg-emerald-700 text-white font-bold uppercase text-xs px-4 py-2 rounded-lg shadow-md hover:shadow-lg focus:outline-none ease-linear transition-all duration-150" type="submit">
                                            <i class="fas fa-save mr-2"></i> Save Changes
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="w-full lg:w-4/12 px-4">
                        <div class="relative flex flex-col min-w-0 break-words bg-white w-full mb-6 shadow-xl rounded-lg">
                            <img
                                alt="Profile Background"
                                src="https://images.unsplash.com/photo-1499336315816-097655dcfbda?ixlib=rb-1.2.1&amp;ixid=eyJhcHBfaWQiOjEyMDd9&amp;auto=format&amp;fit=crop&amp;w=2710&amp;q=80"
                                class="w-full rounded-t-lg h-60 object-cover"
                            />
                            <div class="relative flex flex-col items-center">
                                <img
                                    alt="Profile Picture"
                                    src="https://placehold.co/800x800/10b981/ffffff?text=<?php echo strtoupper(substr($username, 0, 1)); ?>"
                                    class="shadow-xl rounded-full h-auto align-middle border-none absolute -mt-16 w-32 h-32 object-cover"
                                />
                            </div>
                            <div class="flex-auto px-4 lg:px-10 py-10 pt-20 text-center">
                                <h3 class="text-xl font-semibold leading-normal mb-2 text-blueGray-700">
                                    <?php echo htmlspecialchars($profileName); ?>
                                </h3>
                                <div class="text-sm leading-normal mt-0 mb-2 text-blueGray-400 font-bold uppercase">
                                    <i class="fas fa-envelope mr-2 text-lg text-blueGray-400"></i>
                                    juthamaspromwong@gmail.com
                                </div>
                                
                                
                                <div class="mt-4 border-t border-blueGray-200 pt-6">
                                    <p class="mb-4 text-sm leading-relaxed text-blueGray-700">
                                        An artist of considerable range, Jenna the name taken by
                                        Melbourne-raised, Brooklyn-based Nick Murphy writes,
                                        performs and records all of his own music.
                                    </p>
                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <footer class="bg-blueGray-200 pb-6">
            <div class="container mx-auto px-4">
                <hr class="mb-6 border-b-1 border-blueGray-300" />
                <div class="flex flex-wrap items-center md:justify-between justify-center">
                    <div class="w-full md:w-4/12 px-4">
                        <div class="text-sm text-blueGray-500 font-semibold py-1 text-center md:text-left">
                            Copyright © <?php echo date("Y"); ?> Dasher by ThemeWagon
                        </div>
                    </div>
                    <div class="w-full md:w-8/12 px-4">
                        <ul class="flex flex-wrap list-none md:justify-end justify-center">
                            <li><a href="#" class="text-blueGray-600 hover:text-blueGray-800 text-sm font-semibold block py-1 px-3">About Us</a></li>
                            <li><a href="#" class="text-blueGray-600 hover:text-blueGray-800 text-sm font-semibold block py-1 px-3">License</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>
    </main>
</div>
<script>
        // Custom modal function to replace alert()
        function showPlaceholderAlert(message) {
            const container = document.createElement('div');
            container.innerHTML = `
                <div id="custom-alert" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white p-6 rounded-lg shadow-xl max-w-sm w-full text-center">
                        <p class="text-lg font-semibold text-gray-800 mb-4">${message}</p>
                        <button onclick="document.getElementById('custom-alert').remove()" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-lg transition duration-150">
                            Close
                        </button>
                    </div>
                </div>
            `;
            document.body.appendChild(container);
        }

        // Cleanup for the original alert call (already handled in the PHP part for the Connect button)
        document.querySelectorAll('button[onclick*="alert("]').forEach(button => {
            if (button.getAttribute('onclick') && button.getAttribute('onclick').includes('Connect feature')) {
                 button.setAttribute('onclick', `showPlaceholderAlert('Connect feature is a placeholder.'); return false;`);
            }
        });

        // Hide the success message after 3 seconds
        const successMessage = document.getElementById('save-success-message');
        if (successMessage) {
            setTimeout(() => {
                successMessage.style.transition = 'opacity 0.5s ease-out';
                successMessage.style.opacity = '0';
                setTimeout(() => successMessage.remove(), 500); // Remove element after transition
            }, 3000);
        }
</script>
</body>
</html>