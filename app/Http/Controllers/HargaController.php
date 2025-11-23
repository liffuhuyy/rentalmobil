<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Harga;
use App\Models\Kendaraan;

class HargaController
{
    public function index(Request $request)
    {
        $query = Harga::with('kendaraan');

        // Search by kendaraan/merek
        if ($request->search) {
            $query->whereHas('kendaraan', function ($q) use ($request) {
                $q->where('nama_kendaraan', 'like', '%' . $request->search . '%')
                    ->orWhere('merek', 'like', '%' . $request->search . '%');
            });
        }

        $harga = $query->orderBy('tanggal_berlaku', 'DESC')->paginate(10);
        $kendaraan = Kendaraan::whereDoesntHave('harga')->get();
        $kendaraan_all = Kendaraan::all();

        return view('admin.harga', compact('harga', 'kendaraan', 'kendaraan_all'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kendaraan' => 'required',
            'harga_perhari' => 'required|numeric',
            'tanggal_berlaku' => 'required|date',
        ]);

        Harga::create($request->all());

        return back()->with('success', 'Harga berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'harga_perhari' => 'required|numeric',
            'tanggal_berlaku' => 'required|date',
        ]);

        $harga = Harga::findOrFail($id);

        // HANYA update field harga & tanggal
        $harga->update([
            'harga_perhari' => $request->harga_perhari,
            'tanggal_berlaku' => $request->tanggal_berlaku,
        ]);

        return back()->with('success', 'Harga berhasil diperbarui');
    }


    public function destroy($id)
    {
        Harga::destroy($id);
        return back()->with('success', 'Harga berhasil dihapus');
    }
}
