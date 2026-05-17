<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function indexView()
    {
        $matkul = \App\Models\MataKuliah::with('dosen')->get();
        $dosen = \App\Models\Dosen::all();

        return view('matkul.index', compact('matkul', 'dosen'));
    }

    public function index()
    {
        return response()->json(
            MataKuliah::with('dosen')->get()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $matkul = \App\Models\MataKuliah::create([
            'nama_matkul' => $request->nama_matkul,
            'id_dosen' => $request->id_dosen
        ]);

        return response()->json([
            'message' => 'Berhasil ditambahkan',
            'data' => $matkul
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(
            MataKuliah::with('dosen')->findOrFail($id)
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = MataKuliah::findOrFail($id);
        $data->update($request->all());
        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        MataKuliah::destroy($id);
        return response()->json(['message' => 'Mata Kuliah Delete']);
    }
}
