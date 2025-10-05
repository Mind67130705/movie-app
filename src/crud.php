<?php
include 'config.php';

// --- (ส่วนจัดการ CRUD: ADD, DELETE, UPDATE) ---
// **ADD**
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add') {
    $title = trim($_POST['title']);
    $year = (int)$_POST['year'];
    if (!empty($title) && $year > 0) {
        $stmt = $conn->prepare("INSERT INTO movies (title, year) VALUES (:title, :year)");
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':year', $year);
        $stmt->execute();
        header("Location: crud.php");
        exit();
    }
}

// **DELETE**
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM movies WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        header("Location: crud.php");
        exit();
    }
}

// **UPDATE**
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'update') {
    $id = (int)$_POST['id'];
    $title = trim($_POST['title']);
    $year = (int)$_POST['year'];
    if ($id > 0 && !empty($title) && $year > 0) {
        $stmt = $conn->prepare("UPDATE movies SET title = :title, year = :year WHERE id = :id");
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':year', $year);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        header("Location: crud.php");
        exit();
    }
}

// **READ** (ดึงรายการทั้งหมด)
$movies = $conn->query("SELECT * FROM movies ORDER BY year DESC")->fetchAll(PDO::FETCH_ASSOC);

// ตรวจสอบว่ามีการส่งค่าแก้ไขมาหรือไม่ (แสดงฟอร์มแก้ไข)
$edit_movie = null;
if (isset($_GET['edit_id'])) {
    $id = (int)$_GET['edit_id'];
    $stmt = $conn->prepare("SELECT * FROM movies WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $edit_movie = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการข้อมูลภาพยนตร์ (CRUD)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        .container { max-width: 900px; margin: auto; background: #fff; padding: 30px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .nav-bar { margin-bottom: 20px; padding: 10px; background-color: #333; }
        .nav-bar a { color: white; text-decoration: none; padding: 10px 15px; margin-right: 10px; border-radius: 4px; background-color: #5cb85c; }
        .nav-bar a:hover { background-color: #4cae4c; }
        .crud-form, .edit-form { margin-bottom: 30px; padding: 15px; border: 1px solid #ddd; background: #f9f9f9; }
        .crud-form input, .edit-form input, .crud-form button, .edit-form button { padding: 10px; margin: 5px; border: 1px solid #ccc; border-radius: 4px; }
        .crud-form button, .edit-form button { background-color: #5cb85c; color: white; cursor: pointer; border: none; }
        .edit-form button { background-color: #f0ad4e; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #333; color: white; }
        .action-links a { margin-right: 10px; text-decoration: none; color: #337ab7; }
        .detail-link { color: #5cb85c; font-weight: bold; }
        .delete-link { color: #d9534f; }
    </style>
</head>
<body>
    <div class="container">
        
        <div class="nav-bar">
            <a href="index.php">หน้าหลัก</a>
            <a href="crud.php" style="background-color: #f0ad4e;">จัดการข้อมูลภาพยนตร์ (CRUD)</a>
        </div>
        
        <h2>🎬 จัดการข้อมูลภาพยนตร์ (เพิ่ม/แก้ไข/ลบ)</h2>

        <?php if ($edit_movie): ?>
        <div class="edit-form">
            <h3>แก้ไขภาพยนตร์: <?php echo htmlspecialchars($edit_movie['title']); ?></h3>
            <form method="POST" action="crud.php">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($edit_movie['id']); ?>">
                <input type="text" name="title" value="<?php echo htmlspecialchars($edit_movie['title']); ?>" placeholder="ชื่อภาพยนตร์" required>
                <input type="number" name="year" value="<?php echo htmlspecialchars($edit_movie['year']); ?>" placeholder="ปีที่ฉาย" required>
                <button type="submit">บันทึกการแก้ไข</button>
                <a href="crud.php"><button type="button" style="background-color: #6c757d;">ยกเลิก</button></a>
            </form>
        </div>
        <?php else: ?>
        <div class="crud-form">
            <h3>เพิ่มภาพยนตร์ใหม่</h3>
            <form method="POST" action="crud.php">
                <input type="hidden" name="action" value="add">
                <input type="text" name="title" placeholder="ชื่อภาพยนตร์" required>
                <input type="number" name="year" placeholder="ปีที่ฉาย (เช่น 2024)" required>
                <button type="submit">เพิ่มภาพยนตร์</button>
            </form>
        </div>
        <?php endif; ?>

        <h2>🎥 รายชื่อภาพยนตร์ (คลิกดูรายละเอียด)</h2>
        <?php if (count($movies) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ชื่อภาพยนตร์ (Title)</th>
                    <th>ปีที่ฉาย (Year)</th>
                    <th>จัดการ</th>
                    <th>รายละเอียด</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($movies as $movie): ?>
                <tr>
                    <td><?php echo htmlspecialchars($movie['id']); ?></td>
                    <td><?php echo htmlspecialchars($movie['title']); ?></td>
                    <td><?php echo htmlspecialchars($movie['year']); ?></td>
                    <td class="action-links">
                        <a href="crud.php?edit_id=<?php echo htmlspecialchars($movie['id']); ?>">แก้ไข</a> |
                        <a class="delete-link" href="crud.php?delete_id=<?php echo htmlspecialchars($movie['id']); ?>" 
                           onclick="return confirm('ยืนยันการลบ <?php echo addslashes($movie['title']); ?>?');">ลบ</a>
                    </td>
                    <td>
                        <a href="detail.php?id=<?php echo htmlspecialchars($movie['id']); ?>" class="detail-link">ดูรายละเอียด/เพิ่มข้อมูล</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p>ไม่มีข้อมูลภาพยนตร์ในระบบ</p>
        <?php endif; ?>

    </div>
</body>
</html>
