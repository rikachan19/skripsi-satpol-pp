<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaporanPatroli;

class LaporanPatroliController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi Request
        $validatedData = $request->validate([
            'user_id'              => 'required|exists:users,id',
            'foto_kejadian'        => 'required|image|mimes:jpeg,png,jpg|max:5120', // Maks 5MB
            'latitude'             => 'required|numeric',
            'longitude'            => 'required|numeric',
            'kategori_pelanggaran' => 'required|string|max:255',
            'deskripsi'            => 'required|string',
        ]);

        try {
            // Status secara otomatis 'pending' (mengikuti konfigurasi DB), tidak perlu divalidasi dari User Input

            // 2. Upload file foto kejadian
            if ($request->hasFile('foto_kejadian')) {
                $file = $request->file('foto_kejadian');
                $filename = time() . '_kejadian.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('public/laporan_patroli', $filename);
                $validatedData['foto_kejadian'] = str_replace('public/', 'storage/', $path);
            }

            // 3. Simpan data ke database
            $laporan = LaporanPatroli::create($validatedData);

            // 4. Return respon API sukses
            return response()->json([
                'status'  => 'success',
                'message' => 'Laporan patroli berhasil dikirim',
                'data'    => $laporan
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal mengirim laporan: ' . $e->getMessage()
            ], 500);
        }
    }
}
