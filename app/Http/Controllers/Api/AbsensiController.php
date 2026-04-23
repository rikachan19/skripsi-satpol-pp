<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Absensi;

class AbsensiController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi Request
        $validatedData = $request->validate([
            'user_id'     => 'required|exists:users,id',
            'foto_selfie' => 'required|image|mimes:jpeg,png,jpg|max:5120', // Maks 5MB
            'latitude'    => 'required|numeric',
            'longitude'   => 'required|numeric',
            'status'      => 'required|in:masuk,pulang',
        ]);

        try {
            // 2. Upload file foto selfie
            if ($request->hasFile('foto_selfie')) {
                $file = $request->file('foto_selfie');
                $filename = time() . '_selfie.' . $file->getClientOriginalExtension();
                // Simpan ke storage/app/public/absensi (Jangan lupa jalankan 'php artisan storage:link')
                $path = $file->storeAs('public/absensi', $filename); 
                $validatedData['foto_selfie'] = str_replace('public/', 'storage/', $path);
            }

            // 3. Simpan data ke database
            $absensi = Absensi::create($validatedData);

            // 4. Return respon API sukses
            return response()->json([
                'status'  => 'success',
                'message' => 'Data absensi berhasil disimpan',
                'data'    => $absensi
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menyimpan absensi: ' . $e->getMessage()
            ], 500);
        }
    }
}
