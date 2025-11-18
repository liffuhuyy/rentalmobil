<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class HomeController
{
    public function index()
    {
        // Ambil semua file gambar di folder storage/mobil
        $files = File::files(storage_path('app/public/mobil'));

        $images = [];

        foreach ($files as $file) {
            $images[] = asset('storage/mobil/' . $file->getFilename());
        }

        return view('home', compact('images'));
    }
}
