<?php
session_start();
include_once("connect.php"); 

$promo_left = 0;
if (isset($_SESSION['username'])) {
    // Lấy thời gian khuyến mãi từ CSDL
    $stmt = $conn->prepare("SELECT promo_end FROM user WHERE username = ?");
    $stmt->bind_param("s", $_SESSION['username']);
    $stmt->execute();
    $stmt->bind_result($promo_end);
    if ($stmt->fetch() && $promo_end) {
        $promo_left = strtotime($promo_end) - time();
        if ($promo_left <= 0) {
            $promo_left = 0;
        }
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>G4 Plus</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>

<body>
    <div id="countdown-box">
        <p style="margin: 4px;">Khuyến mãi kết thúc sau:</p>
        <span id="countdown"></span>
    </div>
    <script>
        // Lấy thời gian còn lại từ PHP
        let promoLeft = <?= $promo_left ?>;
        function updateCountdown() {
            if (promoLeft <= 0) {
                document.getElementById("countdown").innerHTML = "Đã hết khuyến mãi!";
                return;
            }
            let hours = Math.floor(promoLeft / 3600);
            let minutes = Math.floor((promoLeft % 3600) / 60);
            let seconds = promoLeft % 60;
            document.getElementById("countdown").innerHTML = `${hours}h ${minutes}m ${seconds}s`;
            promoLeft--;
        }
        setInterval(updateCountdown, 1000);
        updateCountdown();
    </script>

    <section class="topmenu" style="padding-top: 2px">
        <ul>
            <li><a href="TroGiup.html">Trợ giúp</a></li>
            <li><a href="">Trình theo dõi đơn hàng</a></li>
            <img src="img/Flag_of_Vietnam.svg.png" alt="">
        </ul>
    </section>

    <div class="header_label">
        <div class="logo">

            <a href=""><img class="anh" src="img/log.png" alt=""></a>

        </div>
        <!-- Thư viện pháo hoa -->
        <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>

        <script>
            function banPhaoHoa(x, y) {
                confetti({
                    particleCount: 100,
                    spread: 70,
                    origin: { x: x, y: y }
                });
            }
            // Bắn pháo hoa ở nhiều vị trí
            setTimeout(() => {
                banPhaoHoa(0.2, 0.6);  // bên trái
                banPhaoHoa(0.5, 0.4);  // giữa
                banPhaoHoa(0.8, 0.6);  // bên phải
                banPhaoHoa(0.3, 0.3);  // góc trái trên
                banPhaoHoa(0.7, 0.3);  // góc phải trên
            }, 1000);
        </script>

    </div>

    </div>

    <div class="menu">
        <ul>
            <li><a href="index.php">TRANG CHỦ</a></li>
            <li><a href="Cv_TranNguyenThuyNhan_PHP.pdf">GIỚI THIỆU</a></li>
            <li><a href="#">LIÊN HỆ</a></li>
        </ul>
    </div>

    <div class="nothing">

    </div>

    <div class="boxlogin">
        <?php if (isset($_SESSION['username'])): ?>
            <span style="margin-right: 10px; margin-top: 6px; ; font-weight: bold; color: green;">
                Xin chào, <?= htmlspecialchars($_SESSION['username']) ?>
            </span>
            <a href="cart.php"><button>GIỎ HÀNG</button></a>
            <a href="logout.php"><button>ĐĂNG XUẤT</button></a>
        <?php else: ?>
            <a href="FormDnhap.php"><button>LOGIN</button></a>
            <a href="cart.php"><button>GIỎ HÀNG</button></a>
        <?php endif; ?>
    </div>

    <div class="product">
        <?php
        // Lấy danh sách sản phẩm từ CSDL
        $sql = "SELECT * FROM products";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()):
        ?>
        <div class="subproduct">
            <div class="imgproduct">
                <img 
                    src="<?= htmlspecialchars($row['image_main']) ?>" 
                    <?php if (!empty($row['image_hover'])): ?>
                        data-hover="<?= htmlspecialchars($row['image_hover']) ?>"
                    <?php endif; ?>
                    alt="">
            </div>
            <div class="detail">
                <p><?= number_format($row['price'], 0, ',', '.') ?> VND</p>
                <p><?= htmlspecialchars($row['name']) ?></p>
                <p><?= htmlspecialchars($row['category']) ?></p>
                <?php if (!empty($row['colors'])): ?>
                    <p><?= htmlspecialchars($row['colors']) ?></p>
                <?php endif; ?>
                <?php if (!empty($row['tag'])): ?>
                    <p style="font-weight: bold; display: inline; margin-right: 70px;"><?= htmlspecialchars($row['tag']) ?></p>
                <?php endif; ?>
                <form class="add-to-cart-form" method="POST" action="add_to_cart.php" style="display: inline;">
                    <input type="hidden" name="product" value="<?= htmlspecialchars($row['name']) ?> - <?= number_format($row['price'], 0, ',', '.') ?>">
                    <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                    <input type="hidden" name="so_luong" value="1">
                    <button type="submit">Thêm vào giỏ hàng</button>
                </form>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    </div>

    <footer
        style="width:100%;background:#222;color:#fff;padding:10px 0 20px 0;position:relative;left:0;bottom:0; margin-top: 100px;">
        <div
            style="max-width:1200px;margin:0 auto;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-start;">
            <div style="flex:1;min-width:200px;margin-bottom:20px;">
                <h3 style="margin-bottom:10px;">G4 Plus</h3>
                <p>© 2024 G4 Plus. All rights reserved.</p>
            </div>
            <div style="flex:1;min-width:200px;margin-bottom:20px;">
                <h4 style="margin-bottom:10px;">Liên hệ</h4>
                <p>Email: 2005thuynhan@gmail.com</p>
                <p>Hotline: 0965 027 644</p>
            </div>
            <div style="flex:1;min-width:200px;margin-bottom:20px;">
                <h4 style="margin-bottom:10px;">Theo dõi chúng tôi</h4>
                <a href="https://www.facebook.com/thuy.nhan.619727/"
                    style="color:#fff;margin-right:10px;text-decoration:none;"> <i class="fa-brands fa-facebook"
                        style="margin-right: 4px;"></i>Facebook</a>
                <a href="#" style="color:#fff;margin-right:10px;text-decoration:none;"> <i
                        class="fa-brands fa-instagram" style="margin-right: 4px;"></i>Instagram</a>
                <a href="#" style="color:#fff;text-decoration:none;"> <i class="fa-brands fa-youtube"
                        style="margin-right: 4px;"></i>YouTube</a>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const forms = document.querySelectorAll('.add-to-cart-form');

            forms.forEach(function (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault(); // Ngăn form gửi đi thông thường

                    const formData = new FormData(form);

                    fetch('add_to_cart.php', {
                        method: 'POST',
                        body: formData
                    })
                        .then(response => response.text())
                        .then(data => {
                            // Hiển thị thông báo trên giao diện
                            const messageBox = document.createElement('div');
                            messageBox.textContent = "Sản phẩm đã được thêm vào giỏ hàng!";
                            messageBox.style.position = 'fixed';
                            messageBox.style.top = '680px';
                            messageBox.style.right = '20px';
                            messageBox.style.backgroundColor = '#28a745';
                            messageBox.style.color = '#fff';
                            messageBox.style.padding = '10px 20px';
                            messageBox.style.borderRadius = '5px';
                            document.body.appendChild(messageBox);

                            // Tự động ẩn thông báo sau 1 giây
                            setTimeout(() => {
                                document.body.removeChild(messageBox);
                            }, 1000);
                        })
                        .catch(error => {
                            console.error('Lỗi:', error);
                            const errorBox = document.createElement('div');
                            errorBox.textContent = "Đã xảy ra lỗi khi thêm vào giỏ hàng.";
                            errorBox.style.position = 'fixed';
                            errorBox.style.top = '20px';
                            errorBox.style.right = '20px';
                            errorBox.style.backgroundColor = '#dc3545';
                            errorBox.style.color = '#fff';
                            errorBox.style.padding = '10px 20px';
                            errorBox.style.borderRadius = '5px';
                            document.body.appendChild(errorBox);

                            // Tự động ẩn thông báo sau 1 giây
                            setTimeout(() => {
                                document.body.removeChild(errorBox);
                            }, 1000);
                        });
                });
            });

            // Hover đổi ảnh sản phẩm
            document.querySelectorAll('.imgproduct img').forEach(function(img) {
                const mainSrc = img.src;
                const hoverSrc = img.getAttribute('data-hover');
                if (hoverSrc) {
                    img.addEventListener('mouseenter', function() {
                        img.src = hoverSrc;
                    });
                    img.addEventListener('mouseleave', function() {
                        img.src = mainSrc;
                    });
                }
            });
        });
    </script>

</body>

</html>