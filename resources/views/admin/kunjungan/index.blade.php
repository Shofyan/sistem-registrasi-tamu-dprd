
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
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f7fb;
            color: #163f6d;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #174878;
            color: white;
            padding: 25px 18px;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
        }

        .logo {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: white;
            object-fit: contain;
            padding: 4px;
            display: block;
            margin: 0 auto 15px;
            flex-shrink: 0;
        }

        .sidebar h2 {
            text-align: center;
            font-size: 18px;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            font-size: 12px;
            margin-bottom: 25px;
            color: #dbe9f7;
        }

        .line {
            height: 1px;
            background: rgba(255,255,255,0.2);
            margin-bottom: 20px;
        }

        .menu-title {
            font-size: 11px;
            color: #bcd1e7;
            margin: 0 12px 10px;
            text-transform: uppercase;
        }

        .menu {
            display: block;
            padding: 12px 15px;
            margin-bottom: 5px;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .menu:hover {
            background: rgba(255,255,255,0.12);
        }

        .menu.active {
            background: white;
            color: #174878;
            font-weight: bold;
        }

        .system {
            margin-top: 28px;
        }

        .content {
            margin-left: 250px;
            width: calc(100% - 250px);
            padding: 35px 40px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .top h1 {
            font-size: 30px;
            color: #123f70;
            margin-bottom: 6px;
        }

        .top p {
            color: #718096;
            font-size: 14px;
        }

        .admin {
            background: white;
            padding: 12px 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            font-size: 13px;
        }

        .card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .card-header h2 {
            font-size: 19px;
            color: #123f70;
        }

        .filters {
            display: flex;
            gap: 8px;
        }

        .filters input,
        .filters select {
            padding: 10px 12px;
            border: 1px solid #d7e0eb;
            border-radius: 8px;
            outline: none;
        }

        .filters input {
            width: 230px;
        }

        .btn-search {
            border: none;
            background: #174878;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
        }

        .alert {
            background: #e8f6ee;
            color: #237044;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f3f7fb;
        }

        th {
            text-align: left;
            padding: 14px;
            font-size: 12px;
            color: #55718f;
            white-space: nowrap;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #edf1f5;
            font-size: 13px;
            color: #334e68;
            vertical-align: middle;
        }

        .name {
            font-weight: bold;
            color: #173f6b;
        }

        .small {
            font-size: 11px;
            color: #7c8da0;
            margin-top: 4px;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        .terdaftar {
            background: #fff3d6;
            color: #9a6900;
        }

        .terlaksana {
            background: #e6f6ed;
            color: #247445;
        }

        .btn-success {
            border: none;
            background: #174878;
            color: white;
            padding: 8px 11px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 11px;
        }

        .btn-success:hover {
            background: #123b63;
        }

        .done {
            color: #247445;
            font-size: 12px;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #8796a8;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #174878;
            text-decoration: none;
            font-size: 13px;
        }

        @media (max-width: 1000px) {
            .card-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .filters {
                width: 100%;
                flex-wrap: wrap;
            }

            .filters input {
                width: 100%;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/app-ui.css') }}?v=5">
</head>

<body class="app-ui">

<div class="layout">

    <aside class="sidebar">

        <!-- LOGO DPRD -->
        <img
            src="{{ asset('images/logo-dprd.jpg') }}"
            alt="Logo DPRD Kota Bogor"
            class="logo brand-logo"
        >

        <h2>DPRD Kota Bogor</h2>

        <div class="subtitle">
            Sistem Registrasi Tamu
        </div>

        <div class="line"></div>

        <div class="menu-title">
            Menu Utama
        </div>

        <a href="{{ route('admin.dashboard') }}" class="menu">
            Dashboard
        </a>

        <a href="{{ route('admin.tamu') }}" class="menu">
            Data Tamu
        </a>

        <a href="{{ route('admin.kunjungan') }}" class="menu active">
            Data Kunjungan
        </a>

        <a href="{{ route('admin.dokumentasi') }}" class="menu">
            Dokumentasi
        </a>

        <div class="system">

            <div class="menu-title">
                Sistem
            </div>

            <a href="{{ route('registrasi') }}" class="menu">
                Halaman Registrasi
            </a>

            <a href="{{ route('admin.logout') }}" class="menu">
                Keluar
            </a>

        </div>

    </aside>

    <main class="content">

        <div class="top">

            <div>
                <h1>Data Kunjungan</h1>

                <p>
                    Kelola seluruh data kunjungan tamu DPRD Kota Bogor.
                </p>
            </div>

            <div class="admin">
                Admin DPRD
            </div>

        </div>

        <div class="card">

            <div class="card-header">

                <h2>Daftar Kunjungan</h2>

                <form
                    action="{{ route('admin.kunjungan') }}"
                    method="GET"
                    class="filters"
                >

                    <input
                        type="text"
                        name="search"
                        placeholder="Cari nama atau instansi..."
                        value="{{ $search }}"
                    >

                    <select name="status">

                        <option value="">
                            Semua Status
                        </option>

                        <option
                            value="Terdaftar"
                            {{ $status == 'Terdaftar' ? 'selected' : '' }}
                        >
                            Terdaftar
                        </option>

                        <option
                            value="Terlaksana"
                            {{ $status == 'Terlaksana' ? 'selected' : '' }}
                        >
                            Terlaksana
                        </option>

                    </select>

                    <button type="submit" class="btn-search">
                        Cari
                    </button>

                </form>

            </div>

            @if(session('success'))

                <div class="alert">
                    {{ session('success') }}
                </div>

            @endif

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tamu</th>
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
                                <div class="name">
                                    {{ $kunjungan->tamu->nama }}
                                </div>

                                <div class="small">
                                    {{ $kunjungan->tamu->instansi }}
                                </div>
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

                                    <span class="badge terlaksana">
                                        Terlaksana
                                    </span>

                                @else

                                    <span class="badge terdaftar">
                                        Terdaftar
                                    </span>

                                @endif

                            </td>

                            <td>

                                @if($kunjungan->status != 'Terlaksana')

                                    <form
                                        action="{{ route('admin.kunjungan.terlaksana', $kunjungan->id) }}"
                                        method="POST"
                                    >

                                        @csrf
                                        @method('PUT')

                                        <button
                                            type="submit"
                                            class="btn-success"
                                            onclick="return confirm('Tandai kunjungan ini sebagai terlaksana?')"
                                        >
                                            Tandai Terlaksana
                                        </button>

                                    </form>

                                @else

                                    <span class="done">
                                        Selesai
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="empty">
                                Belum ada data kunjungan.
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        <a href="{{ route('admin.dashboard') }}" class="back">
            ← Kembali ke Dashboard
        </a>

    </main>

</div>

</body>
</html>
