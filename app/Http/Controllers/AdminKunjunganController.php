<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use Illuminate\Http\Request;

class AdminKunjunganController extends Controller
{
    public function index(Request $request)
    {
        $query = Kunjungan::with('tamu');

        // Pencarian nama, instansi, atau nomor HP
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('tamu', function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('instansi', 'like', '%' . $search . '%')
                  ->orWhere('no_hp', 'like', '%' . $search . '%');
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        // Ambil data kunjungan
        $kunjungans = $query
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_registrasi', 'desc')
            ->get();

        return view('admin.kunjungan', compact('kunjungans'));
    }

    public function terlaksana(Request $request, $id)
    {
        $kunjungan = Kunjungan::findOrFail($id);

        $kunjungan->status = 'Terlaksana';

        $kunjungan->jam_datang = $request->jam_datang ?? now()->format('H:i');

        $kunjungan->jam_selesai = $request->jam_selesai;

        $kunjungan->catatan = $request->catatan;

        $kunjungan->save();

        return redirect()
            ->route('admin.kunjungan')
            ->with('success', 'Kunjungan berhasil ditandai sebagai terlaksana.');
    }
}