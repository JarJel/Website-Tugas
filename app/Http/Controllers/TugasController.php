<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tugas;
use App\Events\TugasCreated;

class TugasController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function mahasiswa()
    {
        $tugas = \App\Models\Tugas::with('mataKuliah.dosen')
            ->orderBy('deadline', 'asc')
            ->get();

        return view('mahasiswa.tugas', compact('tugas'));
    }

    public function indexView()
    {
        $tugas = \App\Models\Tugas::with('mataKuliah.dosen')->get();
        $matkul = \App\Models\MataKuliah::all();

        return view('tugas.index', compact('tugas', 'matkul'));
    }

    public function index()
    {
        return response()->json(
            \App\Models\Tugas::with('mataKuliah.dosen')
                ->orderBy('id_tugas', 'desc') // 🔥 WAJIB
                ->get()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $tugas = \App\Models\Tugas::create([
            'judul_tugas' => $request->judul_tugas,
            'id_matkul' => $request->id_matkul,
            'deskripsi' => $request->deskripsi,
            'deadline' => $request->deadline,
        ]);

        $tugas->load('mataKuliah.dosen');

        return response()->json([
            'message' => 'Tugas berhasil ditambahkan',
            'data' => $tugas
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(
            Tugas::with('mataKuliah.dosen')->findOrFail($id)
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = Tugas::findOrFail($id);
        $data->update($request->all());
        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Tugas::destroy($id);
        return response()->json(['message' => 'Tugas Deleted']);
    }
}
