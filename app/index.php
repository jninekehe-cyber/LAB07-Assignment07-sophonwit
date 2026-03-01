<?php
// เปิดโหมดแสดง Error ทั้งหมด
ini_set('display_errors', 1);
error_reporting(E_ALL);

$host = 'db-server';
$db   = 'registration_db';
$user = 'sophonwit';
$pass_file = '/run/secrets/db_pass_pass';

if (!file_exists($pass_file)) {
    die("Error: ไม่พบไฟล์รหัสผ่านที่ $pass_file");
}
$pass = trim(file_get_contents($pass_file));

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query('SELECT * FROM students');
    
    echo "<h1>ระบบลงทะเบียนกิจกรรม (Event Registration System)</h1>";
    echo "<h2>จัดทำโดย: Sophonwit Sukniyomcharoen (1660702679)</h2>";
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
    echo "<tr style='background-color: #f2f2f2;'><th>Student ID</th><th>Name</th><th>Username</th><th>Email</th><th>Status</th></tr>";
    
    while ($row = $stmt->fetch()) {
        echo "<tr>";
        echo "<td>{$row['student_id']}</td>";
        echo "<td>{$row['full_name']}</td>";
        echo "<td>{$row['username']}</td>";
        echo "<td>{$row['email']}</td>";
        echo "<td>{$row['status']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} catch (\PDOException $e) {
    echo "<h1 style='color:red;'>เกิดข้อผิดพลาดในการเชื่อมต่อฐานข้อมูล!</h1>";
    echo "<b>สาเหตุ (Error):</b> " . $e->getMessage() . "<br><br>";
    echo "<b>Host:</b> $host <br>";
    echo "<b>Database:</b> $db <br>";
    echo "<b>User:</b> $user <br>";
}
?>