<?php
session_start();
include "conniction.php";

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "طريقة الطلب غير صحيحة"]);
    exit;
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';






// تشفير كلمة المرور
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

// التحقق من وجود المستخدم مسبقًا
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);

if ($stmt->rowCount() > 0) {
    echo json_encode(["status" => "error", "message" => "Username already exists Please choose another one."], JSON_UNESCAPED_UNICODE);
    exit;
}

// إدخال المستخدم
$stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$stmt->execute([$username, $hashed_password]);

// تسجيل دخول تلقائي
$_SESSION['user_id'] = $pdo->lastInsertId();
$_SESSION['username'] = $username;

// نجاح العملية
echo json_encode([
    "status" => "success",
    "message" => "✔ تم إنشاء الحساب بنجاح",
    "redirect_url" => "login.php"
], JSON_UNESCAPED_UNICODE);
exit;
?>