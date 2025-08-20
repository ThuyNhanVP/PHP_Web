<?php
session_start();
header('Content-Type: application/json');
include_once("connect.php");

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Dữ liệu không hợp lệ!']);
    exit;
}

$ho_ten = trim($data['ho_ten'] ?? '');
$username = trim($data['username'] ?? '');
$password = $data['password'] ?? '';
$phone = trim($data['phone'] ?? '');

if (!$ho_ten || !$username || !$password || !$phone) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng nhập đầy đủ thông tin!']);
    exit;
}
if (!preg_match('/^0(3|5|7|8|9)[0-9]{8}$/', $phone)) {
    echo json_encode(['success' => false, 'message' => 'Số điện thoại Việt Nam không hợp lệ!']);
    exit;
}

// Kiểm tra trùng username
$stmt = $conn->prepare("SELECT id FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Tên đăng nhập đã tồn tại!']);
    exit;
}
$stmt->close();

// Lưu tài khoản mới
$hashed_password = md5($password);
$stmt = $conn->prepare("INSERT INTO user (ho_ten, username, password, SDT) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $ho_ten, $username, $hashed_password, $phone);
if ($stmt->execute()) {
    // Lưu thời gian khuyến mãi cho user vừa đăng ký
    $promo_start = date('Y-m-d H:i:s');
    $promo_end = date('Y-m-d H:i:s', time() + 7200); // 2 tiếng sau
    $updatePromo = $conn->prepare("UPDATE user SET promo_start = ?, promo_end = ? WHERE username = ?");
    $updatePromo->bind_param("sss", $promo_start, $promo_end, $username);
    $updatePromo->execute();
    $updatePromo->close();

    echo json_encode(['success' => true, 'message' => 'Đăng ký thành công!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Lỗi khi đăng ký!']);
}

$stmt->close();
?>