<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::all();
        return view('siswa.index', compact('siswas'));
    }

    public function create()
    {
        return view('siswa.create');
    }

    // store
    public function store(Request $request)
    {
        $request->validate([
            'nama_siswa' => 'required',
            'kelas' => 'required',
            'ekstrakurikuler' => 'required',
            'hari_latihan' => 'required',
            'status_keaktifan' => 'required',
        ]);

        Siswa::create($request->all());

        return redirect('/')
            ->with('success', 'Data berhasil ditambahkan');
    }

    // edit
    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('siswa.edit', compact('siswa'));
    }

    // update
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_siswa' => 'required',
            'kelas' => 'required',
            'ekstrakurikuler' => 'required',
            'hari_latihan' => 'required',
            'status_keaktifan' => 'required',
        ]);

        $siswa = Siswa::findOrFail($id);

        $siswa->update($request->all());

        return redirect('/')
            ->with('success', 'Data berhasil diupdate');
    }

    // delete
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);

        $siswa->delete();

        return redirect('/')
            ->with('success', 'Data berhasil dihapus');
    }
}