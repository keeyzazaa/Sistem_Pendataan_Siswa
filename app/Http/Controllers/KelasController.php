<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kelas = Kelas::all();
        return view('Kelas.index', compact('kelas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tahun_ajar = \App\Models\TahunAjar::all();
        $jurusan = \App\Models\Jurusan::all();

        return view('Kelas.create', compact('tahun_ajar', 'jurusan'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $ValidatedData = $request->validate([
            'nama_kelas' => 'required|string',
            'level_kelas' => 'required|integer',
            'jurusan_id' => 'required|integer',
            'tahun_ajar_id' => 'required|integer',
        ]);


        Kelas::create($ValidatedData);

        return redirect()->route('kelas.index')->with('action', 'tambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kelas = Kelas::findOrFail($id);
        $tahun_ajar = \App\Models\TahunAjar::all();
        $jurusan = \App\Models\Jurusan::all();

        return view('Kelas.edit', compact('kelas', 'tahun_ajar', 'jurusan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kelas = Kelas::findOrFail($id);

        $ValidatedData = $request->validate([
            'nama_kelas' => 'required|string',
            'level_kelas' => 'required|integer',
            'jurusan_id' => 'required|string',
            'tahun_ajar_id' => 'required|string',
        ]);

        $kelas->update($ValidatedData);

        return redirect()->route('kelas.index')->with('action', 'edit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kelas = Kelas::findOrfail($id);
        $kelas->delete();
        return redirect()->route('kelas.index')->with('action', 'hapus');
    }
}