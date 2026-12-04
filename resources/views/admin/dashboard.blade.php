
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - DPRD Kota Bogor</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f7fb;
            color: #183b63;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: #123f6d;
            color: white;
            padding: 25px 18px;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            overflow-y: auto;
        }

        .logo {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 25px;
        }

        /* LOGO BULAT */
        .logo-image {
            width: 72px;
            height: 72px;
            object-fit: contain;
            background: white;
            padding: 5px;
            border-radius: 50%;
            display: block;
            margin: 0 auto 14px;
            flex-shrink: 0;
        }

        .logo h2 {
            font-size: 18px;
            margin-top: 8px;
        }

        .logo p {
            font-size: 12px;
            opacity: 0.8;
            margin-top: 5px;
        }

        .menu-title {
            font-size: 11px;
            opacity: 0.6;
            margin: 20px 12px 10px;
            text-transform: uppercase;
        }

        .menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 6px;
            font-size: 14px;
            transition: 0.2s;
        }

        .menu a:hover {
            background: rgba(255,255,255,0.12);
        }

        .menu a.active {
            background: white;
            color: #123f6d;
            font-weight: bold;
        }

        .logout {
            margin-top: 25px;
            border-top: 1px solid rgba(255,255,255,0.2);
            padding-top: 20px;
        }

        /* CONTENT */
        .content {
            margin-left: 250px;
            width: calc(100% - 250px);
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 27px;
            color: #123f6d;
        }

        .topbar p {
            color: #718096;
            margin-top: 7px;
            font-size: 14px;
        }

        .admin-info {
            background: white;
            padding: 10px 16px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            font-size: 13px;
        }

        /* CARDS */
        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #edf1f5;
            transition: 0.2s;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(0,0,0,0.08);
        }

        .card-title {
            color: #718096;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .card-number {
            font-size: 30px;
            font-weight: bold;
            color: #123f6d;
        }

        .card-description {
            font-size: 12px;
            color: #9aa6b2;
            margin-top: 8px;
        }

        /* TOMBOL REKAP */
        .rekap-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .rekap-btn {
            display: inline-block;
            padding: 12px 18px;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
        }

        .rekap-btn:hover {
            opacity: 0.85;
            transform: translateY(-2px);
        }

        .btn-rekap {
            background: #123f6d;
        }

        .btn-pdf {
            background: #b42318;
        }

        /* SECTION */
        .section {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-header h2 {
            font-size: 18px;
            color: #123f6d;
        }

        .section-header a {
            color: #123f6d;
            text-decoration: none;
            font-size: 13px;
        }

        .section-header a:hover {
            text-decoration: underline;
        }

        /* TABLE */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            background: #f5f8fc;
            color: #53657a;
            padding: 13px;
            font-size: 12px;
        }

        td {
            padding: 14px 13px;
            border-bottom: 1px solid #edf1f5;
            font-size: 13px;
            color: #384b60;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        .status.terdaftar {
            background: #fff5d9;
            color: #9b7200;
        }

        .status.terlaksana {
            background: #e3f7ed;
            color: #16804c;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #8a97a5;
            font-size: 14px;
        }

        /* RESPONSIVE */
        @media (max-width: 1000px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 210px;
            }

            .content {
                margin-left: 210px;
                width: calc(100% - 210px);
                padding: 20px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .topbar {
                display: block;
            }

            .admin-info {
                margin-top: 15px;
                display: inline-block;
            }

            table {
                min-width: 700px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/app-ui.css') }}?v=5">
</head>

<body class="app-ui">

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">

            <img
                src="{{ asset('images/logo-dprd.jpg') }}"
                alt="Logo DPRD Kota Bogor"
                class="logo-image brand-logo"
            >

            <h2>DPRD Kota Bogor</h2>
            <p>Sistem Registrasi Tamu</p>

        </div>

        <div class="menu-title">
            Menu Utama
        </div>

        <div class="menu">

            <a href="{{ route('admin.dashboard') }}" class="active">
                Dashboard
            </a>

            <a href="{{ route('admin.tamu') }}">
                Data Tamu
            </a>

            <a href="{{ route('admin.kunjungan') }}">
                Data Kunjungan
            </a>

            <a href="{{ route('admin.dokumentasi') }}">
                Dokumentasi
            </a>

        </div>

        <div class="menu-title">
            Sistem
        </div>

        <div class="menu">

            <a href="{{ route('registrasi') }}" target="_blank">
                Halaman Registrasi
            </a>

            <a href="{{ route('admin.logout') }}" class="logout">
                Keluar
            </a>

        </div>

    </aside>

    <!-- CONTENT -->
    <main class="content">

        <div class="topbar">

            <div>
                <h1>Dashboard</h1>

                <p>
                    Selamat datang di Sistem Registrasi Tamu DPRD Kota Bogor.
                </p>
            </div>

            <div class="admin-info">
                Admin DPRD
            </div>

        </div>

        <!-- STATISTIK -->
        <div class="cards">

            <div class="card">
                <div class="card-title">Total Tamu</div>
                <div class="card-number">{{ $totalTamu }}</div>
                <div class="card-description">Seluruh tamu yang terdaftar</div>
            </div>

            <div class="card">
                <div class="card-title">Tamu Hari Ini</div>
                <div class="card-number">{{ $totalTamuHariIni }}</div>
                <div class="card-description">Kunjungan hari ini</div>
            </div>

            <div class="card">
                <div class="card-title">Masih Terdaftar</div>
                <div class="card-number">{{ $kunjunganTerdaftar }}</div>
                <div class="card-description">Belum ditandai terlaksana</div>
            </div>

            <div class="card">
                <div class="card-title">Kunjungan Terlaksana</div>
                <div class="card-number">{{ $kunjunganTerlaksana }}</div>
                <div class="card-description">Kunjungan yang sudah selesai</div>
            </div>

        </div>

        <!-- FITUR REKAP KUNJUNGAN -->
        <div class="rekap-actions">

            <a href="{{ route('admin.rekap') }}"
               class="rekap-btn btn-rekap">
                Lihat Rekap Kunjungan
            </a>

            <a href="{{ route('admin.rekap.pdf') }}"
               class="rekap-btn btn-pdf">
                Download Rekap PDF
            </a>

        </div>

        <!-- KUNJUNGAN TERBARU -->
        <div class="section">

            <div class="section-header">
                <h2>Kunjungan Terbaru</h2>

                <a href="{{ route('admin.kunjungan') }}">
                    Lihat Semua
                </a>
            </div>

            @if($kunjunganTerbaru->count() > 0)

                <div class="table-wrapper">

                    <table>
                        <thead>
                            <tr>
                                <th>Nama Tamu</th>
                                <th>Instansi</th>
                                <th>Tanggal</th>
                                <th>Tujuan</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($kunjunganTerbaru as $kunjungan)
                                <tr>
                                    <td>
                                        {{ $kunjungan->tamu->nama ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $kunjungan->tamu->instansi ?? '-' }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($kunjungan->tanggal)->format('d-m-Y') }}
                                    </td>

                                    <td>
                                        {{ $kunjungan->tujuan ?? '-' }}
                                    </td>

                                    <td>
                                        @if($kunjungan->status == 'Terlaksana')
                                            <span class="status terlaksana">
                                                Terlaksana
                                            </span>
                                        @else
                                            <span class="status terdaftar">
                                                {{ $kunjungan->status ?? 'Terdaftar' }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>

            @else

                <div class="empty">
                    Belum ada data kunjungan.
                </div>

            @endif

        </div>

    </main>

</div>

</body>
</html>
