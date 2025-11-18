<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataKendaraanController
{
    public function index()
    {
        return view('admin.data_kendaraan');
    }
}
