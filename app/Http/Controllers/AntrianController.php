<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AntrianController extends Controller
{
    public function index()
    {
        return redirect()->route('dashboard');
    }

    public function create()
    {
        $dokters = Dokter::with('poli')->get();
        return view('antrians.create', compact('dokters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dokter_id' => 'required|exists:dokters,id',
            'tanggal_daftar' => 'required|date|after_or_equal:today',
            'keluhan' => 'required|min:10',
        ]);

        // 1. Cek Double Booking
        $exists = Antrian::where('user_id', Auth::id())
            ->where('dokter_id', $request->dokter_id)
            ->where('tanggal_daftar', $request->tanggal_daftar)
            ->exists();

        if ($exists) {
            return back()->withErrors(['dokter_id' => 'Anda sudah terdaftar di dokter ini pada tanggal tersebut.']);
        }

        // 2. Cet Kuota (Max 20)
        $count = Antrian::where('dokter_id', $request->dokter_id)
            ->where('tanggal_daftar', $request->tanggal_daftar)
            ->count();

        if ($count >= 20) {
            return back()->withErrors(['dokter_id' => 'Kuota dokter ini sudah penuh (Maksimal 20).']);
        }

        // 3. Simpan dengan nomor antrian otomatis
        Antrian::create([
            'user_id' => Auth::id(),
            'dokter_id' => $request->dokter_id,
            'tanggal_daftar' => $request->tanggal_daftar,
            'nomor_antrian' => $count + 1,
            'keluhan' => $request->keluhan,
            'status' => 'menunggu',
        ]);

        return redirect()->route('dashboard')->with('success', 'Pendaftaran berhasil!');
    }

    public function panggilBerikutnya(Request $request)
    {
        // Logika Admin memanggil antrian
        $next = Antrian::whereDate('tanggal_daftar', now()->toDateString())
            ->where('status', 'menunggu')
            ->orderBy('nomor_antrian', 'asc')
            ->first();

        if ($next) {
            $next->update(['status' => 'dipanggil']);
            return back()->with('success', 'Memanggil nomor: ' . $next->nomor_antrian);
        }

        return back()->with('error', 'Tidak ada antrian lagi.');
    }
}