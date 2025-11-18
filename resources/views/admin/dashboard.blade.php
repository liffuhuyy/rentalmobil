@extends('admin.layouts.admin_layout')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-3xl font-bold text-gray-800 mb-4">Dashboard Admin</h1>
        <p class="text-gray-600">Selamat datang kembali, <span class="font-semibold">{{ Auth::user()->name }}</span>!</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
            <div class="bg-blue-500 text-white rounded-lg p-5 shadow hover:scale-105 transition">
                <h3 class="text-lg font-semibold">Total Mobil</h3>
                <p class="text-3xl font-bold mt-2">24</p>
            </div>

            <div class="bg-green-500 text-white rounded-lg p-5 shadow hover:scale-105 transition">
                <h3 class="text-lg font-semibold">Total Pelanggan</h3>
                <p class="text-3xl font-bold mt-2">80</p>
            </div>

            <div class="bg-yellow-500 text-white rounded-lg p-5 shadow hover:scale-105 transition">
                <h3 class="text-lg font-semibold">Transaksi Hari Ini</h3>
                <p class="text-3xl font-bold mt-2">12</p>
            </div>
        </div>
    </div>
@endsection
