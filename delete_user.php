<?php
session_start();
require_once 'db_connect.php';


// ✅ ตรวจสอบว่ามี id ที่จะลบ
if (!isset($_GET['id'])) {
    header("Location: users.php");
    exit();
}

$user_id = intval($_GET['id']);

// ป้องกันไม่ให้ลบตัวเอง
if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $user_id) {
    die("<div style='margin:50px auto;max-width:400px;text-align:center'>
        <div class='alert alert-warning'>⚠️ ไม่สามารถลบตัวเองได้</div>
        <a href='users.php' class='btn btn-secondary'>กลับ</a>
    </div>");
}

// ✅ ลบข้อมูลสมาชิก
$stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
if ($stmt->execute([$user_id])) {
    header("Location: users.php?deleted=1");
    exit();
} else {
    die("<div style='margin:50px auto;max-width:400px;text-align:center'>
        <div class='alert alert-danger'>❌ ลบไม่สำเร็จ</div>
        <a href='users.php' class='btn btn-secondary'>กลับ</a>
    </div>");
}
