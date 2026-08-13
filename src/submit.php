<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$name    = trim($_POST['name'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$email   = trim($_POST['email'] ?? '');
$service = trim($_POST['service'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $phone === '') {
    echo json_encode([
        'ok' => false,
        'msg' => 'กรุณากรอกชื่อและเบอร์โทรศัพท์ให้ครบถ้วน',
    ]);
    exit;
}

// ในสภาพแวดล้อมจริง ให้เก็บข้อมูลลงฐานข้อมูลหรือส่งอีเมลแจ้งทีมงาน
// ตัวอย่างนี้คืนค่า JSON เพื่อทดสอบการทำงานของฟอร์ม

echo json_encode([
    'ok' => true,
    'msg' => 'ส่งข้อมูลเรียบร้อยแล้ว ทีมงานจะติดต่อกลับภายใน 1-2 วันทำการ',
    'data' => [
        'name' => $name,
        'phone' => $phone,
        'email' => $email,
        'service' => $service,
        'message' => $message,
    ],
]);
