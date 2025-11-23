<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Models\Kendaraan;

class HomeController
{
    public function beranda()
    {
        // Ambil semua file gambar di folder storage/mobil
        $files = File::files(storage_path('app/public/mobil'));

        $images = [];

        foreach ($files as $file) {
            $images[] = asset('storage/mobil/' . $file->getFilename());
        }
        $kendaraan = Kendaraan::with('harga')->limit(4)->get();

        return view('customer.beranda', compact('images', 'kendaraan'));
    }

    public function index()
    {
        // Ambil semua file gambar di folder storage/mobil
        $files = File::files(storage_path('app/public/mobil'));

        $images = [];

        foreach ($files as $file) {
            $images[] = asset('storage/mobil/' . $file->getFilename());
        }
        $kendaraan = Kendaraan::with('harga')->limit(4)->get();

        return view('home', compact('images', 'kendaraan'));
    }

    public function semuaKendaraan()
    {
        $kendaraan = Kendaraan::with('harga')->paginate(12);

        return view('daftar_kendaraan', compact('kendaraan'));
    }
}
