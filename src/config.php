<?php
// กำหนดข้อมูลการเชื่อมต่อจาก Environment Variables
$servername = getenv('DB_HOST') ?: 'db';
$dbname = getenv('DB_NAME') ?: 'movie_db';
$username = getenv('DB_USER') ?: 'movie_user';
$password = getenv('DB_PASS') ?: 'supersecurepass';

$conn = null;

try {
    // ใช้ PDO (PHP Data Objects) ในการเชื่อมต่อ
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    // ตั้งค่าให้ PDO throw exception เมื่อเกิด error
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // ----------------------------------------------------
    // ตรวจสอบและสร้าง Table หากยังไม่มี (รวม director และ description)
    // ----------------------------------------------------
    $table_check = $conn->query("SHOW TABLES LIKE 'movies'")->fetch();

    if (!$table_check) {
        // สร้างตาราง movies
        $sql = "CREATE TABLE movies (
            id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            year INT(4) NOT NULL,
            director VARCHAR(100) NULL,             /* ผู้กำกับ */
            description TEXT NULL,                  /* คำบรรยาย */
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $conn->exec($sql);
        
        // เพิ่มข้อมูลตัวอย่าง
        $conn->exec("INSERT INTO movies (title, year, director, description) VALUES ('Inception', 2010, 'Christopher Nolan', 'A thief who steals corporate secrets through use of dream-sharing technology.');");
        $conn->exec("INSERT INTO movies (title, year, director, description) VALUES ('The Matrix', 1999, 'Lana Wachowski', 'A computer hacker learns from mysterious rebels about the true nature of his reality.');");
    }
} catch(PDOException $e) {
    // แสดงข้อความ error หากเชื่อมต่อไม่ได้
    die("Connection failed: " . $e->getMessage());
}
?>
