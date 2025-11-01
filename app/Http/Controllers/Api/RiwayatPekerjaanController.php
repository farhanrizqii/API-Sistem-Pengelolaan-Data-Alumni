<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RiwayatPekerjaan;
use App\Models\Alumni;

class RiwayatPekerjaanController extends Controller
{
    // GET /api/alumni/{alumni_id}/riwayat — List Riwayat
    public function index($alumni_id)
    {
        $alumni = Alumni::findOrFail($alumni_id);
        $riwayat = $alumni->riwayatPekerjaan;
        
        return response()->json($riwayat);
    }

    // POST /api/alumni/{alumni_id}/riwayat — Tambah Riwayat
    public function store(Request $request, $alumni_id)
    {
        Alumni::findOrFail($alumni_id); 
        
        $validated = $request->validate([
            'jabatan' => 'required|string|max:100',
            'nama_perusahaan' => 'required|string|max:150',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'deskripsi_pekerjaan' => 'nullable|string',
        ]);
        
        $riwayat = RiwayatPekerjaan::create([
            'alumni_id' => $alumni_id,
            'jabatan' => $validated['jabatan'],
            'nama_perusahaan' => $validated['nama_perusahaan'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'] ?? null,
            'deskripsi_pekerjaan' => $validated['deskripsi_pekerjaan'] ?? null,
        ]);

        return response()->json([
            'message' => 'Riwayat pekerjaan berhasil ditambahkan ✅',
            'data' => $riwayat
        ], 201);
    }
    
    // PUT /api/riwayat/{id} — Update Riwayat
    public function update(Request $request, $id)
    {
        $riwayat = RiwayatPekerjaan::findOrFail($id);
        
        $validated = $request->validate([
            'jabatan' => 'sometimes|string|max:100',
            'nama_perusahaan' => 'sometimes|string|max:150',
            'tanggal_mulai' => 'sometimes|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'deskripsi_pekerjaan' => 'nullable|string',
        ]);
        
        $riwayat->update($validated);
        
        return response()->json([
            'message' => 'Riwayat pekerjaan berhasil diperbarui ✅',
            'data' => $riwayat
        ]);
    }

    // DELETE /api/riwayat/{id} — Hapus Riwayat
    public function destroy($id)
    {
        $riwayat = RiwayatPekerjaan::findOrFail($id);
        $riwayat->delete();

        return response()->json(['message' => 'Riwayat pekerjaan berhasil dihapus ✅']);
    }
}
