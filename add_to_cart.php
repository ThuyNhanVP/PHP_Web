<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);
    $so_luong = isset($_POST['so_luong']) ? intval($_POST['so_luong']) : 1;
    $_SESSION['cart'][] = [
        'product_id' => $product_id,
        'so_luong' => $so_luong
    ];
    $_SESSION['cart_open_time'] = time(); // reset thời gian mỗi lần thêm
}

header("Location: cart.php");
exit();
