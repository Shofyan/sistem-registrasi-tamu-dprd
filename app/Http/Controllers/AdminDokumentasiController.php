<?php

namespace App\Http\Controllers;

use App\Models\Dokumentasi;
use App\Models\Kunjungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminDokumentasiController extends Controller
{
    /**
     * Menampilkan halaman dokumentasi
     */
    public function index()
    {
        $kunjungans = Kunjungan::with('tamu')
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_registrasi', 'desc')
            ->get();

        $dokumentasis = Dokumentasi::with('kunjungan.tamu')
            ->latest()
            ->get();

        return view('admin.dokumentasi', compact(
            'kunjungans',
            'dokumentasis'
        ));
    }

    /**
     * Menyimpan foto dokumentasi
     */
    public function store(Request $request)
    {
        $request->validate([
            'kunjungan_id' => 'required|exists:kunjungans,id',
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'keterangan' => 'nullable|string|max:1000',
        ], [
            'kunjungan_id.required' => 'Kunjungan wajib dipilih.',
            'kunjungan_id.exists' => 'Kunjungan tidak ditemukan.',
            'foto.required' => 'Foto wajib dipilih.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        // Simpan foto ke storage/app/public/dokumentasi
        $path = $request->file('foto')->store(
            'dokumentasi',
            'public'
        );

        Dokumentasi::create([
            'kunjungan_id' => $request->kunjungan_id,
            'foto' => $path,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()
            ->route('admin.dokumentasi')
            ->with('success', 'Foto dokumentasi berhasil ditambahkan.');
    }

    /**
     * Menghapus foto dokumentasi
     */
    public function destroy($id)
    {
        $dokumentasi = Dokumentasi::findOrFail($id);

        // Hapus file foto dari storage
        if ($dokumentasi->foto && Storage::disk('public')->exists($dokumentasi->foto)) {
            Storage::disk('public')->delete($dokumentasi->foto);
        }

        $dokumentasi->delete();

        return redirect()
            ->route('admin.dokumentasi')
            ->with('success', 'Foto dokumentasi berhasil dihapus.');
    }
}