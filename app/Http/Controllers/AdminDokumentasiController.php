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

        // Menampilkan foto dari disk penyimpanan yang dikonfigurasi
        foreach ($dokumentasis as $dokumentasi) {
            $dokumentasi->foto_url = Storage::disk()
                ->url($dokumentasi->foto);
        }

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

        // Upload foto ke disk penyimpanan yang dikonfigurasi
        $path = $request->file('foto')->store(
            'dokumentasi'
        );

        if (!$path) {
            return back()->with(
                'error',
                'Foto gagal diupload.'
            );
        }

        try {
            // Menyimpan informasi foto ke database
            Dokumentasi::create([
                'kunjungan_id' => $request->kunjungan_id,
                'foto' => $path,
                'keterangan' => $request->keterangan,
            ]);
        } catch (\Throwable $e) {
            // Menghapus foto jika penyimpanan database gagal
            Storage::disk()->delete($path);

            throw $e;
        }

        return redirect()
            ->route('admin.dokumentasi')
            ->with('success', 'Foto dokumentasi berhasil diupload.');
    }

    /**
     * Menghapus foto dokumentasi
     */
    public function destroy($id)
    {
        $dokumentasi = Dokumentasi::findOrFail($id);

        // Menghapus foto dari disk penyimpanan yang dikonfigurasi
        if ($dokumentasi->foto) {
            Storage::disk()->delete($dokumentasi->foto);
        }

        // Menghapus data dokumentasi dari database
        $dokumentasi->delete();

        return redirect()
            ->route('admin.dokumentasi')
            ->with('success', 'Foto dokumentasi berhasil dihapus.');
    }
}
