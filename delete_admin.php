<?php
require_once 'db_connect.php';
session_start();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: admin_users.php");
    exit;
}

$id = (int)$_GET['id'];

// ลบแอดมินตาม ID
$stmt = $pdo->prepare("DELETE FROM admin_users WHERE id = ?");
$stmt->execute([$id]);

header("Location: admin_users.php?deleted=1");
exit;
?>
