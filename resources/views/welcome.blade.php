<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Tamu - DPRD Kota Bogor</title>

    @php
        // URL QR dibuat otomatis dari host yang sedang dibuka di browser.
        $host = request()->getHost();

        // Kalau dibuka lewat localhost, pakai IP LAN dari .env (LAN_IP)
        if (in_array($host, ['localhost', '127.0.0.1'])) {
            $host = env('LAN_IP', gethostbyname(gethostname()));
        }

        $port   = request()->getPort();
        $qrUrl  = request()->getScheme() . '://' . trim($host) . ($port ? ':' . $port : '') . '/registrasi';
    @endphp

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #1f2937;
        }

        .navbar {
            height: 76px;
            background: white;
            display: flex;
            align-items: center;
            padding: 0 8%;
            border-bottom: 1px solid #e5e7eb;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-image {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: contain;
            background: white;
            flex-shrink: 0;
        }

        .brand-text h3 {
            font-size: 16px;
            color: #123c69;
        }

        .brand-text p {
            font-size: 11px;
            color: #777;
            margin-top: 3px;
        }

        .hero {
            min-height: calc(100vh - 76px);
            display: flex;
            align-items: center;
            padding: 60px 8%;
            background: linear-gradient(135deg, #f8fbff, #eef4fa);
        }

        .hero-container {
            width: 100%;
            max-width: 1150px;
            margin: auto;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 70px;
            align-items: center;
        }

        .badge {
            display: inline-block;
            background: #e2edf8;
            color: #123c69;
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: 48px;
            line-height: 1.15;
            color: #123c69;
            margin-bottom: 20px;
        }

        .hero h1 span {
            color: #c89b3c;
        }

        .hero-description {
            color: #667085;
            font-size: 17px;
            line-height: 1.7;
            max-width: 570px;
            margin-bottom: 30px;
        }

        .button {
            display: inline-block;
            background: #123c69;
            color: white;
            text-decoration: none;
            padding: 15px 25px;
            border-radius: 10px;
            font-weight: bold;
            transition: 0.2s;
        }

        .button:hover {
            background: #0c2d50;
            transform: translateY(-2px);
        }

        .info {
            display: flex;
            gap: 30px;
            margin-top: 35px;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #123c69;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        .info-item p {
            font-size: 12px;
            color: #777;
        }

        .info-item strong {
            font-size: 13px;
        }

        .card {
            background: white;
            border-radius: 24px;
            padding: 35px;
            box-shadow: 0 20px 50px rgba(31, 55, 80, 0.12);
        }

        .card-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .card-icon {
            width: 210px;
            height: 210px;
            margin: auto;
            background: white;
            border: 1px solid #e5eaf0;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px;
        }

        .card-icon img {
            width: 190px;
            height: 190px;
            object-fit: contain;
            display: block;
        }

        .card h2 {
            margin-top: 18px;
            color: #123c69;
            font-size: 23px;
        }

        .card-header p {
            margin-top: 8px;
            color: #888;
            font-size: 13px;
            line-height: 1.6;
        }

        .steps {
            margin-top: 25px;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 17px;
        }

        .number {
            width: 32px;
            height: 32px;
            min-width: 32px;
            border-radius: 50%;
            background: #123c69;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: bold;
        }

        .step p {
            font-size: 13px;
            color: #555;
        }

        .qr-note {
            text-align: center;
            color: #718096;
            font-size: 11px;
            margin-top: 12px;
        }

        .admin-link {
            text-align: center;
            margin-top: 25px;
        }

        .admin-link a {
            color: #123c69;
            font-size: 12px;
            text-decoration: none;
        }

        @media (max-width: 850px) {
            .hero-container {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .hero h1 {
                font-size: 38px;
            }

            .hero {
                padding: 45px 6%;
            }

            .navbar {
                padding: 0 6%;
            }
        }

        @media (max-width: 500px) {
            .info {
                flex-direction: column;
                gap: 15px;
            }

            .card {
                padding: 25px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/app-ui.css') }}?v=3">
</head>

<body class="app-ui">

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="brand">

            <img
                src="{{ asset('images/logo-dprd.jpg') }}"
                alt="Logo DPRD Kota Bogor"
                class="logo-image brand-logo"
            >

            <div class="brand-text">
                <h3>DPRD Kota Bogor</h3>
                <p>Registrasi Kunjungan Tamu</p>
            </div>

        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">

        <div class="hero-container">

            <!-- BAGIAN KIRI -->
            <div>

                <div class="badge">
                    SISTEM REGISTRASI TAMU
                </div>

                <h1>
                    Selamat Datang di<br>
                    <span>DPRD Kota Bogor</span>
                </h1>

                <p class="hero-description">
                    Silakan melakukan registrasi kunjungan melalui sistem
                    sebelum memasuki area DPRD Kota Bogor. Proses registrasi
                    dilakukan secara mudah dan cepat melalui perangkat Anda.
                </p>

                <a href="{{ url('/registrasi') }}" class="button">
                    Mulai Registrasi →
                </a>

                <div class="info">

                    <div class="info-item">
                        <div class="info-icon">✓</div>
                        <div>
                            <strong>Praktis</strong>
                            <p>Registrasi online</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">⚡</div>
                        <div>
                            <strong>Cepat</strong>
                            <p>Proses sederhana</p>
                        </div>
                    </div>

                </div>

            </div>

            <!-- BAGIAN KANAN -->
            <div class="card">

                <div class="card-header">

                    <div class="card-icon">

                        <!-- QR CODE MENUJU FORM REGISTRASI -->
                        <img
                            src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&amp;data={{ urlencode($qrUrl) }}"
                            alt="QR Code Registrasi Tamu DPRD Kota Bogor"
                        >

                    </div>

                    <h2>Registrasi Kunjungan</h2>

                    <p>
                        Scan QR Code berikut untuk langsung membuka
                        halaman formulir registrasi tamu.
                    </p>

                    <div class="qr-note">
                        Scan menggunakan kamera HP Anda
                    </div>

                </div>

                <div class="steps">

                    <div class="step">
                        <div class="number">1</div>
                        <p>Scan QR Code registrasi</p>
                    </div>

                    <div class="step">
                        <div class="number">2</div>
                        <p>Isi data diri dan tujuan kunjungan</p>
                    </div>

                    <div class="step">
                        <div class="number">3</div>
                        <p>Kirim data registrasi</p>
                    </div>

                    <div class="step">
                        <div class="number">4</div>
                        <p>Simpan nomor registrasi Anda</p>
                    </div>

                </div>

                <div class="admin-link">
                    <a href="{{ url('/admin/login') }}">
                        Akses Petugas / Admin →
                    </a>
                </div>

            </div>

        </div>

    </section>

</body>
</html>