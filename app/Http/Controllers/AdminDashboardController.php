<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LaporanPatroli;
use App\Models\Absensi;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        
        // Ringkasan Statistik
        $jumlahHadir = Absensi::whereDate('created_at', $today)->count();
        $totalLaporan = LaporanPatroli::count();
        
        // Data peta & tabel
        $laporans = LaporanPatroli::with('user')->orderBy('created_at', 'desc')->get();
        
        return view('admin.dashboard', compact('jumlahHadir', 'totalLaporan', 'laporans'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status_laporan' => 'required|in:pending,processed,finished'
        ]);

        $laporan = LaporanPatroli::findOrFail($id);
        $laporan->status_laporan = $request->status_laporan;
        $laporan->save();

        return redirect()->back()->with('success', 'Status laporan berhasil diperbarui!');
    }
}
