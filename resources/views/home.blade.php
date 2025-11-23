@extends('layouts.app')

@section('content')
    {{-- Hero Section --}}
    <section id="beranda" class="relative bg-gradient-to-r from-[#0f172a] to-[#1e293b] text-gray-100">
        <div class="max-w-7xl mx-auto px-6 py-24 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-2 text-yellow-400">Sewa Kendaraan Mewah, Nyaman & Murah</h1>
            <p class="text-lg text-gray-300">
                Nikmati perjalanan tanpa batas dengan armada terbaik dan pelayanan premium
                dari <span class="text-yellow-400 font-semibold">GoRenK (Go Rental Kendaraan)</span>.
            </p>
        </div>

        <!-- =============== SLIDER FOTO MOBIL =============== -->
        <div x-data="carousel({ images: {{ json_encode($images) }} })" class="max-w-2xl mx-auto px-8 pb-15">

            <div class="relative h-72 md:h-[300px] overflow-hidden rounded-xl shadow-xl">

                <!-- Gambar -->
                <template x-for="(img, index) in images" :key="index">
                    <img :src="img" x-show="current === index" x-transition.opacity.duration.500ms
                        class="w-full h-72 md:h-[300px] object-cover absolute inset-0">
                </template>

                <!-- Tombol kiri -->
                <button @click="prev()"
                    class="absolute top-1/2 left-5 -translate-y-1/2 bg-black bg-opacity-40 text-white p-3 rounded-full hover:bg-opacity-60 z-10">
                    ‹
                </button>

                <!-- Tombol kanan -->
                <button @click="next()"
                    class="absolute top-1/2 right-5 -translate-y-1/2 bg-black bg-opacity-40 text-white p-3 rounded-full hover:bg-opacity-60 z-10">
                    ›
                </button>

            </div>

            <!-- Indicator -->
            <div class="flex justify-center mt-4 space-x-2">
                <template x-for="(img, index) in images" :key="'indicator-' + index">
                    <div @click="current = index" class="w-3 h-3 rounded-full cursor-pointer"
                        :class="current === index ? 'bg-yellow-400' : 'bg-gray-500'"></div>
                </template>
            </div>

        </div>
    </section>

    <section id="mobil" class="bg-[#1e293b] py-16">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-3xl font-bold  text-center text-yellow-400 mb-10">Kendaraan Tersedia</h2>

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

            <div class="mt-10 text-center">
                <a href="{{ route('kendaraan.semua') }}">
                    <button class="bg-yellow-500 hover:bg-yellow-400 text-black font-semibold px-6 py-2 rounded-lg">
                        Lihat Semua Kendaraan
                    </button>
                </a>
            </div>

        </div>
    </section>


    {{-- Section Tentang --}}
    <section id="tentang" class="bg-[#0f172a] py-16">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold text-yellow-400 mb-4">Tentang Kami</h2>
            <p class="text-gray-300 max-w-2xl mx-auto">
                <span class="text-yellow-400 font-semibold">GoRenk</span> menyediakan layanan sewa kendaraan terpercaya yang
                menawarkan berbagai pilihan kendaraan mewah, murah dan nyaman untuk memenuhi kebutuhan
                perjalanan Anda. Dengan pelayanan prima dan armada terbaik, kami berkomitmen
                untuk memberikan pengalaman berkendara yang tak terlupakan.
            </p>
        </div>
    </section>

    {{-- Section Kontak --}}
    <section id="kontak" class="bg-[#1e293b] py-16">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold text-yellow-400 mb-4">Kontak Kami</h2>

            <div class="flex justify-center gap-6">
                <!-- WhatsApp -->
                <a href="https://wa.me/6281234567890" target="_blank"
                    class="text-green-500 hover:text-green-400 text-4xl transition transform hover:scale-110"
                    title="Chat via WhatsApp">
                    <i class="fab fa-whatsapp"></i>
                </a>

                <!-- Instagram -->
                <a href="https://www.instagram.com/namainstagramkamu" target="_blank"
                    class="text-pink-500 hover:text-pink-400 text-4xl transition transform hover:scale-110"
                    title="Kunjungi Instagram">
                    <i class="fab fa-instagram"></i>
                </a>

                <!-- Email -->
                <a href="mailto:info@GoRenK.com"
                    class="text-blue-400 hover:text-blue-300 text-4xl transition transform hover:scale-110"
                    title="Kirim Email">
                    <i class="fas fa-envelope"></i>
                </a>
            </div>
        </div>
    </section>
@section('popup')
    <div id="loginWarning" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center hidden z-[9999]">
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
@endsection
@section('script')
    <script>
        function showLoginWarning() {
            document.getElementById('loginWarning').classList.remove('hidden');
        }
    </script>
    <script>
        function carousel({
            images
        }) {
            return {
                images,
                current: 0,
                interval: null,
                next() {
                    this.current = (this.current +
                        1) % this.images.length;
                },
                prev() {
                    this.current = (this.current - 1 + this.images.length) % this.images.length;
                },
                startAutoSlide() {
                    this.interval = setInterval(() => {
                        this.next();
                    }, 3000); // 3 detik sekali
                },
                init() {
                    this.startAutoSlide();
                }
            };
        }
    </script>
@endsection

@endsection
