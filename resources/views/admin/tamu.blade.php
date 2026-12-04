
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Tamu - DPRD Kota Bogor</title>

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
        }

        .logo {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 25px;
        }

        /* LOGO DPRD BULAT */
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

        /* TABLE CARD */
        .table-card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .table-header h2 {
            font-size: 18px;
            color: #123f6d;
        }

        .total {
            color: #718096;
            font-size: 13px;
        }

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
            padding: 14px;
            font-size: 12px;
        }

        td {
            padding: 15px 14px;
            border-bottom: 1px solid #edf1f5;
            font-size: 13px;
            color: #384b60;
        }

        tr:hover td {
            background: #fafcff;
        }

        .number {
            width: 50px;
            color: #7c8b9b;
        }

        .name {
            font-weight: bold;
            color: #123f6d;
        }

        .empty {
            text-align: center;
            padding: 50px 20px;
            color: #8a97a5;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 210px;
            }

            .content {
                margin-left: 210px;
                width: calc(100% - 210px);
                padding: 20px;
            }

            .table-card {
                overflow-x: auto;
            }

            table {
                min-width: 750px;
            }
        }
    </style>

    <link rel="stylesheet" href="{{ asset('css/app-ui.css') }}?v=4">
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

            <a href="{{ route('admin.dashboard') }}">
                Dashboard
            </a>

            <a href="{{ route('admin.tamu') }}" class="active">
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

                <h1>Data Tamu</h1>

                <p>
                    Daftar tamu yang telah melakukan registrasi kunjungan.
                </p>

            </div>

            <div class="admin-info">
                Admin DPRD
            </div>

        </div>

        <div class="table-card">

            <div class="table-header">

                <h2>
                    Daftar Tamu
                </h2>

                <div class="total">
                    Total:
                    <strong>{{ $tamus->count() }}</strong>
                    tamu
                </div>

            </div>

            @if($tamus->count() > 0)

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Lengkap</th>
                                <th>No. HP</th>
                                <th>Instansi</th>
                                <th>Alamat</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($tamus as $item)

                                <tr>

                                    <td class="number">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="name">
                                        {{ $item->nama }}
                                    </td>

                                    <td>
                                        {{ $item->no_hp }}
                                    </td>

                                    <td>
                                        {{ $item->instansi }}
                                    </td>

                                    <td>
                                        {{ $item->alamat ?: '-' }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="empty">
                    Belum ada data tamu.
                </div>

            @endif

        </div>

    </main>

</div>

</body>

</html>
