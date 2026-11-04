<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use App\Models\Kunjungan;
use Illuminate\Http\Request;

class RegistrasiController extends Controller
{
    public function create()
    {
        return view('registrasi');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'instansi' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'tanggal' => 'required|date',
            'jam_registrasi' => 'required',
            'keperluan' => 'required|string|max:255',
            'tujuan' => 'required|string|max:255',
            'pihak_ditemui' => 'nullable|string|max:255',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'instansi.required' => 'Instansi wajib diisi.',
            'tanggal.required' => 'Tanggal kunjungan wajib diisi.',
            'jam_registrasi.required' => 'Jam kunjungan wajib diisi.',
            'keperluan.required' => 'Keperluan wajib diisi.',
            'tujuan.required' => 'Tujuan kunjungan wajib diisi.',
        ]);

        $tamu = Tamu::create([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'instansi' => $request->instansi,
            'alamat' => $request->alamat,
        ]);

        $kunjungan = Kunjungan::create([
            'tamu_id' => $tamu->id,
            'tanggal' => $request->tanggal,
            'jam_registrasi' => $request->jam_registrasi,
            'keperluan' => $request->keperluan,
            'tujuan' => $request->tujuan,
            'pihak_ditemui' => $request->pihak_ditemui,
            'status' => 'Terdaftar',
        ]);

        return redirect()->route('registrasi.berhasil', $kunjungan->id);
    }

    public function berhasil($id)
    {
        $kunjungan = Kunjungan::with('tamu')->findOrFail($id);

        return view('registrasi-berhasil', compact('kunjungan'));
    }
}