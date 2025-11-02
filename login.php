<?php
session_start();
require 'db_connect.php';

$err = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // ✅ ดึงข้อมูลจากฐานข้อมูล
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // ✅ ตรวจสอบรหัสผ่านจากฟิลด์ email (เพราะเก็บ hash password ผิดช่อง)
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user'] = $user['username'];
            header("Location: index.php");
            exit();
        } else {
            $err = "❌ รหัสผ่านไม่ถูกต้อง";
        }
    } else {
        $err = "❌ ไม่พบบัญชีผู้ใช้ในระบบ";
    }
}
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login - AIP</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Prompt', sans-serif;
      background: linear-gradient(135deg, #a8e6cf, #dcedc1);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-card {
      width: 400px;
      background: #fff;
      padding: 35px;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .brand {
      text-align: center;
      font-size: 28px;
      font-weight: 700;
      color: #0b9c57;
      margin-bottom: 10px;
    }
    .welcome {
      text-align: center;
      font-size: 18px;
      color: #666;
      margin-bottom: 25px;
    }
    .form-control {
      border-radius: 10px;
      border: 1px solid #bcd9c4;
    }
    .btn-login {
      background-color: #0b9c57;
      color: #fff;
      font-weight: 600;
      width: 100%;
      border-radius: 10px;
      padding: 10px;
      border: none;
      transition: 0.3s;
    }
    .btn-login:hover {
      background-color: #098f4e;
    }
    .link-register {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }
    .link-register a {
      color: #0b9c57;
      text-decoration: none;
      font-weight: 600;
    }
    .link-register a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <div class="brand">🌀 เข้าสู่ระบบ</div>
    <div class="welcome">เข้าสู่ระบบผู้ดูแล</div>

    <?php if ($err): ?>
      <div class="alert alert-danger py-2 text-center"><?php echo $err; ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="mb-3">
        <label class="form-label">ชื่อผู้ใช้ (Username)</label>
        <input type="text" name="username" class="form-control" required placeholder="กรอกชื่อผู้ใช้...">
      </div>
      <div class="mb-3">
        <label class="form-label">รหัสผ่าน (Password)</label>
        <input type="password" name="password" class="form-control" required placeholder="กรอกรหัสผ่าน...">
      </div>
      <button class="btn-login mt-3" type="submit">เข้าสู่ระบบ</button>
    </form>

    <div class="link-register">
      ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิก</a>
    </div>
  </div>
</body>
</html>
