<?php
session_start();
include_once("connect.php");

if (!isset($_SESSION['username'])) {
    die("Bạn cần đăng nhập để xác nhận đơn hàng.");
}

// Lấy user_id từ username
$user_id = null;
$stmt = $conn->prepare("SELECT id FROM user WHERE username = ?");
$stmt->bind_param("s", $_SESSION['username']);
$stmt->execute();
$stmt->bind_result($user_id);
$stmt->fetch();
$stmt->close();

if (!$user_id) {
    die("Không tìm thấy người dùng.");
}

if (isset($_POST['xacnhan']) && !empty($_SESSION['cart'])) {
    $cart = $_SESSION['cart'];

    // Lưu đơn hàng
    $stmt = $conn->prepare("INSERT INTO don_hang (user_id) VALUES (?)");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $don_hang_id = $stmt->insert_id;
    $stmt->close();

    // Lưu chi tiết đơn hàng
    $stmt = $conn->prepare("INSERT INTO chi_tiet_don_hang (don_hang_id, product_id, so_luong) VALUES (?, ?, ?)");
    foreach ($cart as $item) {
        // $item phải là mảng ['product_id' => ..., 'so_luong' => ...]
        $product_id = $item['product_id'];
        $so_luong = $item['so_luong'] ?? 1;
        $stmt->bind_param("iii", $don_hang_id, $product_id, $so_luong);
        $stmt->execute();
    }
    $stmt->close();

    unset($_SESSION['cart']);
    unset($_SESSION['cart_open_time']);

    echo "<script>alert('Đơn hàng đã được lưu!'); window.location.href='index.php';</script>";
} else {
    echo "<script>alert('Giỏ hàng rỗng hoặc lỗi xác nhận!'); window.location.href='cart.php';</script>";
}
?>
