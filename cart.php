<?php
session_start();
include_once("connect.php");

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (!isset($_SESSION['cart_open_time'])) {
    $_SESSION['cart_open_time'] = time();
}

$time_left = 30 - (time() - $_SESSION['cart_open_time']);

if ($time_left <= 0) {
    unset($_SESSION['cart']);
    unset($_SESSION['cart_open_time']);
    $msg = "Giỏ hàng đã hết thời gian (30 giây) và được xóa!";
    $cart_items = [];
} else {
    $cart_items = $_SESSION['cart'] ?? [];
}

function formatVND($number) {
    return number_format($number, 0, ',', '.') . ' VND';
}

$totalPrice = 0;
$products = [];
if (count($cart_items) > 0) {
    foreach ($cart_items as $item) {
        $product_id = $item['product_id'];
        $so_luong = $item['so_luong'] ?? 1;
        $stmt = $conn->prepare("SELECT name, price FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $stmt->bind_result($name, $price);
        if ($stmt->fetch()) {
            $products[] = [
                'name' => $name,
                'price' => $price,
                'so_luong' => $so_luong
            ];
            $totalPrice += $price * $so_luong;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Giỏ hàng</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px auto;
            max-width: 600px;
            background-color: #f8f8f8;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
            border-bottom: 2px solid #007bff;
            padding-bottom: 8px;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        ul li {
            background: #fff;
            margin: 8px 0;
            padding: 12px 16px;
            border-radius: 6px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            font-weight: 600;
            color: #555;
        }
        .total {
            margin-top: 20px;
            font-weight: bold;
            font-size: 18px;
            color: #007bff;
            background-color: #e9f5ff;
            padding: 12px 16px;
            border-radius: 6px;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
        }
        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: white;
            background-color: #007bff;
            padding: 10px 20px;
            border-radius: 6px;
            transition: background-color 0.3s ease;
        }
        a:hover {
            background-color: #0056b3;
        }
        p.msg {
            color: red;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .timer {
            font-size: 16px;
            color: #007bff;
            margin-top: 10px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<h2>Giỏ hàng</h2>

<?php if (isset($msg)) : ?>
    <p class="msg"><?= htmlspecialchars($msg) ?></p>
<?php endif; ?>

<ul>
    <?php if (count($products) > 0): ?>
        <?php foreach ($products as $p): ?>
            <li><?= htmlspecialchars($p['name']) ?> - <?= formatVND($p['price']) ?> x <?= $p['so_luong'] ?></li>
        <?php endforeach; ?>
    <?php else: ?>
        <li>Giỏ hàng trống</li>
    <?php endif; ?>
</ul>

<?php if (count($products) > 0): ?>
    <div class="total">
        Tổng tiền đơn hàng: <?= formatVND($totalPrice) ?>
    </div>
<?php endif; ?>

<?php if (!isset($msg)) : ?>
    <div class="timer">
        Thời gian còn lại để giữ giỏ hàng: <span id="countdown"><?= $time_left ?></span> giây
    </div>
<?php endif; ?>

<a href="index.php">Quay lại mua sắm</a>
<a href="#" id="showImageBtn">Thanh toán</a>
<div id="imageContainer" style="display:none; margin-top:15px;">
    <img src="img/Untitled.png" alt="QR" style="border-radius:6px;box-shadow:0 1px 3px rgba(0,0,0,0.1); width:100%; max-width:280px; display:block; margin:0 auto;">
</div>

<?php if (count($products) > 0 && !isset($msg)): ?>
    <form method="POST" action="xac_nhan_don.php" style="margin-top: 20px; text-align: center;">
        <button type="submit" name="xacnhan" style="
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;">
            Xác nhận đơn hàng
        </button>
    </form>
<?php endif; ?>

<script>
    document.getElementById('showImageBtn').onclick = function(e) {
        e.preventDefault();
        document.getElementById('imageContainer').style.display = 'block';
    };

    let timeLeft = <?= $time_left ?>;
    const countdownEl = document.getElementById('countdown');

    if(countdownEl) {
        const timer = setInterval(() => {
            timeLeft--;
            if (timeLeft <= 0) {
                clearInterval(timer);
                countdownEl.textContent = 0;
                alert("Giỏ hàng đã hết thời gian (30 giây) và được xóa!");
                location.reload();
            } else {
                countdownEl.textContent = timeLeft;
            }
        }, 1000);
    }
</script>

</body>
</html>
