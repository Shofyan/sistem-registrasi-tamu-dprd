
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin - DPRD Kota Bogor</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f7fc;
            color: #174b7a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-wrapper {
            width: 100%;
            max-width: 430px;
            padding: 25px;
        }

        .login-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 40px rgba(23, 75, 122, 0.10);
        }

        /* LOGO DPRD */
        .logo {
            width: 72px;
            height: 72px;
            object-fit: contain;
            background: white;
            padding: 5px;
            border-radius: 50%;
            display: block;
            margin: 0 auto 20px;
            flex-shrink: 0;
        }

        h1 {
            text-align: center;
            font-size: 26px;
            margin-bottom: 8px;
            color: #174b7a;
        }

        .subtitle {
            text-align: center;
            color: #6d7d90;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #174b7a;
        }

        .input-wrapper {
            position: relative;
        }

        input {
            width: 100%;
            height: 48px;
            border: 1px solid #d5deea;
            border-radius: 9px;
            padding: 0 45px 0 14px;
            font-size: 14px;
            outline: none;
            color: #333;
        }

        input:focus {
            border-color: #174b7a;
            box-shadow: 0 0 0 3px rgba(23, 75, 122, 0.08);
        }

        .eye-button {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            cursor: pointer;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6d7d90;
        }

        .eye-button:hover {
            color: #174b7a;
        }

        .eye-icon {
            width: 20px;
            height: 20px;
        }

        .btn-login {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 9px;
            background: #174b7a;
            color: white;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-login:hover {
            background: #123f68;
        }

        .error {
            background: #ffecec;
            color: #b42323;
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .success {
            background: #e9f8ef;
            color: #16803c;
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #174b7a;
            text-decoration: none;
            font-size: 14px;
        }

        .back:hover {
            text-decoration: underline;
        }

        .footer {
            text-align: center;
            color: #8a98a8;
            font-size: 12px;
            margin-top: 20px;
        }

        @media (max-width: 480px) {
            .login-wrapper {
                padding: 15px;
            }

            .login-card {
                padding: 30px 22px;
            }

            h1 {
                font-size: 23px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/app-ui.css') }}?v=6">
</head>

<body class="app-ui">

<div class="login-wrapper">

    <div class="login-card">

        <!-- LOGO DPRD KOTA BOGOR -->
        <img
            src="{{ asset('images/logo-dprd.jpg') }}"
            alt="Logo DPRD Kota Bogor"
            class="logo brand-logo"
        >

        <h1>Login Admin</h1>

        <div class="subtitle">
            Sistem Registrasi dan Dokumentasi<br>
            Kunjungan Tamu DPRD Kota Bogor
        </div>

        {{-- Pesan error validasi --}}
        @if($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Pesan login gagal --}}
        @if(session('error'))
            <div class="error">
                {{ session('error') }}
            </div>
        @endif

        {{-- Pesan berhasil --}}
        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.login.proses') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email admin"
                    value="{{ old('email', 'admin@dprd.go.id') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <div class="input-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    >

                    <button
                        type="button"
                        class="eye-button"
                        onclick="togglePassword()"
                        aria-label="Tampilkan password"
                    >
                        <svg
                            id="eyeIcon"
                            class="eye-icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M2 12C2 12 5.5 5 12 5C18.5 5 22 12 22 12C22 12 18.5 19 12 19C5.5 19 2 12 2 12Z"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />

                            <circle
                                cx="12"
                                cy="12"
                                r="3"
                                stroke="currentColor"
                                stroke-width="2"
                            />
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-login">
                Masuk ke Dashboard
            </button>

        </form>

        <a href="{{ route('home') }}" class="back">
            ← Kembali ke halaman utama
        </a>

    </div>

    <div class="footer">
        DPRD Kota Bogor
    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        if (password.type === 'password') {
            password.type = 'text';

            eyeIcon.innerHTML = `
                <path
                    d="M2 12C2 12 5.5 5 12 5C18.5 5 22 12 22 12C22 12 18.5 19 12 19C5.5 19 2 12 2 12Z"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />
                <circle
                    cx="12"
                    cy="12"
                    r="3"
                    stroke="currentColor"
                    stroke-width="2"
                />
                <line
                    x1="4"
                    y1="4"
                    x2="20"
                    y2="20"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                />
            `;
        } else {
            password.type = 'password';

            eyeIcon.innerHTML = `
                <path
                    d="M2 12C2 12 5.5 5 12 5C18.5 5 22 12 22 12C22 12 18.5 19 12 19C5.5 19 2 12 2 12Z"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />
                <circle
                    cx="12"
                    cy="12"
                    r="3"
                    stroke="currentColor"
                    stroke-width="2"
                />
            `;
        }
    }
</script>

</body>
</html>
