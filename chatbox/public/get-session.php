<?php
session_start();

header("Content-Type: application/json");

// Cho phép truy cập từ Node (port 3000)
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");

// Trường hợp browser gửi request OPTIONS trước
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

echo json_encode([
    'name' => $_SESSION["customer_name"] ?? null,
    'id' => $_SESSION["customer_id"] ?? null
]);
