<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Tamu - DPRD Kota Bogor</title>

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

        /* SIDEBAR */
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
            object-fit: contain;
            padding: 2px;
            border-radius: 50%;
            background: white;
            color: #174878;
            display: block;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 20px;
            margin: 0 auto 15px;
            flex-shrink: 0;
        }

        .sidebar h2 {
            text-align: center;
            font-size: 18px;
            margin-bottom: 5px;
        }

        .sidebar .subtitle {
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

        /* CONTENT */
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

        /* CARD */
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
            margin-bottom: 20px;
            gap: 20px;
        }

        .card-header h2 {
            font-size: 19px;
            color: #123f70;
        }

        .search-form {
            display: flex;
            gap: 8px;
        }

        .search-form input {
            width: 260px;
            padding: 11px 14px;
            border: 1px solid #d7e0eb;
            border-radius: 8px;
            outline: none;
        }

        .search-form input:focus {
            border-color: #174878;
        }

        .btn-search {
            border: none;
            background: #174878;
            color: white;
            padding: 11px 18px;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-search:hover {
            background: #123b63;
        }

        /* ALERT */
        .alert {
            background: #e8f6ee;
            color: #237044;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        /* TABLE */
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
            padding: 15px 14px;
            border-bottom: 1px solid #edf1f5;
            font-size: 13px;
            color: #334e68;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fafcfe;
        }

        .name {
            font-weight: bold;
            color: #173f6b;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #edf4fb;
            color: #174878;
            font-size: 11px;
        }

        .btn-delete {
            border: none;
            background: #fff0f0;
            color: #c0392b;
            padding: 7px 11px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
        }

        .btn-delete:hover {
            background: #ffe0e0;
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

        @media (max-width: 900px) {
            .sidebar {
                width: 210px;
            }

            .content {
                margin-left: 210px;
                width: calc(100% - 210px);
                padding: 25px;
            }

            .card-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .search-form {
                width: 100%;
            }

            .search-form input {
                width: 100%;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/app-ui.css') }}?v=4">
</head>

<body class="app-ui">

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <img src="{{ asset('images/logo-dprd.jpg') }}" alt="Logo DPRD Kota Bogor" class="logo brand-logo">

        <h2>DPRD Kota Bogor</h2>
        <div class="subtitle">Sistem Registrasi Tamu</div>

        <div class="line"></div>

        <div class="menu-title">Menu Utama</div>

        <a href="{{ route('admin.dashboard') }}" class="menu">
            Dashboard
        </a>

        <a href="{{ route('admin.tamu') }}" class="menu active">
            Data Tamu
        </a>

        <a href="{{ route('admin.kunjungan') }}" class="menu">
            Data Kunjungan
        </a>

        <a href="{{ route('admin.dokumentasi') }}" class="menu">
            Dokumentasi
        </a>

        <div class="system">

            <div class="menu-title">Sistem</div>

            <a href="{{ route('registrasi') }}" class="menu">
                Halaman Registrasi
            </a>

            <a href="{{ route('admin.logout') }}" class="menu">
                Keluar
            </a>

        </div>

    </aside>


    <!-- CONTENT -->
    <main class="content">

        <div class="top">

            <div>
                <h1>Data Tamu</h1>
                <p>Daftar seluruh tamu yang melakukan registrasi kunjungan.</p>
            </div>

            <div class="admin">
                Admin DPRD
            </div>

        </div>


        <div class="card">

            <div class="card-header">

                <h2>Daftar Tamu</h2>

                <form action="{{ route('admin.tamu') }}" method="GET" class="search-form">

                    <input
                        type="text"
                        name="search"
                        placeholder="Cari nama, instansi, atau nomor HP..."
                        value="{{ $search }}"
                    >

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
                            <th>Nama Tamu</th>
                            <th>No. HP</th>
                            <th>Instansi</th>
                            <th>Alamat</th>
                            <th>Jumlah Kunjungan</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                    @forelse($tamus as $index => $tamu)

                        <tr>

                            <td>
                                {{ $index + 1 }}
                            </td>

                            <td>
                                <div class="name">
                                    {{ $tamu->nama }}
                                </div>
                            </td>

                            <td>
                                {{ $tamu->no_hp }}
                            </td>

                            <td>
                                {{ $tamu->instansi }}
                            </td>

                            <td>
                                {{ $tamu->alamat ?? '-' }}
                            </td>

                            <td>
                                <span class="badge">
                                    {{ $tamu->kunjungans_count }} kali
                                </span>
                            </td>

                            <td>

                                <form
                                    action="{{ route('admin.tamu.hapus', $tamu->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data tamu ini?')"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">
                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="empty">
                                Belum ada data tamu.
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