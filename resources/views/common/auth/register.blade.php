<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset("css/common/register.css") }}">
    <title>Choppe</title>
</head>

<body>
    <div class="login-container">
        <h2>ĐĂNG KÝ TÀI KHOẢN</h2>
        <p>Nếu bạn chưa có tài khoản, hãy đăng ký ngay tại đây</p>

        <div class="login-box">
            <!-- Form Đăng kí -->
            <div class="login-form">
                <h3>ĐĂNG NHẬP TÀI KHOẢN</h3>
                <form method="POST" action="{{ route('handleRegister') }}">
                    @csrf
                    <label for="name">HỌ VÀ TÊN:</label>
                    @error('name')
                        <span class = "text-error" >{{ $message }}</span>
                    @enderror
                    <input type="text" id="name" name="name" required>

                    <label for="email">EMAIL:<span>*</span></label>
                    @error('email')
                        <span class="text-error">{{ $message }}</span>
                    @enderror
                    <input type="email" id="email" name="email" required>

                    <label for="email">ĐỊA CHỈ:<span>*</span></label>
                    <input type="text" id="address" name="address">

                    <label for="email">ĐIỆN THOẠI:<span>*</span></label>
                    <input type="text" id="phone_number" name="phone_number">

                    <label for="password">MẬT KHẨU:<span>*</span></label>
                    @error('password')
                        <span class="text-error">{{ $message }}</span>
                    @enderror
                    <input type="password" id="password" name="password" required>

                    <button type="submit">ĐĂNG KÝ</button>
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