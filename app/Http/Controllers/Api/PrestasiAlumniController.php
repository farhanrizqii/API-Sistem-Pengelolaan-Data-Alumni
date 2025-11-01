<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PrestasiAlumni;
use Illuminate\Http\Request;

class PrestasiAlumniController extends Controller

{
    public function index()
    {
        return PrestasiAlumni::with('alumni')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'alumni_id' => 'required|exists:alumni,id',
            'nama_prestasi' => 'required|string|max:255',
            'penyelenggara' => 'nullable|string|max:255',
            'tahun' => 'nullable|integer',
            'tingkat' => 'nullable|string',
            'deskripsi' => 'nullable|string',
        ]);

        $prestasi = PrestasiAlumni::create($validated);
        return response()->json($prestasi, 201);
    }

    public function show($id)
    {
        return PrestasiAlumni::with('alumni')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $prestasi = PrestasiAlumni::findOrFail($id);
        $prestasi->update($request->all());
        return response()->json($prestasi);
    }

    public function destroy($id)
    {
        $prestasi = PrestasiAlumni::findOrFail($id);
        $prestasi->delete();
        return response()->json(['message' => 'Data prestasi dihapus']);
    }
}
