<!-- localhost/DkyDnhap/FormDky.php -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký</title>
</head>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
        font-family: Arial, sans-serif;
    }

    form {
        width: 300px;
        margin: 120px auto;
        padding: 20px;
        background-color: #fff;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    form input[type="text"],
    form input[type="password"] {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
    }


    form input[type="reset"] {
        width: 48%;
        padding: 10px;
        margin: 10px 1%;
        border: none;
        border-radius: 5px;
        background-color: rgb(144, 144, 144);
        color: black;
        cursor: pointer;
    }

    form input[type="submit"] {
        width: 48%;
        padding: 10px;
        margin: 10px 1%;
        border: none;
        border-radius: 5px;
        background-color: #28a745;
        color: white;
        cursor: pointer;
    }

    form input[type="submit"]:hover,
    form input[type="reset"]:hover {
        background-color: #218838;
    }

    .btn {
        display: flex;
        justify-content: space-between;
    }
</style>

<body>
    <div class="Main">
        <form id="form_dang_ky">
            <div>
                <h2 style="text-align: center; margin-top: 10px; margin-bottom: 20px;">Đăng ký</h2>
            </div>
            <div>
                <label><strong>Nhập họ tên</strong></label><br>
                <input type="text" name="ho_ten" size="30" placeholder="Họ tên đầy đủ" required>
            </div>
            <div>
                <label><strong>Tên đăng nhập</strong></label><br>
                <input type="text" name="username" minlength="8" size="30"
                    placeholder="Tên đăng nhập tối thiểu 8 ký tự" required>
            </div>
            <div>
                <label><strong>Nhập mật khẩu</strong></label><br>
                <input type="password" name="password" size="30" placeholder="Mật khẩu" required>
            </div>
            <div>
                <label><strong>Số điện thoại</strong></label><br>
                <input type="text" name="phone" size="30" placeholder="Số điện thoại" pattern="[0-9]{10,11}" required>
            </div>
            <p style="text-align: left; font-size: 14px;margin-left: 80px;">Đã có tài khoản? <a
                    href="FormDnhap.php">Đăng nhập</a></p>
            <div class="btn">
                <input type="reset" value="Nhập lại">
                <input type="submit" value="Đăng ký">
            </div>
            <div id="result" style="margin-top:10px;color:red;"></div>
        </form>
    </div>
    <script>
        document.getElementById('form_dang_ky').addEventListener('submit', async function (e) {
            e.preventDefault();
            const form = e.target;
            const data = {
                ho_ten: form.ho_ten.value,
                username: form.username.value,
                password: form.password.value,
                phone: form.phone.value
            };
            const res = await fetch('XLDK.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            const result = await res.json();
            document.getElementById('result').textContent = result.message;
            if (result.success) {
                document.getElementById('result').style.color = 'green';
                setTimeout(() => window.location.href = 'FormDnhap.php', 1000); // Chuyển hướng sau 1 giây
            } else {
                document.getElementById('result').style.color = 'red';
            }
        });
    </script>
</body>

</html>