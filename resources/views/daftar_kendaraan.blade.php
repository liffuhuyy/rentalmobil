@extends('layouts.app')

@section('content')
    <section class="bg-[#1e293b] py-16">
        <div class="max-w-7xl mx-auto px-6">

            <h2 class="text-3xl font-bold text-yellow-400 mb-10 text-center">
                Semua Kendaraan
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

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

                                <button onclick="showLoginWarning()"
                                    class="w-full bg-yellow-500 text-black font-semibold py-3 rounded-lg hover:bg-yellow-400 transition">
                                    <i class="fas fa-calendar-check mr-2"></i>Sewa Sekarang
                                </button>
                            @else
                                {{-- Tidak ada harga → Belum tersedia --}}
                                <p class="text-red-400 mb-5">Belum ada harga</p>
                                <button
                                    class="w-full bg-gray-600 text-gray-300 font-semibold py-3 rounded-lg cursor-not-allowed">
                                    <i class="fas fa-times-circle mr-2"></i>Tidak Tersedia
                                </button>
                            @endif

                        </div>
                    </div>
                @endforeach

            </div>

            <div class="mt-10">
                {{ $kendaraan->links() }}
            </div>
        </div>
        <div class="mt-10 text-center">
            <a href="{{ route('home') }}">
                <button class="bg-yellow-500 hover:bg-yellow-400 text-black font-semibold px-6 py-2 rounded-lg">
                    Kembali ke Beranda
                </button>
            </a>
        </div>

        <div id="loginWarning"
            class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center hidden z-[9999]">
            <div class="bg-white p-5 rounded-xl shadow-xl max-w-sm w-full animate-[fadeIn_0.3s]">
                <h3 class="text-xl font-semibold text-red-600 mb-3">Sewa gagal</h3>

                <p class="text-gray-700 text-sm mb-4">
                    Anda harus login terlebih dahulu untuk melakukan penyewaan.
                </p>

                <a href="{{ route('login') }}">
                    <button class="w-full py-2 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700">
                        Login Sekarang
                    </button>
                </a>

                <button onclick="document.getElementById('loginWarning').classList.add('hidden')"
                    class="w-full py-2 mt-2 bg-gray-400 text-black rounded-lg font-semibold hover:bg-gray-500">
                    Batal
                </button>
            </div>
        </div>

        <script>
            function showLoginWarning() {
                document.getElementById('loginWarning').classList.remove('hidden');
            }
        </script>
    </section>
@endsection
