<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOG IN</title>
    <link rel="stylesheet" href="{{ asset('fonts/material-icon/css/material-design-iconic-font.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist_login/css/style.css') }}">
</head>
<body>
<div class="main">
    <section class="sign-in">
        <div class="container">
            <div class="signin-content">
                <div class="signin-image">
                    <figure><img src="{{ asset('dist_login/images/logo.png') }}" alt="logo"></figure>
                </div>

                <div class="signin-form">
                    <h2 class="form-title">LOG IN</h2>

                    @if(session('error'))
                        <div class="alert-dangers">{{ session('error') }}</div>
                    @endif
                    @if(session('success'))
                        <div class="alert-success">{{ session('success') }}</div>
                    @endif

                    <form method="POST" action="{{ route('login.post') }}" class="register-form" id="login-form">
                        @csrf
                        <div class="form-group">
                            <label for="email"><i class="zmdi zmdi-email"></i></label>
                            <input type="email" name="email" id="email" placeholder="Alamat Email" required />
                        </div>
                        <div class="form-group" style="display:flex;align-items:center;position:relative;">
                            <label for="password"><i class="zmdi zmdi-lock"></i></label>
                            <input type="password" name="password" id="password" placeholder="Password" required style="flex:1;padding-right:30px;"/>
                            <i class="zmdi zmdi-eye" id="togglePassword" style="cursor:pointer;position:absolute;right:10px;"></i>
                        </div>
                        <div class="form-group form-button">
                            <input type="submit" class="form-submit" value="Log in" />
                        </div>
                    </form>

                    <div><p>Belum punya akun?</p><a href="{{ route('register') }}">Register</a></div>
                </div>
            </div>
        </div>
    </section>
</div>

<script src="{{ asset('dist_login/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('dist_login/js/main.js') }}"></script>
<script>
document.getElementById('togglePassword').addEventListener('click', function () {
  let input = document.getElementById('password');
  input.type = input.type === 'password' ? 'text' : 'password';
});
</script>
</body>
</html>
