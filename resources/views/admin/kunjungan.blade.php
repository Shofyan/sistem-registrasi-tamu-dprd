
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Kunjungan - DPRD Kota Bogor</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f6fa;
            color: #123f6d;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: #174b7a;
            color: white;
            padding: 25px 18px;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
        }

        .logo-image {
            width: 72px;
            height: 72px;
            object-fit: contain;
            background: white;
            border-radius: 50%;
            padding: 5px;
            display: block;
            margin: 0 auto 12px;
            flex-shrink: 0;
        }

        .sidebar h2 {
            text-align: center;
            font-size: 19px;
            margin-bottom: 6px;
        }

        .sidebar p {
            text-align: center;
            font-size: 12px;
            margin-bottom: 25px;
        }

        .menu-title {
            font-size: 11px;
            margin: 20px 12px 10px;
            color: #c9dbee;
        }

        .menu a {
            display: block;
            padding: 12px 15px;
            margin-bottom: 4px;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
        }

        .menu a:hover {
            background: rgba(255,255,255,0.15);
        }

        .menu a.active {
            background: white;
            color: #174b7a;
            font-weight: bold;
        }

        .logout {
            margin-top: 25px;
            border-top: 1px solid rgba(255,255,255,0.2);
            padding-top: 15px;
        }

        /* CONTENT */
        .content {
            margin-left: 250px;
            width: calc(100% - 250px);
            padding: 35px 40px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .header h1 {
            font-size: 30px;
            color: #123f6d;
            margin-bottom: 5px;
        }

        .header p {
            color: #66809c;
            font-size: 14px;
        }

        .admin-badge {
            background: white;
            padding: 12px 18px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
            font-size: 13px;
        }

        /* CARD */
        .box {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .box-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .box-header h2 {
            font-size: 20px;
        }

        /* FILTER */
        .filter {
            display: flex;
            gap: 10px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .filter input,
        .filter select {
            padding: 11px 13px;
            border: 1px solid #d5dfeb;
            border-radius: 8px;
            outline: none;
            font-size: 13px;
        }

        .filter input {
            min-width: 240px;
        }

        .btn {
            border: none;
            background: #174b7a;
            color: white;
            padding: 11px 18px;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn:hover {
            background: #123f68;
        }

        .btn-reset {
            background: #e9eef4;
            color: #174b7a;
        }

        /* TABLE */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        th {
            background: #f1f5f9;
            color: #31577d;
            padding: 14px 12px;
            text-align: left;
            font-size: 12px;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #e6ebf0;
            font-size: 13px;
            color: #244c70;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .terdaftar {
            background: #fff1cf;
            color: #9b6a00;
        }

        .terlaksana {
            background: #dff5e9;
            color: #16804b;
        }

        .btn-success {
            background: #16804b;
            color: white;
            padding: 7px 10px;
            border-radius: 7px;
            border: none;
            cursor: pointer;
            font-size: 11px;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #7d91a5;
        }

        .alert {
            background: #e0f5e9;
            color: #167647;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 210px;
            }

            .content {
                margin-left: 210px;
                width: calc(100% - 210px);
                padding: 25px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/app-ui.css') }}?v=3">
</head>

<body class="app-ui">

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <img
            src="{{ asset('images/logo-dprd.jpg') }}"
            alt="Logo DPRD Kota Bogor"
            class="logo-image brand-logo"
        >

        <h2>DPRD Kota Bogor</h2>

        <p>Sistem Registrasi Tamu</p>

        <div class="menu">

            <div class="menu-title">
                MENU UTAMA
            </div>

            <a href="{{ route('admin.dashboard') }}">
                Dashboard
            </a>

            <a href="{{ route('admin.tamu') }}">
                Data Tamu
            </a>

            <a href="{{ route('admin.kunjungan') }}" class="active">
                Data Kunjungan
            </a>

            <a href="{{ route('admin.dokumentasi') }}">
                Dokumentasi
            </a>

            <div class="menu-title">
                SISTEM
            </div>

            <a href="{{ route('registrasi') }}">
                Halaman Registrasi
            </a>

            <div class="logout">
                <a href="{{ route('admin.logout') }}">
                    Keluar
                </a>
            </div>

        </div>

    </aside>

    <!-- CONTENT -->
    <main class="content">

        <div class="header">

            <div>
                <h1>Data Kunjungan</h1>

                <p>
                    Daftar seluruh kunjungan tamu DPRD Kota Bogor.
                </p>
            </div>

            <div class="admin-badge">
                Admin DPRD
            </div>

        </div>

        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="box">

            <div class="box-header">
                <h2>Daftar Kunjungan</h2>
            </div>

            <!-- FILTER -->
            <form method="GET"
                  action="{{ route('admin.kunjungan') }}"
                  class="filter">

                <input
                    type="text"
                    name="search"
                    placeholder="Cari nama atau instansi..."
                    value="{{ request('search') }}"
                >

                <select name="status">

                    <option value="">
                        Semua Status
                    </option>

                    <option
                        value="Terdaftar"
                        {{ request('status') == 'Terdaftar' ? 'selected' : '' }}
                    >
                        Terdaftar
                    </option>

                    <option
                        value="Terlaksana"
                        {{ request('status') == 'Terlaksana' ? 'selected' : '' }}
                    >
                        Terlaksana
                    </option>

                </select>

                <input
                    type="date"
                    name="tanggal"
                    value="{{ request('tanggal') }}"
                >

                <button type="submit" class="btn">
                    Cari
                </button>

                <a
                    href="{{ route('admin.kunjungan') }}"
                    class="btn btn-reset"
                    style="text-decoration:none;"
                >
                    Reset
                </a>

            </form>

            <!-- TABLE -->
            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Tamu</th>
                            <th>Instansi</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Tujuan</th>
                            <th>Pihak Ditemui</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($kunjungans as $index => $kunjungan)

                            <tr>

                                <td>
                                    {{ $index + 1 }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $kunjungan->tamu->nama ?? '-' }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $kunjungan->tamu->instansi ?? '-' }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($kunjungan->tanggal)->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ $kunjungan->jam_registrasi }}
                                </td>

                                <td>
                                    {{ $kunjungan->tujuan }}
                                </td>

                                <td>
                                    {{ $kunjungan->pihak_ditemui ?? '-' }}
                                </td>

                                <td>

                                    @if($kunjungan->status == 'Terlaksana')

                                        <span class="status terlaksana">
                                            Terlaksana
                                        </span>

                                    @else

                                        <span class="status terdaftar">
                                            Terdaftar
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    @if($kunjungan->status == 'Terdaftar')

                                        <form
                                            method="POST"
                                            action="{{ route('admin.kunjungan.terlaksana', $kunjungan->id) }}"
                                        >

                                            @csrf
                                            @method('PUT')

                                            <input
                                                type="hidden"
                                                name="jam_datang"
                                                value="{{ date('H:i') }}"
                                            >

                                            <button
                                                type="submit"
                                                class="btn-success"
                                            >
                                                Tandai Selesai
                                            </button>

                                        </form>

                                    @else

                                        <span style="color:#16804b;font-size:11px;">
                                            Selesai
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="empty">
                                    Belum ada data kunjungan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>

</body>
</html>
