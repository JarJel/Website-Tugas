<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function indexView()
    {
        $dosen = \App\Models\Dosen::all();
        $matkul = \App\Models\MataKuliah::all();
        return view('dosen.index', compact('dosen', 'matkul'));
    }

    public function index()
    {
        return response()->json(Dosen::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $dosen = Dosen::create([
            'nama_dosen' => $request->nama_dosen,
            'email' => $request->email
        ]);

        return response()->json([
            'message' => 'Dosen berhasil ditambahkan',
            'data' => $dosen
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(Dosen::findOrFail($id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_dosen' => 'required|string|max:255',
            'email'      => 'required|email|unique:dosen,email,' . $id . ',id_dosen',
        ]);

        $dosen = Dosen::findOrFail($id);
        $dosen->update($request->all());
        return response()->json([
            'message' => 'Data dosen berhasil diperbarui',
            'data' => $dosen
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Dosen::destroy($id);
        return response()->json(['message' => 'Dosen Delete']);
    }
}
