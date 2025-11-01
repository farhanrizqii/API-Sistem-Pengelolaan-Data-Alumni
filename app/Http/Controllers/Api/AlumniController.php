<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alumni;

class AlumniController extends Controller
{
    // 🔹 GET /api/alumni — Ambil semua data
    public function index()
    {
        $alumni = Alumni::all();
        return response()->json($alumni);
    }

    // 🔹 POST /api/alumni — Tambah data baru (CREATE)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'nim' => 'required|string|unique:alumni|max:20', 
            'jurusan' => 'nullable|string|max:100',
            'tahun_kelulusan' => 'nullable|integer|digits:4', 
            'status_pekerjaan' => 'nullable|string|max:50',
            'tempat_kerja' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:100',
            'no_hp' => 'nullable|string|max:20'
        ]);

        $alumni = Alumni::create($validated);

        return response()->json([
            'message' => 'Data alumni berhasil ditambahkan ✅',
            'data' => $alumni
        ], 201);
    }

    // 🔹 GET /api/alumni/{id} — Lihat detail 1 alumni (READ)
    public function show($id)
    {
        $alumni = Alumni::find($id);
        if (!$alumni) {
            return response()->json(['message' => 'Data alumni tidak ditemukan ❌'], 404);
        }
        return response()->json($alumni);
    }

    // 🔹 PUT /api/alumni/{id} — Update data (UPDATE)
    public function update(Request $request, $id)
    {
        $alumni = Alumni::find($id);
        if (!$alumni) {
            return response()->json(['message' => 'Data alumni tidak ditemukan ❌'], 404);
        }

        // Validasi, kecuali NIM harus diabaikan untuk alumni yang sama
        $validated = $request->validate([
            'nama' => 'sometimes|string|max:150',
            'nim' => 'sometimes|string|unique:alumni,nim,' . $id . '|max:20', 
            'jurusan' => 'nullable|string|max:100',
            'tahun_kelulusan' => 'nullable|integer|digits:4',
            'status_pekerjaan' => 'nullable|string|max:50',
            'tempat_kerja' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:100',
            'no_hp' => 'nullable|string|max:20'
        ]);

        $alumni->update($validated);

        return response()->json([
            'message' => 'Data alumni berhasil diperbarui ✅',
            'data' => $alumni
        ]);
    }

    // 🔹 DELETE /api/alumni/{id} — Hapus data (DELETE)
    public function destroy($id)
    {
        $alumni = Alumni::find($id);
        if (!$alumni) {
            return response()->json(['message' => 'Data alumni tidak ditemukan ❌'], 404);
        }

        $alumni->delete();

        return response()->json(['message' => 'Data alumni berhasil dihapus ✅'], 200);
    }

    // 🔹 GET /api/alumni/search?tahun=2022&status=bekerja&nama=Budi — Pencarian Fleksibel
    public function search(Request $request)
    {
        $query = Alumni::query();
        $hasFilter = false; 

        // 1. Filter Berdasarkan Tahun Kelulusan
        if ($request->has('tahun') && is_numeric($request->tahun)) {
            $query->where('tahun_kelulusan', (int)$request->tahun);
            $hasFilter = true;
        }

        // 2. Filter Berdasarkan Status Pekerjaan (Menggunakan LOWER() untuk mengabaikan case-sensitivity)
        if ($request->has('status')) {
            $statusLower = strtolower($request->status); 
            $query->whereRaw('LOWER(status_pekerjaan) LIKE ?', ["%{$statusLower}%"]);
            $hasFilter = true;
        }

        // 3. Pencarian Berdasarkan Nama (Menggunakan LOWER() untuk mengabaikan case-sensitivity)
        if ($request->has('nama')) {
            $namaLower = strtolower($request->nama);
            $query->whereRaw('LOWER(nama) LIKE ?', ["%{$namaLower}%"]);
            $hasFilter = true;
        }

        // 4. Pencarian Berdasarkan NIM (Menggunakan LIKE untuk pencarian sebagian NIM)
        if ($request->has('nim')) {
             $query->where('nim', 'LIKE', "%{$request->nim}%");
             $hasFilter = true;
        }

        // Ambil hasil query
        $alumni = $query->get();

        // **Respon 404:** Jika tidak ada data yang ditemukan SETELAH filter diterapkan
        if ($alumni->isEmpty() && $hasFilter) {
             return response()->json(['message' => 'Pencarian tidak menemukan hasil 🔎'], 404);
        }
        
        return response()->json($alumni);
    }
}