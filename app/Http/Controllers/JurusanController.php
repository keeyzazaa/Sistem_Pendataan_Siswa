<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jurusan = Jurusan::all();
        return view('Jurusan.index', compact('jurusan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Jurusan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $ValidatedData = $request->validate( [
            'kode_jurusan' => 'required|integer',
            'nama_jurusan' => 'required|string',
        ]);

        Jurusan::create($ValidatedData);

        return redirect()->route('jurusan.index')->with('action', 'tambah');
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
        $jurusan = Jurusan::findOrfail($id);
        return view('Jurusan.edit', compact('jurusan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $jurusan = Jurusan::findOrFail($id);

        $ValidatedData = $request->validate( [
            'kode_jurusan' => 'required|integer',
            'nama_jurusan' => 'required|string',
        ]);

        $jurusan->update($ValidatedData);

        return redirect()->route('jurusan.index')->with('action', 'edit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $jurusan = Jurusan::findOrfail($id);
        $jurusan->delete();
        return redirect()->route('jurusan.index')->with('action', 'hapus');
    }
}
