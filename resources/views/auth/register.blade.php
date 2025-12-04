<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="{{ asset('fonts/material-icon/css/material-design-iconic-font.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist_login/css/style.css') }}">
</head>
<body>
<div class="main">
    <section class="signup">
        <div class="container">
            <div class="signup-content">
                <div class="signup-form">
                    <h2 class="form-title">Register</h2>

                    @if($errors->any())
                        <div class="alert-dangers">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('register.post') }}" method="POST" class="register-form" id="register-form">
                        @csrf
                        <div class="form-group">
                            <label for="name"><i class="zmdi zmdi-account"></i></label>
                            <input type="text" name="name" id="name" placeholder="Nama" value="{{ old('name') }}" required />
                        </div>
                        <div class="form-group">
                            <label for="username"><i class="zmdi zmdi-account"></i></label>
                            <input type="text" name="username" id="username" placeholder="Username" value="{{ old('username') }}" required />
                        </div>
                        <div class="form-group">
                            <label for="email"><i class="zmdi zmdi-email"></i></label>
                            <input type="email" name="email" id="email" placeholder="Alamat Email" value="{{ old('email') }}" required />
                        </div>
                        <div class="form-group" style="display:flex;align-items:center;position:relative;">
                            <label for="password"><i class="zmdi zmdi-lock"></i></label>
                            <input type="password" name="password" id="password" placeholder="Password" required style="flex:1;padding-right:30px;"/>
                            <i class="zmdi zmdi-eye" id="togglePassword" style="cursor:pointer;position:absolute;right:10px;"></i>
                        </div>
                        <div class="form-group" style="display:flex;align-items:center;position:relative;">
                            <label for="password_confirmation"><i class="zmdi zmdi-lock"></i></label>
                            <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Konfirmasi Password" required style="flex:1;padding-right:30px;"/>
                            <i class="zmdi zmdi-eye" id="togglePassword2" style="cursor:pointer;position:absolute;right:10px;"></i>
                        </div>
                        <div class="form-group form-button">
                            <input type="submit" class="form-submit" value="Register"/>
                        </div>
                        <div>
                            <p>Sudah punya akun?</p>
                            <a href="{{ route('login') }}">LOG IN</a>
                        </div>
                    </form>
                </div>
                <div class="signup-image">
                    <figure><img src="{{ asset('dist_login/images/logo.png') }}" alt="logo"></figure>
                </div>
            </div>
        </div>
    </section>
</div>

<script src="{{ asset('dist_login/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('dist_login/js/main.js') }}"></script>
<script>
const toggle = (eyeId, inputId) => {
  document.getElementById(eyeId).addEventListener('click', function () {
    const input = document.getElementById(inputId);
    input.type = input.type === 'password' ? 'text' : 'password';
  });
};
toggle('togglePassword', 'password');
toggle('togglePassword2', 'password_confirmation');
</script>
</body>
</html>
