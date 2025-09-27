<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
     //menampilkan data mahasiswa
    public function index()
    {
        $matakuliahs = Matakuliah::orderBy('created_at','DESC') ->get();
        return view('matakuliah.index', compact('matakuliahs'));
    }

    //menampilkan form untuk membuat mahasiswa baru
    public function create()
    {
        return view('matakuliah.create');
    }

     //menyimpan data mahasiswa baru
    public function store(Request $request)
    {
        $request->validate([
            'kode_mk' => 'required|string|max:20|unique:matakuliahs',
            'nama_mk' => 'required|string|max:255',
            'sks' => 'required|integer',
            'semester' => 'required|integer',
        ]);

        Matakuliah::create($request->all());

        return redirect()->route('matakuliah.index')
        ->with('success', 'Data berhasil ditambahkan!');
    }
public function edit($id)
{
    $matakuliah = Matakuliah::findOrFail($id);
    return view('matakuliah.edit', compact('matakuliah'));
}

public function update(Request $request, $id)
{
    $matakuliah = Matakuliah::findOrFail($id);
    $matakuliah->update($request->all());

    return redirect()->route('matakuliah.index')->with('success', 'Data berhasil diupdate.');
}
public function destroy($id)
{
    $matakuliah = Matakuliah::findOrFail($id);
    $matakuliah->delete();

    return redirect()->route('matakuliah.index')->with('success', 'Data berhasil dihapus.');
}
}
