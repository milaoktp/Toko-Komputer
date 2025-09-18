<?php

namespace App\Http\Controllers;

use App\Models\MKomp;
use Illuminate\Http\Request;

class KompController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $komputer = MKomp::all();
        $editKomputer = null; // default tidak ada yg diedit
        return view('komputer.index', compact('komputer', 'editKomputer'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('komputer.tambah');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        MKomp::create([
            'kode' => $request->kode,
            'merek' => $request->merek,
            'tipe' => $request->tipe,
            'spesifikasi' => $request->spesifikasi,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);
    
        return redirect()->route('komputer.index')->with('success', 'Data berhasil disimpan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(MKomp $mKomp)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $komputer = MKomp::all();
        $editKomputer = MKomp::findOrFail($id);
        return view('komputer.index', compact('komputer', 'editKomputer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $komputer = MKomp::findOrFail($id);

        $komputer->update([
            'kode'          => $request->kode,
            'merek'         => $request->merek,
            'tipe'          => $request->tipe,
            'spesifikasi'   => $request->spesifikasi,
            'harga'         => $request->harga,
            'stok'          => $request->stok,
        ]);

        return redirect()->route('komputer.index')->with('success', 'Data komputer berhasil diupdate');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $komputer = MKomp::findOrFail($id);
        $komputer->delete();
        return redirect()->route('komputer.index')->with('success', 'Data komputer berhasil dihapus');
    }
}
