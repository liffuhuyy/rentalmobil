<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kendaraan;

class SewaController
{
    public function index($id)
    {
        $kendaraan = Kendaraan::findOrFail($id);

        return view('customer.beranda', compact('kendaraan'));
    }
}
