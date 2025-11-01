<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JejakStudi;
use App\Models\Alumni;

class JejakStudiController extends Controller
{
    // GET /api/alumni/{alumni_id}/jejak-studi — List Jejak Studi
    public function index($alumni_id)
    {
        $alumni = Alumni::findOrFail($alumni_id);
        $jejak = $alumni->jejakStudi; // relasi belongsToMany atau hasMany di model Alumni

        return response()->json($jejak);
    }

    // POST /api/alumni/{alumni_id}/jejak-studi — Tambah Jejak Studi
    public function store(Request $request, $alumni_id)
    {
        Alumni::findOrFail($alumni_id);

        $validated = $request->validate([
            'universitas' => 'required|string|max:150',
            'program_studi' => 'required|string|max:150',
            'jenjang' => 'required|string|max:50',
            'tahun_mulai' => 'required|integer|min:1900|max:'.(date('Y')+1),
            'tahun_selesai' => 'nullable|integer|gte:tahun_mulai|max:'.(date('Y')+1),
        ]);

        $jejak = JejakStudi::create([
            'alumni_id' => $alumni_id,
            'universitas' => $validated['universitas'],
            'program_studi' => $validated['program_studi'],
            'jenjang' => $validated['jenjang'],
            'tahun_mulai' => $validated['tahun_mulai'],
            'tahun_selesai' => $validated['tahun_selesai'] ?? null,
        ]);

        return response()->json([
            'message' => 'Jejak studi berhasil ditambahkan ✅',
            'data' => $jejak
        ], 201);
    }

    // PUT /api/jejak-studi/{id} — Update Jejak Studi
    public function update(Request $request, $id)
    {
        $jejak = JejakStudi::findOrFail($id);

        $validated = $request->validate([
            'universitas' => 'sometimes|string|max:150',
            'program_studi' => 'sometimes|string|max:150',
            'jenjang' => 'sometimes|string|max:50',
            'tahun_mulai' => 'sometimes|integer|min:1900|max:'.(date('Y')+1),
            'tahun_selesai' => 'nullable|integer|gte:tahun_mulai|max:'.(date('Y')+1),
        ]);

        $jejak->update($validated);

        return response()->json([
            'message' => 'Jejak studi berhasil diperbarui ✅',
            'data' => $jejak
        ]);
    }

    // DELETE /api/jejak-studi/{id} — Hapus Jejak Studi
    public function destroy($id)
    {
        $jejak = JejakStudi::findOrFail($id);
        $jejak->delete();

        return response()->json(['message' => 'Jejak studi berhasil dihapus ✅']);
    }
}
