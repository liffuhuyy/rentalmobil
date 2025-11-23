@extends('customer.layouts.app')
@section('content')
    <section id="beranda" class="max-w-7xl mx-auto mb-12">
        <div class="bg-gradient-to-r from-yellow-500/20 to-yellow-600/10 rounded-2xl p-8 border border-yellow-500/30">
            {{-- Judul Selamat Datang --}}
            <h2 class="text-3xl md:text-4xl font-bold mb-3">Selamat Datang, {{ Auth::user()->name }}! 👋</h2>
            <p class="text-gray-300 text-lg">Temukan kendaraan terbaik untuk perjalanan Anda</p>
        </div>
    </section>

    {{-- Filter & Search --}}
    <section class="max-w-7xl mx-auto mb-8">
        <div class="bg-[#1e293b] rounded-xl p-6 shadow-xl border border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-2 text-gray-300">Cari Kendaraan</label>
                    <div class="relative">
                        <input type="text" placeholder="Nama mobil..."
                            class="w-full bg-[#0f172a] border border-gray-600 rounded-lg px-4 py-2 pl-10 focus:border-yellow-500 focus:outline-none">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2 text-gray-300">Jenis Transmisi</label>
                    <select
                        class="w-full bg-[#0f172a] border border-gray-600 rounded-lg px-4 py-2 focus:border-yellow-500 focus:outline-none">
                        <option>Semua</option>
                        <option>Manual</option>
                        <option>Automatic</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2 text-gray-300">Kapasitas</label>
                    <select
                        class="w-full bg-[#0f172a] border border-gray-600 rounded-lg px-4 py-2 focus:border-yellow-500 focus:outline-none">
                        <option>Semua</option>
                        <option>2-4 Orang</option>
                        <option>5-7 Orang</option>
                        <option>8+ Orang</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2 text-gray-300">Harga</label>
                    <select
                        class="w-full bg-[#0f172a] border border-gray-600 rounded-lg px-4 py-2 focus:border-yellow-500 focus:outline-none">
                        <option>Semua</option>
                        <option>
                            < Rp 300.000</option>
                        <option>Rp 300.000 - 500.000</option>
                        <option>> Rp 500.000</option>
                    </select>
                </div>
            </div>
        </div>
    </section>

    {{-- Daftar Mobil --}}
    <section class="max-w-7xl mx-auto mb-16">
        <h3 class="text-2xl font-bold mb-6 flex items-center">
            <i class="fas fa-car text-yellow-400 mr-3"></i>
            Kendaraan Tersedia
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {{-- Card Mobil --}}
            @foreach ($kendaraan as $k)
                <div class="bg-[#1e293b] rounded-xl overflow-hidden shadow-xl border border-gray-700 card-hover">
                    <div class="relative">
                        <img src="{{ asset('foto_kendaraan/' . $k->foto) }}" alt="{{ $k->nama_kendaraan }}"
                            class="w-full h-48 object-cover">

                        {{-- Badge Status --}}
                        @php
                            if ($k->status == 'pending') {
                                $badgeColor = 'bg-yellow-500';
                                $badgeText = 'Pending';
                            } elseif ($k->harga) {
                                $badgeColor = 'bg-green-500';
                                $badgeText = 'Tersedia';
                            } else {
                                $badgeColor = 'bg-red-500';
                                $badgeText = 'Belum Tersedia';
                            }
                        @endphp

                        <span
                            class="absolute top-3 right-3 {{ $badgeColor }} text-white text-xs font-bold px-3 py-1 rounded-full">
                            {{ strtoupper($badgeText) }}
                        </span>
                    </div>

                    <div class="p-5">

                        <h4 class="text-xl font-bold mb-1">{{ $k->merek }} - {{ $k->nama_kendaraan }}</h4>

                        @if ($k->status == 'pending')
                            {{-- Pending → Tidak bisa disewa --}}
                            <button
                                class="w-full bg-gray-500 text-white font-semibold py-3 rounded-lg cursor-not-allowed opacity-70">
                                <i class="fas fa-clock mr-2"></i> Dalam Proses (Pending)
                            </button>
                        @elseif ($k->harga)
                            {{-- Ada harga → Tersedia --}}
                            <div class="flex items-center justify-between mb-3">
                                <div>
                                    <p class="text-2xl font-bold text-yellow-400">
                                        Rp {{ number_format($k->harga->harga_perhari, 0, ',', '.') }}
                                    </p>
                                    <p class="text-xs text-gray-400">Per Hari</p>
                                </div>
                            </div>

                            <a href="/sewa/{{ $k->id }}">
                                <button
                                    class="w-full bg-yellow-500 text-black font-semibold py-3 rounded-lg hover:bg-yellow-400 transition">
                                    <i class="fas fa-calendar-check mr-2"></i>Sewa Sekarang
                                </button>
                            </a>
                        @else
                            {{-- Tidak ada harga → Belum tersedia --}}
                            <button
                                class="w-full bg-gray-600 text-gray-300 font-semibold py-3 rounded-lg cursor-not-allowed">
                                <i class="fas fa-times-circle mr-2"></i>Tidak Tersedia
                            </button>
                        @endif

                    </div>
                </div>
            @endforeach
    </section>
@endsection
