<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use App\Models\Kunjungan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    // Menampilkan halaman login
    public function login()
    {
        if (session('admin_login') === true) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    // Memproses login admin
    public function prosesLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $email = 'admin@dprd.go.id';
        $password = 'admin123';

        if (
            $request->email === $email &&
            $request->password === $password
        ) {
            $request->session()->regenerate();
            $request->session()->put('admin_login', true);

            return redirect()
                ->route('admin.dashboard')
                ->with('success', 'Berhasil login.');
        }

        return back()
            ->with('error', 'Email atau password salah.')
            ->withInput($request->only('email'));
    }

    // Menampilkan dashboard
    public function dashboard()
    {
        if (session('admin_login') !== true) {
            return redirect()->route('admin.login');
        }

        $totalTamu = Tamu::count();

        $totalTamuHariIni = Tamu::whereDate(
            'created_at',
            today()
        )->count();

        $kunjunganTerdaftar = Kunjungan::where(
            'status',
            'Terdaftar'
        )->count();

        $kunjunganTerlaksana = Kunjungan::where(
            'status',
            'Terlaksana'
        )->count();

        $kunjunganTerbaru = Kunjungan::with('tamu')
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_registrasi', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalTamu',
            'totalTamuHariIni',
            'kunjunganTerdaftar',
            'kunjunganTerlaksana',
            'kunjunganTerbaru'
        ));
    }

    // Menampilkan rekap kunjungan
    public function rekap()
    {
        if (session('admin_login') !== true) {
            return redirect()->route('admin.login');
        }

        $kunjungans = Kunjungan::with('tamu')
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_registrasi', 'desc')
            ->get();

        return view('admin.rekap', compact('kunjungans'));
    }

    // Download rekap PDF
    public function downloadRekapPdf()
    {
        if (session('admin_login') !== true) {
            return redirect()->route('admin.login');
        }

        $kunjungans = Kunjungan::with('tamu')
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_registrasi', 'desc')
            ->get();

        $pdf = Pdf::loadView(
            'admin.rekap-pdf',
            compact('kunjungans')
        )->setPaper('a4', 'landscape');

        return $pdf->download(
            'Rekap-Kunjungan-Tamu-DPRD-Kota-Bogor.pdf'
        );
    }

    // Logout admin
    public function logout(Request $request)
    {
        $request->session()->forget('admin_login');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('success', 'Berhasil logout.');
    }
}
