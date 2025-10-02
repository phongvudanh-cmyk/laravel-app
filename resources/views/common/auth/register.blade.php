<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="login-container">
        <h2>ĐĂNG NHẬP TÀI KHOẢN</h2>
        <p>Nếu bạn có tài khoản xin vui lòng đăng nhập</p>

        <div class="login-box">
            <!-- Form Đăng kí -->
            <div class="login-form">
                <h3>ĐĂNG NHẬP TÀI KHOẢN</h3>
                <form method="POST" action ="/login" >
                    @csrf
                    <label for = "username" >HỌ VÀ TÊN  </label>
                    <input type = "text" id= "username" name = "username"  required >

                    <label for="email">EMAIL:<span>*</span></label>
                    <input type="email" id="email" name="email" required>

                    <label for="email">ĐỊA CHỈ:<span>*</span></label>
                    <input type="text" id="address" name="address">

                    <label for="email">ĐIỆN THOẠI:<span>*</span></label>
                    <input type="text" id="number_phone" name="number_phone">

                    <label for="password">MẬT KHẨU:<span>*</span></label>
                    <input type="password" id="password" name="password" required>

                    <button type="submit">ĐĂNG NHẬP</button>
                </form>
            </div>

            <!-- Đăng nhập -->
            <div class="register-box">
                <h3>ĐĂNG NHẬP</h3>
                <p>
                    Đăng nhập tài khoản nếu bạn đã có tài khoản. 
                    Đăng nhập tài khoản để theo dõi đơn đặt hàng, vận chuyển và đặt hàng được thuận lợi
                </p>
                <a href="{{ route('login') }}">
                    <button class="register-btn">ĐĂNG NHẬP</button>
                </a>
            </div>
        </div>
    </div>
</body>
</html>