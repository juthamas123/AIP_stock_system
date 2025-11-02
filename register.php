<?php
require 'db_connect.php';
$err = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
        $email = trim($_POST['email']);
    $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);

    // ✅ ตรวจสอบว่ามีชื่อผู้ใช้นี้แล้วหรือไม่
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->execute([$username]);

    if ($stmt->rowCount() > 0) {
        $err = "ชื่อผู้ใช้นี้ถูกใช้แล้ว กรุณาเลือกชื่อใหม่";
    } else {
        // ✅ เพิ่ม firstname และ lastname ลงในฐานข้อมูล
$insert = $pdo->prepare("INSERT INTO admin_users (username, email, password, role, created_at)
                         VALUES (?, ?, ?, 'admin', NOW())");
$insert->execute([$username, $email, $password]);

        $success = "✅ สมัครสมาชิกสำเร็จ! <a href='login.php'>เข้าสู่ระบบ</a>";
    }
}
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>Register - AIP</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #a8e6cf, #dcedc1);
      font-family: 'Prompt', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .register-card {
      width: 420px;
      background: #fff;
      padding: 35px;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .title {
      text-align: center;
      font-size: 26px;
      font-weight: 700;
      color: #0b9c57;
      margin-bottom: 10px;
    }
    .subtitle {
      text-align: center;
      color: #6c757d;
      font-size: 14px;
      margin-bottom: 25px;
    }
    .btn-register {
      background-color: #0b9c57;
      color: #fff;
      border: none;
      width: 100%;
      padding: 10px;
      border-radius: 10px;
      transition: 0.3s;
      font-weight: 600;
    }
    .btn-register:hover {
      background-color: #098f4e;
    }
    .form-label {
      font-weight: 600;
      color: #0b9c57;
    }
    .form-control {
      border-radius: 10px;
      border: 1px solid #bcd9c4;
    }
  </style>
</head>
<body>
  <div class="register-card">
    <div class="title">🌀 สมัครสมาชิก</div>
    <div class="subtitle">กรอกข้อมูลของคุณเพื่อสร้างบัญชีใหม่ในระบบ</div>

    <?php if ($err): ?>
      <div class="alert alert-danger text-center"><?php echo $err; ?></div>
    <?php elseif ($success): ?>
      <div class="alert alert-success text-center"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="post">


      <div class="mb-3">
        <label class="form-label">ชื่อผู้ใช้ (Username)</label>
        <input type="text" name="username" class="form-control" required placeholder="ตั้งชื่อผู้ใช้ เช่น admin123">
      </div>

<div class="mb-3">
  <label class="form-label">อีเมล (Email)</label>
  <input type="text" name="email" class="form-control" required placeholder="กรอกอีเมลของคุณ">
</div>
      <div class="mb-3">
        <label class="form-label">รหัสผ่าน</label>
        <input type="password" name="password" class="form-control" required placeholder="ตั้งรหัสผ่านอย่างน้อย 4 ตัวอักษร">
      </div>

      <button type="submit" class="btn-register">สมัครสมาชิก</button>
    </form>

    <div class="text-center mt-3">
      มีบัญชีแล้ว? <a href="login.php" class="text-success fw-bold">เข้าสู่ระบบ</a>
    </div>
  </div>
</body>
</html>
