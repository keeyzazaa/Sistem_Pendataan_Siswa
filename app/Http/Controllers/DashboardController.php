<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjar;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $totalTahunAjar = TahunAjar::count();
        $totalSiswa = Siswa::count();
        $totalJurusan = Jurusan::count();
        $totalKelas = Kelas::count();
        $totalUser = User::count();

        // Ambil 10 siswa paling baru
        $siswaBaru = Siswa::with(['jurusan', 'kelas', 'tahunAjar'])
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard', compact('totalSiswa','totalJurusan','totalKelas','totalUser','totalTahunAjar','siswaBaru'));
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
        //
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
