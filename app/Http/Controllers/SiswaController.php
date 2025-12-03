<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\KelasDetail;
use App\Models\Siswa;
use App\Models\TahunAjar;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        // ambil data kelas, jurusan, tahun ajar untuk dropdown filter
        $kelas = Kelas::all();
        $jurusan = Jurusan::all();
        $tahun_ajar = TahunAjar::all();

        // query siswa dengan filter
        $siswa = Siswa::query()
            ->when(
                request('search'),
                fn($q) =>
                $q->where('nama_lengkap', 'like', '%' . request('search') . '%')
                    ->orWhere('nisn', 'like', '%' . request('search') . '%')
            )
            ->when(
                request('kelas'),
                fn($q) =>
                $q->where('kelas_id', request('kelas'))
            )
            ->when(
                request('jurusan'),
                fn($q) =>
                $q->where('jurusan_id', request('jurusan'))
            )
            ->when(
                request('tahun_ajar_id'),
                fn($q) =>
                $q->where('tahun_ajar_id', request('tahun_ajar_id'))
            )
            ->get();

        return view('Siswa.index', compact('siswa', 'kelas', 'jurusan', 'tahun_ajar'));
    }

    public function riwayatKelas($id)
    {
        $siswa = Siswa::with([
            'kelasDetails.kelas',
            'kelasDetails.tahunAjar'
        ])->findOrFail($id);

        $kelas = Kelas::all();
        $tahun_ajar = TahunAjar::all();

        return view('siswa.riwayat_kelas', compact('siswa', 'kelas', 'tahun_ajar'));
    }

    public function naikKelas(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        KelasDetail::where('siswa_id', $id)
            ->where('status', 'aktif')
            ->update(['status' => 'nonaktif']);

        KelasDetail::create([
            'siswa_id' => $id,
            'kelas_id' => $request->kelas_id,
            'tahun_ajar_id' => $request->tahun_ajar_id,
            'status' => 'aktif',
        ]);

        return back()->with('success', 'Siswa berhasil naik kelas');
    }

    public function create()
    {
        $jurusan = Jurusan::all();
        $kelas = Kelas::all();
        $tahun_ajar = TahunAjar::all();

        return view('Siswa.create', compact('kelas', 'jurusan', 'tahun_ajar'));
    }

    public function store(Request $request)
    {
        $ValidatedData = $request->validate([
            'nisn' => 'required|integer',
            'nama_lengkap' => 'required|string',
            'jenis_kelamin' => 'required|string',
            'tanggal_lahir' => 'date',
            'alamat' => 'required|string',
            'jurusan_id' => 'required|integer',
            'kelas_id' => 'required|integer',
            'tahun_ajar_id' => 'required|integer',
        ]);

        Siswa::create($ValidatedData);

        return redirect()->route('siswa.index')->with('action', 'tambah');
    }

    public function show(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('Siswa.show', compact('siswa'));
    }

    public function edit(string $id)
    {
        $jurusan = Jurusan::all();
        $kelas = Kelas::all();
        $tahun_ajar = TahunAjar::all();
        $siswa = Siswa::findOrfail($id);

        return view('Siswa.edit', compact('siswa', 'kelas', 'jurusan', 'tahun_ajar'));
    }

    public function update(Request $request, string $id)
    {
        $siswa = Siswa::findOrFail($id);

        $ValidatedData = $request->validate([
            'nisn' => 'required|string',
            'nama_lengkap' => 'required|string',
            'jenis_kelamin' => 'required|string',
            'tanggal_lahir' => 'date',
            'alamat' => 'required|string',
            'jurusan_id' => 'required|integer',
            'kelas_id' => 'required|integer',
            'tahun_ajar_id' => 'required|integer',
        ]);

        $siswa->update($ValidatedData);

        return redirect()->route('siswa.index')->with('action', 'edit');
    }

    public function destroy(string $id)
    {
        $siswa = Siswa::findOrfail($id);
        $siswa->delete();

        return redirect()->route('siswa.index')->with('action', 'hapus');
    }
}
