<?php
session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

// -----------------------------
// ✅ เชื่อมต่อฐานข้อมูล
// -----------------------------
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "admin_dashboard";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// -----------------------------
// ✅ ตรวจว่าผู้ใช้ล็อกอินหรือยัง
// -----------------------------
if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
    die("⚠️ ผู้ใช้ยังไม่ได้ล็อกอิน");
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// -----------------------------
// ✅ รับข้อมูลจากฟอร์ม
// -----------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $product_categories = $_POST['product_category'] ?? [];
    $products = $_POST['products'] ?? [];
    $quantities = $_POST['quantity'] ?? [];
    $coupon_code = $_POST['coupon_code'] ?? '';

    // ✅ เพิ่มข้อมูลหลักของออร์เดอร์
    $sql = "INSERT INTO orders (customer_name, user_id, username, order_date, order_status, coupon_code)
            VALUES ('ลูกค้าใหม่', ?, ?, NOW(), 'pending', ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $user_id, $username, $coupon_code);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    $stmt->close();

    // ✅ เพิ่มรายการสินค้า
    if (!empty($products) && !empty($quantities)) {
        $stmt_items = $conn->prepare("
            INSERT INTO order_items (order_id, product_category, product_name, quantity)
            VALUES (?, ?, ?, ?)
        ");

        for ($i = 0; $i < count($products); $i++) {
            $category = $_POST['product_category'][$i] ?? '';
            $product = $products[$i];
            $qty = intval($quantities[$i]);
            if ($qty > 0 && !empty($product)) {
                $stmt_items->bind_param("issi", $order_id, $category, $product, $qty);
                $stmt_items->execute();
            }
        }
        $stmt_items->close();
    }

    header("Location: orders.php?added=success");
    exit;
} else {
    die("❌ ไม่มีข้อมูลที่ส่งมา");
}
?>
