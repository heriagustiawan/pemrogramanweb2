<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::orderBy('created_at','DESC') ->get();
        return view('dosen.index', compact('dosens'));
    }

    //menampilkan form untuk membuat mahasiswa baru
    public function create()
    {
        return view('dosen.create');
    }

    //menyimpan data mahasiswa baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nidn' => 'required|string|max:20|unique:dosens',
            'jabatan' => 'required|in:Dosen,Rektor,Guru Besar',
            'email' => 'required|string|max:50|unique:dosens',
            'telepon' => 'required|string|max:20',
        ]);

        Dosen::create($request->all());

        return redirect()->route('dosen.index')
        ->with('success', 'Data berhasil ditambahkan!');
    }

}
