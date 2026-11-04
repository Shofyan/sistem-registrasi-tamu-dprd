<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;

class AdminTamuController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $tamus = Tamu::withCount('kunjungans')
            ->when($search, function ($query) use ($search) {
                $query->where('nama', 'like', '%' . $search . '%')
                      ->orWhere('instansi', 'like', '%' . $search . '%')
                      ->orWhere('no_hp', 'like', '%' . $search . '%');
            })
            ->latest()
            ->get();

        return view('admin.tamu.index', [
            'tamus' => $tamus,
            'search' => $search,
        ]);
    }

    public function destroy($id)
    {
        $tamu = Tamu::findOrFail($id);

        $tamu->delete();

        return redirect()
            ->route('admin.tamu')
            ->with('success', 'Data tamu berhasil dihapus.');
    }
}