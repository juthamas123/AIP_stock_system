<?php
// ================================================
// ✅ db_connect.php (ไฟล์เชื่อมฐานข้อมูลกลาง)
// ================================================

$host = 'localhost';
$dbname = 'admin_dashboard'; // ✅ ใส่ชื่อฐานข้อมูลของคุณ
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("<h3 style='color:red;text-align:center;'>❌ Database connection failed: " . $e->getMessage() . "</h3>");
}
?>


<?php
//สต็อก เพิ่ม ลบ แก้ไข 
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "admin_dashboard";

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
 

 <?php
$host = "localhost"; // ชื่อเซิร์ฟเวอร์
$dbname = "admin_dashboard"; // ✅ ชื่อฐานข้อมูล (ต้องตรงกับของ products.php)
$username = "root"; // XAMPP ปกติใช้ root
$password = ""; // XAMPP ปกติรหัสผ่านว่าง

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Database connection failed: " . $e->getMessage());
}
?>



<?php
//สมาชิก เข้าระบบ
$host = 'localhost';
$db   = 'admin_dashboard';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die('เชื่อมต่อฐานข้อมูลไม่ได้: ' . $e->getMessage());
}

?>

<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=admin_dashboard;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ: " . $e->getMessage());
}
?>
