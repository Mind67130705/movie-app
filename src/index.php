<?php
include 'config.php';
$student_name = getenv('STUDENT_NAME') ?: 'N/A';
$student_nickname = getenv('STUDENT_NICKNAME') ?: 'N/A';
$student_id = getenv('STUDENT_ID') ?: 'N/A';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>หน้าหลัก - ข้อมูลส่วนตัว</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        .container { max-width: 900px; margin: auto; background: #fff; padding: 30px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .nav-bar { margin-bottom: 20px; padding: 10px; background-color: #333; }
        .nav-bar a { color: white; text-decoration: none; padding: 10px 15px; margin-right: 10px; border-radius: 4px; background-color: #5cb85c; }
        .nav-bar a:hover { background-color: #4cae4c; }
        .student-info p { margin: 5px 0; font-size: 1.1em; }
    </style>
</head>
<body>
    <div class="container">
        
        <div class="nav-bar">
            <a href="index.php" style="background-color: #f0ad4e;">หน้าหลัก</a>
            <a href="crud.php">จัดการข้อมูลภาพยนตร์ (CRUD)</a>
        </div>
        
        <h1>🌐 Web Application (PHP+Docker)</h1>
        
        <h2>👤 ข้อมูลส่วนตัว</h2>
        <div class="student-info">
            <p><strong>ชื่อ-นามสกุล:</strong> <?php echo htmlspecialchars($student_name); ?></p>
            <p><strong>ชื่อเล่น:</strong> <?php echo htmlspecialchars($student_nickname); ?></p>
            <p><strong>รหัสนักศึกษา:</strong> <?php echo htmlspecialchars($student_id); ?></p>
        </div>
        
        <p style="margin-top: 30px;">กรุณากดปุ่ม "จัดการข้อมูลภาพยนตร์ (CRUD)" เพื่อไปหน้าจัดการข้อมูลภาพยนตร์</p>


    </div>
</body>
</html>
