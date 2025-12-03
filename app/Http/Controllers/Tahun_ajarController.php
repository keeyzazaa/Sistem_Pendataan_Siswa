<?php

namespace App\Http\Controllers;

use App\Models\TahunAjar;
use Illuminate\Http\Request;

class Tahun_ajarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tahun_ajar = TahunAjar::all();
        return view('Tahun_ajar.index', compact('tahun_ajar'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Tahun_ajar.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $ValidatedData = $request->validate( [
            'kode_tahun_ajar' => 'required|integer',
            'nama_tahun_ajar' => 'required|string',
        ]);

        TahunAjar::create($ValidatedData);

        return redirect()->route('tahun_ajar.index')->with('action', 'tambah');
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
        $tahun_ajar = TahunAjar::findOrfail($id);
        return view('Tahun_ajar.edit', compact('tahun_ajar'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tahun_ajar = TahunAjar::findOrFail($id);

        $ValidatedData = $request->validate( [
            'kode_tahun_ajar' => 'required|integer',
            'nama_tahun_ajar' => 'required|string',
        ]);

        $tahun_ajar->update($ValidatedData);

        return redirect()->route('tahun_ajar.index')->with('action', 'edit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tahun_ajar = TahunAjar::findOrfail($id);
        $tahun_ajar->delete();
        return redirect()->route('tahun_ajar.index')->with('action', 'hapus');
    }
}
