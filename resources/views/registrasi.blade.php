
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi Kunjungan - DPRD Kota Bogor</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #1f2937;
        }

        .navbar {
            height: 75px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            padding: 0 8%;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo {
            width: 48px;
            height: 48px;
            object-fit: contain;
            background: white;
            padding: 2px;
            border-radius: 50%;
            display: block;
            flex-shrink: 0;
        }

        .brand h3 {
            color: #123c69;
            font-size: 16px;
        }

        .brand p {
            color: #777;
            font-size: 11px;
            margin-top: 3px;
        }

        .container {
            width: 90%;
            max-width: 900px;
            margin: 45px auto;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #123c69;
            font-size: 30px;
            margin-bottom: 10px;
        }

        .header p {
            color: #777;
            font-size: 14px;
        }

        .form-card {
            background: white;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.07);
        }

        .section-title {
            color: #123c69;
            font-size: 18px;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #374151;
            margin-bottom: 8px;
        }

        label span {
            color: #c89b3c;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #d8dee7;
            border-radius: 9px;
            font-size: 14px;
            outline: none;
            background: white;
            color: #333;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #123c69;
        }

        .error {
            color: #d33;
            font-size: 12px;
            margin-top: 5px;
        }

        .button-area {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid #eee;
        }

        .back {
            text-decoration: none;
            color: #666;
            font-size: 14px;
        }

        .submit {
            border: none;
            background: #123c69;
            color: white;
            padding: 14px 25px;
            border-radius: 9px;
            font-weight: bold;
            cursor: pointer;
            font-size: 14px;
        }

        .submit:hover {
            background: #0c2d50;
        }

        .note {
            margin-top: 20px;
            background: #f5f8fc;
            padding: 14px;
            border-radius: 9px;
            color: #667085;
            font-size: 12px;
            line-height: 1.6;
        }

        @media (max-width: 650px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }

            .form-card {
                padding: 25px 20px;
            }

            .button-area {
                gap: 15px;
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .submit {
                width: 100%;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/app-ui.css') }}?v=5">
</head>

<body class="app-ui">

<nav class="navbar">
    <div class="brand">

        <img
            src="{{ asset('images/logo-dprd.jpg') }}"
            alt="Logo DPRD Kota Bogor"
            class="logo brand-logo"
        >

        <div>
            <h3>DPRD Kota Bogor</h3>
            <p>Registrasi Kunjungan Tamu</p>
        </div>

    </div>
</nav>


<div class="container">

    <div class="header">
        <h1>Form Registrasi Kunjungan</h1>

        <p>
            Silakan lengkapi data berikut untuk melakukan registrasi kunjungan.
        </p>
    </div>


    <div class="form-card">

        <form action="{{ route('registrasi.simpan') }}" method="POST">

            @csrf

            <h2 class="section-title">
                Data Tamu
            </h2>

            <div class="form-grid">

                <div class="form-group">
                    <label>
                        Nama Lengkap <span>*</span>
                    </label>

                    <input
                        type="text"
                        name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan nama lengkap"
                    >

                    @error('nama')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-group">
                    <label>
                        Nomor HP <span>*</span>
                    </label>

                    <input
                        type="text"
                        name="no_hp"
                        value="{{ old('no_hp') }}"
                        placeholder="Contoh: 08123456789"
                    >

                    @error('no_hp')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-group">
                    <label>
                        Instansi / Organisasi <span>*</span>
                    </label>

                    <input
                        type="text"
                        name="instansi"
                        value="{{ old('instansi') }}"
                        placeholder="Nama instansi atau organisasi"
                    >

                    @error('instansi')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-group">
                    <label>
                        Alamat Instansi
                    </label>

                    <input
                        type="text"
                        name="alamat"
                        value="{{ old('alamat') }}"
                        placeholder="Alamat instansi"
                    >
                </div>

            </div>


            <h2 class="section-title" style="margin-top: 30px;">
                Informasi Kunjungan
            </h2>


            <div class="form-grid">

                <div class="form-group">
                    <label>
                        Tanggal Kunjungan <span>*</span>
                    </label>

                    <input
                        type="date"
                        name="tanggal"
                        value="{{ old('tanggal', date('Y-m-d')) }}"
                    >

                    @error('tanggal')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-group">
                    <label>
                        Jam Kunjungan <span>*</span>
                    </label>

                    <input
                        type="time"
                        name="jam_registrasi"
                        value="{{ old('jam_registrasi') }}"
                    >

                    @error('jam_registrasi')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-group">
                    <label>
                        Tujuan Kunjungan <span>*</span>
                    </label>

                    <select name="tujuan">

                        <option value="">
                            -- Pilih Tujuan --
                        </option>

                        <option value="Rapat / Pertemuan">
                            Rapat / Pertemuan
                        </option>

                        <option value="Audiensi">
                            Audiensi
                        </option>

                        <option value="Konsultasi">
                            Konsultasi
                        </option>

                        <option value="Kunjungan Kerja">
                            Kunjungan Kerja
                        </option>

                        <option value="Keperluan Administrasi">
                            Keperluan Administrasi
                        </option>

                        <option value="Lainnya">
                            Lainnya
                        </option>

                    </select>

                    @error('tujuan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-group">
                    <label>
                        Pihak yang Ingin Ditemui
                    </label>

                    <input
                        type="text"
                        name="pihak_ditemui"
                        value="{{ old('pihak_ditemui') }}"
                        placeholder="Contoh: Sekretariat / Komisi I"
                    >
                </div>


                <div class="form-group full">
                    <label>
                        Keperluan Kunjungan <span>*</span>
                    </label>

                    <textarea
                        name="keperluan"
                        placeholder="Jelaskan keperluan kunjungan Anda"
                    >{{ old('keperluan') }}</textarea>

                    @error('keperluan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

            </div>


            <div class="note">
                Data yang Anda masukkan digunakan untuk keperluan
                registrasi dan pendataan kunjungan tamu DPRD Kota Bogor.
                Pastikan data yang diisi sudah benar.
            </div>


            <div class="button-area">

                <a href="/" class="back">
                    ← Kembali
                </a>

                <button type="submit" class="submit">
                    Kirim Registrasi
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>
