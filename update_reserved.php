<?php
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $reserved = $_POST['reserved'];

    // ดึงค่า stock ปัจจุบัน
    $stmt = $pdo->prepare("SELECT stock FROM products WHERE product_id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        die("❌ ไม่พบสินค้านี้");
    }

    $stock = $product['stock'];
    $remaining = max(0, $stock - $reserved); // ห้ามติดลบ

    // อัปเดตข้อมูล
    $update = $pdo->prepare("UPDATE products SET reserved = ?, remaining = ? WHERE product_id = ?");
    $update->execute([$reserved, $remaining, $product_id]);

    header("Location: products.php");
    exit();
}
?>
