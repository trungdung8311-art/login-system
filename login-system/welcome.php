<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chính</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .welcome-box {
            text-align: center;
        }
        .logout-btn {
            background: #dc3545;
            margin-top: 20px;
        }
        .logout-btn:hover {
            background: #c82333;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="welcome-box">
            <h2>Chào mừng, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
            <p>Bạn đã đăng nhập thành công vào hệ thống.</p>
            <a href="logout.php"><button class="logout-btn">Đăng xuất</button></a>
        </div>
    </div>
</body>
</html>