
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Owner | EVERMOMENT</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #FAF9F6;
            color: #111;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .login-container {
            width: 100%;
            max-width: 430px;
        }

        .brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            letter-spacing: 4px;
        }

        .brand span {
            color: #B08D44;
            font-size: 11px;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        /* BACK TO HOMEPAGE */
        .back-link-wrapper {
            display: flex;
            justify-content: flex-start;
            margin-bottom: 14px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 10px 16px;
            border: 1px solid #E3E2E0;
            border-radius: 5px;
            background: #FFFFFF;
            color: #444;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            transition: all .25s ease;
        }

        .back-link:hover {
            border-color: #C5A059;
            background: #FAF9F6;
            color: #B08D44;
            transform: translateX(-3px);
        }

        .login-card {
            background: white;
            padding: 36px;
            border: 1px solid #E3E2E0;
            border-top: 3px solid #C5A059;
            border-radius: 10px;
            box-shadow: 0 12px 35px rgba(0,0,0,.05);
        }

        .login-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .description {
            font-size: 13px;
            color: #777;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #DDD;
            border-radius: 5px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
        }

        input:focus {
            border-color: #C5A059;
            box-shadow: 0 0 0 2px rgba(197,160,89,.12);
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
            font-size: 12px;
            color: #666;
        }

        .remember input {
            width: 15px;
            height: 15px;
        }

        .login-button {
            width: 100%;
            padding: 14px;
            background: #111;
            color: white;
            border: 1px solid #111;
            border-radius: 5px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .login-button:hover {
            background: #C5A059;
            border-color: #C5A059;
            color: #111;
        }

        .error {
            color: #A32222;
            font-size: 12px;
            margin-top: 6px;
        }

        .success-message {
            color: #27823B;
            font-size: 12px;
            margin-bottom: 16px;
        }

        .footer {
            text-align: center;
            margin-top: 24px;
            font-size: 11px;
            color: #999;
        }

        @media(max-width:480px) {
            .login-card {
                padding: 25px;
            }

            .brand h1 {
                font-size: 31px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <!-- BRAND -->
    <div class="brand">
        <h1>EVERMOMENT</h1>
        <span>Photography Studio</span>
    </div>

    <!-- BACK TO HOMEPAGE -->
    <div class="back-link-wrapper">
        <a href="{{ route('home') }}" class="back-link">
            <span>←</span>
            <span>Kembali ke Beranda</span>
        </a>
    </div>

    <!-- LOGIN CARD -->
    <div class="login-card">

        <h2>Welcome Back</h2>

        <p class="description">
            Silakan masuk untuk mengelola studio Anda.
        </p>

        @if(session('status'))
            <p class="success-message">
                {{ session('status') }}
            </p>
        @endif

        <form method="POST" action="{{ route('owner.login.submit') }}">

            @csrf

            <div class="form-group">
                <label>Email Pemilik Studio</label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    autocomplete="username"
                    required
                    autofocus
                >

                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Kata Sandi</label>

                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan kata sandi"
                    autocomplete="current-password"
                    required
                >

                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <label class="remember">
                <input type="checkbox" name="remember" value="1">
                Ingat saya
            </label>

            <button type="submit" class="login-button">
                MASUK KE DASHBOARD
            </button>

        </form>

    </div>

    <!-- FOOTER -->
    <div class="footer">
        © {{ date('Y') }} EVERMOMENT Photography Studio
    </div>

</div>

</body>
</html>
