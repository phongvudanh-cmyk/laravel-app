<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../../css/login.css">
    <title>Document</title>
</head>
<body>
    <div class="login-container">
        <h2>ĐĂNG NHẬP TÀI KHOẢN</h2>
        <p>Nếu bạn có tài khoản xin vui lòng đăng nhập</p>

        <div class="login-box">
            <!-- Form Đăng nhập -->
            <div class="login-form">
                <h3>ĐĂNG NHẬP TÀI KHOẢN</h3>
                <form method="POST" action ="/login" >
                    @csrf
                    <label for="email">EMAIL:<span>*</span></label>
                    <input type="email" id="email" name="email" required>

                    <label for="password">MẬT KHẨU:<span>*</span></label>
                    <input type="password" id="password" name="password" required>

                    <button type="submit">ĐĂNG NHẬP</button>
                </form>
            </div>
 
            <!-- Đăng ký tài khoản mới -->
            <div class="register-box">
                <h3>TẠO TÀI KHOẢN MỚI</h3>
                <p>
                    Đăng ký tài khoản để mua hàng nhanh hơn. Theo dõi đơn đặt hàng, vận chuyển.
                    Cập nhật các sự kiện và chương trình giảm giá của chúng tôi.
                </p>
                <a href="{{ route('register') }}">
                    <button class="register-btn">ĐĂNG KÝ</button>
                </a>
            </div>
        </div>
    </div>
</body>
</html>