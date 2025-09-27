<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
     //menampilkan data mahasiswa
    public function index()
    {
        $mahasiswas = Mahasiswa::orderBy('created_at','DESC') ->get();
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    //menampilkan form untuk membuat mahasiswa baru
    public function create()
    {
        return view('mahasiswa.create');
    }

     //menyimpan data mahasiswa baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:20|unique:mahasiswas',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'prodi' => 'required|string|max:255',
            'tahun_angkatan' => 'required|digits:4|integer',
            'tanggal_lahir' => 'required|date',
        ]);

        Mahasiswa::create($request->all());

        return redirect()->route('mahasiswa.index')
        ->with('success', 'Data berhasil ditambahkan!');
    }
public function edit($id)
{
    $mahasiswa = Mahasiswa::findOrFail($id);
    return view('mahasiswa.edit', compact('mahasiswa'));
}

public function update(Request $request, $id)
{
    $mahasiswa = Mahasiswa::findOrFail($id);
    $mahasiswa->update($request->all());

    return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil diupdate.');
}
public function destroy($id)
{
    $mahasiswa = Mahasiswa::findOrFail($id);
    $mahasiswa->delete();

    return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil dihapus.');
}

}
