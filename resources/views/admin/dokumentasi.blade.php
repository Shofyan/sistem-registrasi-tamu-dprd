
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dokumentasi - DPRD Kota Bogor</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #123f70;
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
            left: 0;
            top: 0;
            bottom: 0;
        }

        /* LOGO DPRD */
        .logo-image {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: white;
            object-fit: contain;
            padding: 5px;
            display: block;
            margin: 0 auto 15px;
            flex-shrink: 0;
        }

        .sidebar-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
        }

        .sidebar-subtitle {
            text-align: center;
            font-size: 12px;
            margin-top: 5px;
        }

        .line {
            border-top: 1px solid rgba(255,255,255,.2);
            margin: 25px 0;
        }

        .menu-title {
            font-size: 11px;
            color: #cbdbea;
            margin: 0 12px 10px;
            text-transform: uppercase;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: white;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .menu a:hover {
            background: rgba(255,255,255,.12);
        }

        .menu a.active {
            background: white;
            color: #174b7a;
            font-weight: bold;
        }

        .logout {
            margin-top: 25px;
            border-top: 1px solid rgba(255,255,255,.2);
            padding-top: 15px;
        }

        /* CONTENT */
        .content {
            margin-left: 250px;
            width: calc(100% - 250px);
            padding: 40px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 30px;
            margin-bottom: 7px;
        }

        .header p {
            color: #6c7f95;
            font-size: 14px;
        }

        .admin-badge {
            background: white;
            padding: 12px 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
            font-size: 14px;
        }

        /* CARD */
        .card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,.05);
        }

        .card h2 {
            font-size: 20px;
            margin-bottom: 20px;
        }

        /* ALERT */
        .success {
            background: #e9f8ef;
            color: #20733c;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error {
            background: #ffecec;
            color: #a72828;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        /* FORM */
        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        .form-group select,
        .form-group input,
        .form-group textarea {
            width: 100%;
            border: 1px solid #d6dfeb;
            border-radius: 8px;
            padding: 12px;
            font-size: 14px;
            outline: none;
        }

        .form-group select:focus,
        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #174b7a;
        }

        .form-group textarea {
            min-height: 90px;
            resize: vertical;
        }

        .btn {
            border: none;
            background: #174b7a;
            color: white;
            padding: 12px 22px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        .btn:hover {
            background: #123f68;
        }

        /* FOTO */
        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .photo-card {
            border: 1px solid #e0e6ed;
            border-radius: 12px;
            overflow: hidden;
            background: white;
        }

        .photo-card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            display: block;
        }

        .photo-info {
            padding: 15px;
        }

        .photo-info h3 {
            font-size: 15px;
            margin-bottom: 7px;
        }

        .photo-info p {
            font-size: 13px;
            color: #6c7f95;
            line-height: 1.5;
            margin-bottom: 12px;
        }

        .photo-info small {
            display: block;
            color: #8291a3;
            margin-bottom: 12px;
        }

        .btn-delete {
            background: #ffecec;
            color: #c62828;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
        }

        .empty {
            text-align: center;
            color: #8a98a8;
            padding: 30px;
        }

        /* RESPONSIVE */
        @media (max-width: 800px) {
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

        <!-- LOGO DPRD KOTA BOGOR -->
        <img
            src="{{ asset('images/logo-dprd.jpg') }}"
            alt="Logo DPRD Kota Bogor"
            class="logo-image brand-logo"
        >

        <div class="sidebar-title">
            DPRD Kota Bogor
        </div>

        <div class="sidebar-subtitle">
            Sistem Registrasi Tamu
        </div>

        <div class="line"></div>

        <div class="menu-title">
            Menu Utama
        </div>

        <div class="menu">

            <a href="{{ route('admin.dashboard') }}">
                Dashboard
            </a>

            <a href="{{ route('admin.tamu') }}">
                Data Tamu
            </a>

            <a href="{{ route('admin.kunjungan') }}">
                Data Kunjungan
            </a>

            <a href="{{ route('admin.dokumentasi') }}" class="active">
                Dokumentasi
            </a>

        </div>

        <div class="menu-title" style="margin-top:25px;">
            Sistem
        </div>

        <div class="menu">

            <a href="{{ route('admin.registrasi') }}">
                Halaman Registrasi
            </a>

        </div>

        <div class="logout">

            <div class="menu">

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
                <h1>Dokumentasi</h1>

                <p>
                    Kelola foto dokumentasi kunjungan tamu DPRD Kota Bogor.
                </p>
            </div>

            <div class="admin-badge">
                Admin DPRD
            </div>

        </div>

        <!-- PESAN BERHASIL -->
        @if(session('success'))

            <div class="success">
                {{ session('success') }}
            </div>

        @endif

        <!-- ERROR -->
        @if($errors->any())

            <div class="error">

                @foreach($errors->all() as $error)

                    <div>{{ $error }}</div>

                @endforeach

            </div>

        @endif

        <!-- FORM UPLOAD -->
        <div class="card">

            <h2>
                Tambah Dokumentasi
            </h2>

            <form
                action="{{ route('admin.dokumentasi.simpan') }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf

                <div class="form-group">

                    <label>
                        Pilih Kunjungan *
                    </label>

                    <select name="kunjungan_id" required>

                        <option value="">
                            -- Pilih Kunjungan --
                        </option>

                        @foreach($kunjungans as $kunjungan)

                            <option value="{{ $kunjungan->id }}">

                                {{ $kunjungan->tamu->nama ?? '-' }}
                                -
                                {{ $kunjungan->tamu->instansi ?? '-' }}
                                -
                                {{ \Carbon\Carbon::parse($kunjungan->tanggal)->format('d-m-Y') }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="form-group">

                    <label>
                        Foto Dokumentasi *
                    </label>

                    <input
                        type="file"
                        name="foto"
                        accept="image/jpeg,image/png,image/webp"
                        required
                    >

                    <small style="display:block;margin-top:7px;color:#7b8998;">
                        Format JPG, JPEG, PNG, WEBP. Maksimal 5 MB.
                    </small>

                </div>

                <div class="form-group">

                    <label>
                        Keterangan Foto
                    </label>

                    <textarea
                        name="keterangan"
                        placeholder="Contoh: Dokumentasi kunjungan kerja dari Boash University."
                    ></textarea>

                </div>

                <button type="submit" class="btn">
                    + Upload Dokumentasi
                </button>

            </form>

        </div>

        <!-- DAFTAR DOKUMENTASI -->
        <div class="card">

            <h2>
                Dokumentasi Kunjungan
            </h2>

            @if($dokumentasis->count() > 0)

                <div class="photo-grid">

                    @foreach($dokumentasis as $dokumentasi)

                        <div class="photo-card">

                            <img
                                src="{{ $dokumentasi->foto_url }}"
                                alt="Dokumentasi"
                            >

                            <div class="photo-info">

                                <h3>
                                    {{ $dokumentasi->kunjungan->tamu->nama ?? 'Tamu' }}
                                </h3>

                                <p>
                                    <strong>Instansi:</strong>
                                    {{ $dokumentasi->kunjungan->tamu->instansi ?? '-' }}
                                </p>

                                <p>
                                    <strong>Tanggal:</strong>
                                    {{ \Carbon\Carbon::parse($dokumentasi->kunjungan->tanggal)->format('d-m-Y') }}
                                </p>

                                @if($dokumentasi->keterangan)

                                    <p>
                                        {{ $dokumentasi->keterangan }}
                                    </p>

                                @endif

                                <small>
                                    Diupload:
                                    {{ $dokumentasi->created_at->format('d-m-Y H:i') }}
                                </small>

                                <form
                                    action="{{ route('admin.dokumentasi.hapus', $dokumentasi->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus foto ini?')"
                                >

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn-delete"
                                    >
                                        Hapus Foto
                                    </button>

                                </form>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="empty">
                    Belum ada dokumentasi yang diupload.
                </div>

            @endif

        </div>

    </main>

</div>

</body>
</html>
