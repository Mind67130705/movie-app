<?php
include 'config.php';

$movie = null;
$movie_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($movie_id > 0) {
    // ดึงข้อมูลภาพยนตร์จาก ID
    $stmt = $conn->prepare("SELECT * FROM movies WHERE id = :id");
    $stmt->bindParam(':id', $movie_id);
    $stmt->execute();
    $movie = $stmt->fetch(PDO::FETCH_ASSOC);
}

// **การประมวลผลการอัปเดตข้อมูลเพิ่มเติม (Director, Description)**
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'update_detail') {
    $id = (int)$_POST['id'];
    $director = trim($_POST['director']);
    $description = trim($_POST['description']);
    
    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE movies SET director = :director, description = :description WHERE id = :id");
        $stmt->bindParam(':director', $director);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        // Redirect กลับมาที่หน้าเดิมเพื่อให้ข้อมูลอัปเดต
        header("Location: detail.php?id=" . $id);
        exit();
    }
}

if (!$movie) {
    header("Location: crud.php"); // ถ้าไม่มี ID หรือหาหนังไม่เจอ ให้กลับไปหน้า CRUD
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายละเอียด: <?php echo htmlspecialchars($movie['title']); ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        .container { max-width: 900px; margin: auto; background: #fff; padding: 30px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .nav-bar { margin-bottom: 20px; padding: 10px; background-color: #333; }
        .nav-bar a { color: white; text-decoration: none; padding: 10px 15px; margin-right: 10px; border-radius: 4px; background-color: #5cb85c; }
        .nav-bar a:hover { background-color: #4cae4c; }
        .detail-item { margin-bottom: 15px; }
        .detail-item strong { display: inline-block; width: 120px; }
        .update-form { padding: 15px; border: 1px solid #ccc; background: #f9f9f9; }
        .update-form textarea, .update-form input[type="text"] { width: 100%; padding: 10px; margin-bottom: 10px; box-sizing: border-box; }
        .update-form button { padding: 10px 20px; background-color: #337ab7; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        
        <div class="nav-bar">
            <a href="index.php">หน้าหลัก</a>
            <a href="crud.php">จัดการข้อมูลภาพยนตร์ (CRUD)</a>
            <a href="detail.php?id=<?php echo htmlspecialchars($movie['id']); ?>" style="background-color: #f0ad4e;">รายละเอียดภาพยนตร์</a>
        </div>

        <h1>🎬 รายละเอียดภาพยนตร์: <?php echo htmlspecialchars($movie['title']); ?></h1>
        
        <div class="detail-item"><strong>ID:</strong> <?php echo htmlspecialchars($movie['id']); ?></div>
        <div class="detail-item"><strong>ชื่อภาพยนตร์:</strong> <?php echo htmlspecialchars($movie['title']); ?></div>
        <div class="detail-item"><strong>ปีที่ฉาย:</strong> <?php echo htmlspecialchars($movie['year']); ?></div>
        <div class="detail-item"><strong>ผู้กำกับ:</strong> <?php echo htmlspecialchars($movie['director'] ?: '- ไม่ระบุ -'); ?></div>
        <div class="detail-item"><strong>คำบรรยาย:</strong> <p><?php echo nl2br(htmlspecialchars($movie['description'] ?: '- ไม่ระบุ -')); ?></p></div>
        
        <hr>

        <h2>📝 เพิ่มเติม/แก้ไขข้อมูล</h2>
        
        <div class="update-form">
            <form method="POST" action="detail.php?id=<?php echo htmlspecialchars($movie['id']); ?>">
                <input type="hidden" name="action" value="update_detail">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($movie['id']); ?>">
                
                <label for="director">ผู้กำกับ:</label>
                <input type="text" id="director" name="director" value="<?php echo htmlspecialchars($movie['director']); ?>" placeholder="ชื่อผู้กำกับ">

                <label for="description">คำบรรยาย (Synopsis):</label>
                <textarea id="description" name="description" rows="5" placeholder="เพิ่มคำบรรยายหรือรายละเอียดอื่น ๆ"><?php echo htmlspecialchars($movie['description']); ?></textarea>
                
                <button type="submit">บันทึกข้อมูลเพิ่มเติม</button>
            </form>
        </div>

        <p style="margin-top: 20px;">
            <a href="crud.php">← กลับสู่หน้าจัดการภาพยนตร์</a>
        </p>

    </div>
</body>
</html>
