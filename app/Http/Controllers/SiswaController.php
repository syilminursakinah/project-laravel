<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Kelas;

class SiswaController extends Controller
{
    public function index()
    {
        $data = Siswa::with('kelas')->get();
        return view('siswa.index', compact('data'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        return view('siswa.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nisn'           => 'required|unique:siswa,nisn',
            'id_kelas'       => 'required',
            'nama'           => 'required',
            'jenis_kelamin'  => 'required|in:L,P',
            'alamat'         => 'required',
            'no_hp'          => 'required',
        ]);

        Siswa::create($validated);

        return redirect()->route('siswa.index')
            ->with('success', 'Siswa berhasil ditambahkan');
    }

    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        $kelas = Kelas::all();

        return view('siswa.edit', compact('siswa', 'kelas'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nisn'           => 'required|unique:siswa,nisn,' . $id,
            'id_kelas'       => 'required',
            'nama'           => 'required',
            'jenis_kelamin'  => 'required|in:L,P',
            'alamat'         => 'required',
            'no_hp'          => 'required',
        ]);

        Siswa::findOrFail($id)->update($validated);

        return redirect()->route('siswa.index')
            ->with('success', 'Siswa berhasil diupdate');
    }

    public function destroy($id)
    {
        Siswa::findOrFail($id)->delete();

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus');
    }
}
