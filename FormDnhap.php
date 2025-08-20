<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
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
        margin: 150px auto;
        padding: 20px;
        background-color: #fff;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    form input[type="textbox"],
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

        <form name="form_dang_ky" method="POST" action="XLDN.php" id="form_dang_nhap">
            <div>
                <h2 style="text-align: center; margin-top: 10px; margin-bottom: 20px;">Đăng nhập</h2>
            </div>
            <div>
                <label for=""><strong>Tên đăng nhập</strong></label><br>
                <input type="textbox" minlength="8" name="username" size="30"
                    placeholder="Tên đăng nhập tối thiểu 8 ký tự" id="" required>
            </div>
            <div>
                <label for=""><strong>Nhập mật khẩu</strong></label><br>
                <input type="password" name="password" size="30" placeholder="Mật khẩu" required>
                <p style="text-align: left; font-size: 14px;margin-left: 80px;">Chưa có tài khoản? <a
                        href="FormDky.php">Đăng ký</a></p>
            </div>
            <div class="btn">
                <input type="reset" value="Nhập lại" name="" id="">
                <input type="submit" value="Đăng nhập" name="" id="">
            </div>
            <div id="result" style="margin-top:10px;color:red;"></div>
        </form>
    </div>
    <script>
    document.getElementById('form_dang_nhap').addEventListener('submit', async function (e) {
        e.preventDefault();
        const form = e.target;
        const data = {
            username: form.username.value,
            password: form.password.value
        };
        const res = await fetch('XLDN.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        const result = await res.json();
        document.getElementById('result').textContent = result.message;
        if (result.success) {
            document.getElementById('result').style.color = 'green';
            setTimeout(() => window.location.href = 'index.php', 1000);
        } else {
            document.getElementById('result').style.color = 'red';
        }
    });
    </script>
</body>

</html>