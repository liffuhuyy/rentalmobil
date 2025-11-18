@extends('layouts.app')

@section('content')
    {{-- Hero Section --}}
    <section id="beranda" class="relative bg-gradient-to-r from-[#0f172a] to-[#1e293b] text-gray-100">
        <div class="max-w-7xl mx-auto px-6 py-24 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-2 text-yellow-400">Sewa Kendaraan Mewah, Nyaman & Murah</h1>
            <p class="text-lg text-gray-300">
                Nikmati perjalanan tanpa batas dengan armada terbaik dan pelayanan premium
                dari <span class="text-yellow-400 font-semibold">CaRent</span>.
            </p>
        </div>

        <!-- =============== SLIDER FOTO MOBIL =============== -->
        <div x-data="{
            current: 0,
            images: {{ json_encode($images) }}
        }" class="max-w-2xl mx-auto px-8 pb-15">

            <div class="relative overflow-hidden rounded-xl shadow-xl">

                <!-- Gambar -->
                <template x-for="(img, index) in images" :key="index">
                    <img :src="img" x-show="current === index"
                        class="w-full h-72 md:h-[300px] object-cover transition duration-500">
                </template>

                <!-- Tombol kiri -->
                <button @click="current = (current === 0) ? images.length - 1 : current - 1"
                    class="absolute top-1/2 left-5 -translate-y-1/2 bg-black bg-opacity-40 text-white p-3 rounded-full hover:bg-opacity-60">
                    ‹
                </button>

                <!-- Tombol kanan -->
                <button @click="current = (current === images.length - 1) ? 0 : current + 1"
                    class="absolute top-1/2 right-5 -translate-y-1/2 bg-black bg-opacity-40 text-white p-3 rounded-full hover:bg-opacity-60">
                    ›
                </button>

                <!-- Indicator -->
                <div class="flex justify-center mt-4 space-x-2">
                    <template x-for="(img, index) in images" :key="index">
                        <div @click="current = index" class="w-3 h-3 rounded-full cursor-pointer"
                            :class="current === index ? 'bg-yellow-400' : 'bg-gray-500'"></div>
                    </template>
                </div>

            </div>
        </div>
    </section>

    {{-- Section Mobil --}}
    <section id="mobil" class="bg-[#1e293b] py-16">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold text-yellow-400 mb-10">Kendaraan Tersedia</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-[#0f172a] rounded-xl shadow-lg border border-gray-700 p-4 text-center">
                    <img src="https://via.placeholder.com/300x200" alt="Mobil" class="rounded-lg mb-3 mx-auto">
                    <h3 class="text-lg font-semibold text-yellow-400">Toyota Avanza</h3>
                    <p class="text-gray-400 mb-3">Rp 350.000 / Hari</p>
                    <button
                        class="bg-yellow-500 text-black font-semibold px-4 py-2 rounded-lg hover:bg-yellow-400 transition">
                        Sewa Sekarang
                    </button>
                </div>

                <div class="bg-[#0f172a] rounded-xl shadow-lg border border-gray-700 p-4 text-center">
                    <img src="https://via.placeholder.com/300x200" alt="Mobil" class="rounded-lg mb-3 mx-auto">
                    <h3 class="text-lg font-semibold text-yellow-400">Honda Brio</h3>
                    <p class="text-gray-400 mb-3">Rp 300.000 / Hari</p>
                    <button
                        class="bg-yellow-500 text-black font-semibold px-4 py-2 rounded-lg hover:bg-yellow-400 transition">
                        Sewa Sekarang
                    </button>
                </div>

                <div class="bg-[#0f172a] rounded-xl shadow-lg border border-gray-700 p-4 text-center">
                    <img src="https://via.placeholder.com/300x200" alt="Mobil" class="rounded-lg mb-3 mx-auto">
                    <h3 class="text-lg font-semibold text-yellow-400">Mitsubishi Xpander</h3>
                    <p class="text-gray-400 mb-3">Rp 400.000 / Hari</p>
                    <button
                        class="bg-yellow-500 text-black font-semibold px-4 py-2 rounded-lg hover:bg-yellow-400 transition">
                        Sewa Sekarang
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- Section Tentang --}}
    <section id="tentang" class="bg-[#0f172a] py-16">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold text-yellow-400 mb-4">Tentang Kami</h2>
            <p class="text-gray-300 max-w-2xl mx-auto">
                <span class="text-yellow-400 font-semibold">CaRent</span> menyediakan layanan sewa kendaraan terpercaya yang
                menawarkan berbagai pilihan kendaraan mewah, murah dan nyaman untuk memenuhi kebutuhan
                perjalanan Anda. Dengan pelayanan prima dan armada terbaik, kami berkomitmen
                untuk memberikan pengalaman berkendara yang tak terlupakan.
            </p>
        </div>
    </section>

    {{-- Section Kontak --}}
    <section id="kontak" class="bg-[#1e293b] py-16">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold text-yellow-400 mb-4">Hubungi Kami</h2>
            <p class="text-gray-300 mb-8">Ingin memesan mobil atau bertanya seputar layanan kami?</p>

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
                <a href="mailto:info@carent.com"
                    class="text-blue-400 hover:text-blue-300 text-4xl transition transform hover:scale-110"
                    title="Kirim Email">
                    <i class="fas fa-envelope"></i>
                </a>
            </div>
        </div>
    </section>
@endsection
