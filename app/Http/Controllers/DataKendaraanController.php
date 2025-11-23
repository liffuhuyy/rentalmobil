<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kendaraan;
use App\Models\Kategori;

class DataKendaraanController
{
    public function index(Request $request)
    {
        $query = Kendaraan::with('kategori');

        // Search
        if ($request->search) {
            $query->where('nama_kendaraan', 'like', '%' . $request->search . '%')
                ->orWhere('merek', 'like', '%' . $request->search . '%');
        }

        // Filter kategori
        if ($request->kategori) {
            $query->where('id_kategori', $request->kategori);
        }

        $kendaraan = $query->paginate(10);
        $kategori = Kategori::all();

        return view('admin.data_kendaraan', compact('kendaraan', 'kategori'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'merek' => 'required',
            'nama_kendaraan' => 'required',
            'id_kategori' => 'required',
            'foto' => 'image|nullable',
        ]);

        $fotoName = null;
        if ($request->hasFile('foto')) {
            $fotoName = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('foto_kendaraan'), $fotoName);
        }

        Kendaraan::create([
            'merek' => $request->merek,
            'nama_kendaraan' => $request->nama_kendaraan,
            'id_kategori' => $request->id_kategori,
            'foto' => $fotoName,
            'deskripsi' => $request->deskripsi,
        ]);

        return back()->with('success', 'Kendaraan berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $kendaraan = Kendaraan::findOrFail($id);

        $request->validate([
            'merek' => 'required',
            'nama_kendaraan' => 'required',
            'id_kategori' => 'required',
            'foto' => 'image|nullable',
        ]);

        $fotoName = $kendaraan->foto;

        if ($request->hasFile('foto')) {
            $fotoName = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('foto_kendaraan'), $fotoName);
        }

        $kendaraan->update([
            'merek' => $request->merek,
            'nama_kendaraan' => $request->nama_kendaraan,
            'id_kategori' => $request->id_kategori,
            'foto' => $fotoName,
            'deskripsi' => $request->deskripsi,
        ]);

        return back()->with('success', 'Kendaraan berhasil diubah');
    }

    public function destroy($id)
    {
        Kendaraan::destroy($id);
        return back()->with('success', 'Kendaraan berhasil dihapus');
    }
}
