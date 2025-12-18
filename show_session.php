<?php
session_start();

// ตรวจสอบว่ามีการล็อกอินหรือไม่
if (!isset($_SESSION['username']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อมูลผู้ใช้</title>
</head>
<body>

<h2>ข้อมูล Session</h2>

<p>
    ชื่อผู้ใช้: 
    <?php echo htmlspecialchars($_SESSION['username']); ?>
</p>

<p>
    สิทธิ์: 
    <?php echo htmlspecialchars($_SESSION['role']); ?>
</p>

</body>
</html>
