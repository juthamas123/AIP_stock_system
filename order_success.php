<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>✅ ออร์เดอร์สำเร็จ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet"> 
    <style>
        .success-box {
            max-width: 600px;
            margin: 100px auto;
            padding: 40px;
            border: 1px solid #d4edda;
            border-radius: 10px;
            background-color: #f8f9fa;
            box-shadow: 0 4px 8px rgba(0,0,0,.05);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-box text-center">
            <?php 
            $order_id = $_GET['id'] ?? 'N/A';
            ?>
            <h1 class="text-success mb-3">✅ ออร์เดอร์ของคุณถูกบันทึกแล้ว</h1>
            <p class="lead">ขอบคุณสำหรับการสั่งซื้อ! หมายเลขออร์เดอร์ของคุณคือ:</p>
            <h2 class="display-4 text-primary mb-4">#<?php echo htmlspecialchars($order_id); ?></h2>
            <p>เจ้าหน้าที่จะตรวจสอบรายการสั่งซื้อของคุณ</p>
            
            <a href="cart.php" class="btn btn-secondary mt-4 me-2">สร้างออร์เดอร์ใหม่</a>
            <a href="index.php" class="btn btn-primary mt-4">กลับสู่หน้าแรก</a>
        </div>
    </div>
</body>
</html>