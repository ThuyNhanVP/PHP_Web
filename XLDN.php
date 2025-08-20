<?php
session_start();
include_once("connect.php");

// Đọc dữ liệu JSON từ body
$data = json_decode(file_get_contents('php://input'), true);

header('Content-Type: application/json');

if (!isset($data['username']) || !isset($data['password'])) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng nhập đầy đủ thông tin!']);
    exit;
}

$username = $data['username'];
$password = md5($data['password']); // Mã hóa mật khẩu

$stmt = $conn->prepare("SELECT id FROM user WHERE username = ? AND password = ?");
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $_SESSION['username'] = $username;
    $_SESSION['last_activity'] = time();
    echo json_encode(['success' => true, 'message' => 'Đăng nhập thành công!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Tên đăng nhập hoặc mật khẩu không đúng!']);
}
$stmt->close();
?>

