<?php

namespace App\Http\Controllers;

use App\Models\KelasDetail;
use Illuminate\Http\Request;

class Kelas_detailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required',
            'kelas_id' => 'required',
            'tahun_ajar_id' => 'required',
        ]);

        // Nonaktifkan kelas aktif sebelumnya
        KelasDetail::where('siswa_id', $request->siswa_id)
            ->where('status', 'aktif')
            ->update(['status' => 'nonaktif']);

        // Tambahkan kelas baru
        KelasDetail::create([
            'siswa_id' => $request->siswa_id,
            'kelas_id' => $request->kelas_id,
            'tahun_ajar_id' => $request->tahun_ajar_id,
            'status' => 'aktif',
        ]);

        return redirect()->back()->with('action', 'tambah');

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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
