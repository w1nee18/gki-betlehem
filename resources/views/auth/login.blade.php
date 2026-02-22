<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GKI Betlehem</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gkiLogo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
</head>

<body class="login-page">
    <div class="login-container">
        <div class="login-left">
            <div class="logo-container">
                <img src="{{ asset('images/logo.png') }}" alt="GKI Betlehem Logo">
            </div>
        </div>

        <div class="login-right">
            <div class="login-card">
                <div class="login-header">
                    <h1>Selamat Datang !</h1>
                    <p>Silahkan login untuk melanjutkan</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger"
                        style="background-color: #f8dbdb; color: #d00; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                        @foreach($errors->all() as $error)
                            {{ $error }}
                        @endforeach
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger"
                        style="background-color: #f8dbdb; color: #d00; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                        {{ session('error') }}
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <div class="input-wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect width="20" height="16" x="2" y="4" rx="2" />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                            <input type="email" name="email" class="form-input" placeholder="Email Address" required
                                value="{{ old('email') }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            <input type="password" name="password" class="form-input" placeholder="Password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-login-submit">Login</button>
                </form>

                <div class="forgot-password">
                    <a href="#">Lupa Password?</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>