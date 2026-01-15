<?php
$host = "localhost";
$dbname = "it67040233123";
$user = "it67040233123";
$pass = "R0H1A9X3";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ : " . $e->getMessage());
}
?>
