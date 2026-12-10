
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Cafe Senja</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background: #f1f7f2;
        }

        /* LOGIN CARD */
        .login-box {
            width: 100%;
            max-width: 420px;
            padding: 40px;
            background: #ffffff;
            border: 1px solid #e3eee5;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(37, 91, 54, 0.08);
        }

        /* LOGO */
        .login-logo {
            width: 65px;
            height: 65px;
            margin: 0 auto 18px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #eaf5ec;
            border-radius: 18px;
            font-size: 30px;
        }

        /* JUDUL */
        h2 {
            text-align: center;
            color: #24623c;
            font-size: 27px;
            font-weight: 750;
            margin: 0 0 8px;
        }

        .subtitle {
            text-align: center;
            color: #89978d;
            font-size: 14px;
            margin: 0 0 32px;
        }

        /* FORM */
        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: #405749;
            font-size: 13px;
            font-weight: 700;
        }

        input {
            width: 100%;
            height: 47px;
            padding: 12px 14px;
            border: 1px solid #dce8df;
            border-radius: 9px;
            background: #fbfdfb;
            color: #34483a;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        input::placeholder {
            color: #a4afa7;
        }

        input:focus {
            border-color: #398653;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(57, 134, 83, 0.11);
        }

        /* TOMBOL */
        button {
            width: 100%;
            height: 47px;
            margin-top: 8px;
            border: none;
            border-radius: 9px;
            background: #287c47;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #1f6539;
            box-shadow: 0 5px 13px rgba(40, 124, 71, 0.18);
            transform: translateY(-1px);
        }

        button:active {
            transform: scale(0.99);
        }

        /* ERROR */
        .error {
            padding: 12px 14px;
            margin-bottom: 20px;
            border: 1px solid #f5d4d0;
            border-radius: 9px;
            background: #fff2f0;
            color: #c0392b;
            font-size: 13px;
            line-height: 1.5;
        }

        /* FOOTER */
        .login-footer {
            margin-top: 27px;
            padding-top: 18px;
            border-top: 1px solid #edf1ed;
            text-align: center;
            color: #a0aaa2;
            font-size: 11px;
        }

        /* RESPONSIVE */
        @media (max-width: 480px) {
            .login-box {
                padding: 30px 23px;
            }

            h2 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

    <div class="login-box">

        <div class="login-logo">☕</div>

        <h2>Cafe Senja</h2>
        <p class="subtitle"></p>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit">Masuk</button>
        </form>

        <div class="login-footer">
            © {{ date('Y') }} Cafe Senja Management System
        </div>

    </div>

</body>
</html>
