<?php
require 'db_connect.php';
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("UPDATE contact_messages SET status='อ่านแล้ว' WHERE id=?");
    $stmt->execute([$id]);
}
header('Location: admin_contact.php');
exit;
?>
