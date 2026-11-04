<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Tamu;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LOGIN ADMIN
    |--------------------------------------------------------------------------
    */

    public function login()
    {
        return view('admin.login');
    }


    /*
    |--------------------------------------------------------------------------
    | PROSES LOGIN
    |--------------------------------------------------------------------------
    */

    public function prosesLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (
            $request->email === 'admin@dprd.go.id' &&
            $request->password === 'admin123'
        ) {
            session([
                'admin_login' => true,
                'admin_email' => $request->email,
            ]);

            return redirect()->route('admin.dashboard');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password salah.',
            ])
            ->withInput();
    }


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD ADMIN
    |--------------------------------------------------------------------------
    */

    public function dashboard()
    {
        $hariIni = now()->format('Y-m-d');


        // =========================
        // DATA TAMU
        // =========================

        $totalTamu = Tamu::count();

        $totalTamuHariIni = Tamu::whereDate(
            'created_at',
            $hariIni
        )->count();


        // =========================
        // DATA KUNJUNGAN
        // =========================

        $totalKunjungan = Kunjungan::count();

        $totalKunjunganHariIni = Kunjungan::whereDate(
            'tanggal',
            $hariIni
        )->count();


        // =========================
        // STATUS KUNJUNGAN
        // =========================

        $kunjunganTerdaftar = Kunjungan::where(
            'status',
            'Terdaftar'
        )->count();

        $kunjunganTerlaksana = Kunjungan::where(
            'status',
            'Terlaksana'
        )->count();


        // Nama tambahan supaya cocok
        // dengan tampilan dashboard

        $totalTerdaftar = $kunjunganTerdaftar;

        $totalTerlaksana = $kunjunganTerlaksana;


        // =========================
        // KUNJUNGAN TERBARU
        // =========================

        $kunjunganTerbaru = Kunjungan::with('tamu')
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_registrasi', 'desc')
            ->take(5)
            ->get();


        // =========================
        // KIRIM DATA KE DASHBOARD
        // =========================

        return view('admin.dashboard', compact(
            'totalTamu',
            'totalTamuHariIni',
            'totalKunjungan',
            'totalKunjunganHariIni',
            'kunjunganTerdaftar',
            'kunjunganTerlaksana',
            'totalTerdaftar',
            'totalTerlaksana',
            'kunjunganTerbaru'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    public function logout()
    {
        session()->forget([
            'admin_login',
            'admin_email',
        ]);

        return redirect()->route('admin.login');
    }
}