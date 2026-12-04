
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Rekap Kunjungan Tamu - DPRD Kota Bogor</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #193b60;
            min-height: 100vh;
            padding: 35px 20px;
        }

        .container {
            max-width: 1450px;
            margin: auto;
        }

        .header {
            background: #174b7a;
            color: white;
            padding: 28px 32px;
            border-radius: 15px 15px 0 0;
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .header img {
            width: 64px;
            height: 64px;
            object-fit: contain;
            background: white;
            border-radius: 12px;
            padding: 5px;
            flex-shrink: 0;
        }

        .header-text h1 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .header-text p {
            font-size: 14px;
            line-height: 1.6;
            color: #e1eaf4;
        }

        .content {
            background: white;
            padding: 30px;
            border-radius: 0 0 15px 15px;
            box-shadow: 0 8px 25px rgba(25, 59, 96, 0.07);
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .page-heading h2 {
            font-size: 22px;
            color: #174b7a;
            margin-bottom: 7px;
        }

        .page-heading p {
            font-size: 14px;
            color: #718096;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 19px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn-back {
            background: #64748b;
            color: white;
        }

        .btn-back:hover {
            background: #475569;
        }

        .btn-pdf {
            background: #b42318;
            color: white;
        }

        .btn-pdf:hover {
            background: #941d14;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 28px;
        }

        .summary-card {
            background: #f8fafc;
            border: 1px solid #e5edf5;
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .summary-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #e5effa;
            color: #174b7a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .summary-card h3 {
            font-size: 12px;
            color: #718096;
            font-weight: normal;
            margin-bottom: 7px;
        }

        .summary-card strong {
            font-size: 23px;
            color: #174b7a;
        }

        .table-section {
            border: 1px solid #e5edf5;
            border-radius: 12px;
            overflow: hidden;
        }

        .table-heading {
            padding: 20px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .table-heading h3 {
            font-size: 17px;
            color: #174b7a;
        }

        .table-heading span {
            font-size: 12px;
            color: #718096;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        thead {
            background: #174b7a;
            color: white;
        }

        th {
            padding: 15px 12px;
            font-size: 12px;
            text-align: left;
            white-space: nowrap;
        }

        td {
            padding: 15px 12px;
            font-size: 13px;
            color: #40536b;
            border-bottom: 1px solid #e8edf3;
            vertical-align: middle;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        tbody tr:hover {
            background: #eef5fc;
        }

        .number {
            text-align: center;
            width: 50px;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-terdaftar {
            background: #fff3d6;
            color: #a66a00;
        }

        .status-selesai {
            background: #dcfce7;
            color: #15803d;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #718096;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
            margin-top: 24px;
        }

        @media (max-width: 768px) {
            body {
                padding: 15px 10px;
            }

            .header {
                padding: 22px;
                gap: 14px;
            }

            .header img {
                width: 65px;
                height: 65px;
            }

            .header-text h1 {
                font-size: 18px;
            }

            .content {
                padding: 20px 15px;
            }

            .summary {
                grid-template-columns: 1fr;
            }

            .page-heading {
                align-items: flex-start;
            }
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .container {
                max-width: 100%;
            }

            .header {
                border-radius: 0;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .content {
                box-shadow: none;
                padding: 20px 0;
            }

            .actions {
                display: none;
            }

            .table-wrapper {
                overflow: visible;
            }

            table {
                min-width: 0;
            }

            th, td {
                font-size: 10px;
                padding: 8px 6px;
            }

            thead {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/app-ui.css') }}?v=2">
</head>

<body class="app-ui">

<div class="container">

    <!-- HEADER DPRD -->
    <div class="header">

        <img class="brand-logo"
            src="{{ asset('images/logo-dprd.jpg') }}"
            alt="Logo DPRD Kota Bogor"
        >

        <div class="header-text">
            <h1>DEWAN PERWAKILAN RAKYAT DAERAH</h1>
            <p>
                KOTA BOGOR<br>
                Sistem Registrasi dan Dokumentasi Kunjungan Tamu
            </p>
        </div>

    </div>

    <div class="content">

        <!-- JUDUL DAN TOMBOL -->
        <div class="page-heading">

            <div>
                <h2>Rekap Kunjungan Tamu</h2>
                <p>
                    Daftar seluruh data kunjungan tamu yang telah terdaftar
                    dalam sistem.
                </p>
            </div>

            <div class="actions">

                <a
                    href="{{ route('admin.dashboard') }}"
                    class="btn btn-back"
                >
                    ← Kembali ke Dashboard
                </a>

                <a
                    href="{{ route('admin.rekap.pdf') }}"
                    class="btn btn-pdf"
                >
                    Download PDF
                </a>

            </div>

        </div>

        <!-- RINGKASAN DATA -->
        <div class="summary">

            <div class="summary-card">
                <div class="summary-icon">▤</div>
                <div>
                    <h3>Total Kunjungan</h3>
                    <strong>{{ $kunjungans->count() }}</strong>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">◷</div>
                <div>
                    <h3>Masih Terdaftar</h3>
                    <strong>
                        {{ $kunjungans->where('status', 'Terdaftar')->count() }}
                    </strong>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">✓</div>
                <div>
                    <h3>Kunjungan Terlaksana</h3>
                    <strong>
                        {{ $kunjungans->where('status', 'Terlaksana')->count() }}
                    </strong>
                </div>
            </div>

        </div>

        <!-- TABEL REKAP -->
        <div class="table-section">

            <div class="table-heading">
                <h3>Daftar Data Kunjungan</h3>

                <span>
                    Total {{ $kunjungans->count() }} data kunjungan
                </span>
            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th class="number">No</th>
                            <th>Nama Tamu</th>
                            <th>Instansi</th>
                            <th>No. HP</th>
                            <th>Tanggal</th>
                            <th>Jam Registrasi</th>
                            <th>Keperluan</th>
                            <th>Tujuan</th>
                            <th>Pihak yang Ditemui</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($kunjungans as $index => $kunjungan)

                            <tr>

                                <td class="number">
                                    {{ $index + 1 }}
                                </td>

                                <td>
                                    {{ $kunjungan->tamu->nama ?? '-' }}
                                </td>

                                <td>
                                    {{ $kunjungan->tamu->instansi ?? '-' }}
                                </td>

                                <td>
                                    {{ $kunjungan->tamu->no_hp ?? '-' }}
                                </td>

                                <td>
                                    {{ $kunjungan->tanggal
                                        ? \Carbon\Carbon::parse($kunjungan->tanggal)->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $kunjungan->jam_registrasi ?? '-' }}
                                </td>

                                <td>
                                    {{ $kunjungan->keperluan ?? '-' }}
                                </td>

                                <td>
                                    {{ $kunjungan->tujuan ?? '-' }}
                                </td>

                                <td>
                                    {{ $kunjungan->pihak_ditemui ?? '-' }}
                                </td>

                                <td>
                                    @if($kunjungan->status == 'Terlaksana')
                                        <span class="status status-selesai">
                                            Terlaksana
                                        </span>
                                    @else
                                        <span class="status status-terdaftar">
                                            {{ $kunjungan->status ?? 'Terdaftar' }}
                                        </span>
                                    @endif
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="10" class="empty">
                                    Belum ada data kunjungan tamu.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        <!-- FOOTER -->
        <div class="footer">
            © {{ date('Y') }} Sistem Registrasi dan Dokumentasi
            Kunjungan Tamu DPRD Kota Bogor
        </div>

    </div>

</div>

</body>
</html>
