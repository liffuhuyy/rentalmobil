<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/alpinejs" defer></script>

    <title>GoRenK - Rental Kendaraan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html {
            scroll-behavior: smooth;
        }

        .modal-hidden {
            opacity: 0;
            transform: translateY(80px);
            transition: all 0.4s ease;
        }

        .modal-show {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body class="font-sans bg-[#0f172a] text-gray-100">

    {{-- Navbar --}}
    <header class="bg-[#1e293b]/90 backdrop-blur-md fixed top-0 left-0 right-0 z-50 shadow-lg">
        <div class="max-w-7xl mx-auto flex items-center justify-between p-4">
            <h1 class="text-2xl font-bold text-yellow-400">GoRenK</h1>

            {{-- Navigasi utama – hanya tampil di halaman home --}}
            @if (!request()->routeIs('kendaraan.semua'))
                <nav class="hidden md:flex items-center space-x-6">
                    <a href="#beranda" class="hover:text-yellow-400 transition">Beranda</a>
                    <a href="#mobil" class="hover:text-yellow-400 transition">Daftar kendaraan</a>
                    <a href="#tentang" class="hover:text-yellow-400 transition">Tentang</a>
                    <a href="#kontak" class="hover:text-yellow-400 transition">Kontak</a>
                </nav>
            @endif

            {{-- Tombol login --}}
            <div class="flex items-center">
                <button id="btnLogin"
                    class="bg-yellow-500 text-black font-semibold px-4 py-2 rounded-lg hover:bg-yellow-400 transition">
                    Masuk
                </button>
            </div>
        </div>
    </header>

    {{-- Modal Konfirmasi Login --}}
    <div id="modalBackdrop"
        class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 transition-opacity duration-300">
        <div id="modalBox"
            class="bg-[#1e293b] rounded-2xl shadow-2xl p-6 w-80 text-center transform transition-all duration-500 modal-hidden border border-yellow-500/30">
            <h3 class="text-xl font-semibold mb-3 text-yellow-400">Konfirmasi Login</h3>
            <p class="text-gray-300 mb-6">Apakah Anda ingin melakukan login?</p>
            <div class="flex justify-center gap-4">
                <button id="btnYa"
                    class="bg-yellow-500 text-black font-semibold px-4 py-2 rounded-lg hover:bg-yellow-400 transition">
                    Ya
                </button>
                <button id="btnBatal"
                    class="bg-gray-700 text-gray-100 px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                    Batal
                </button>
            </div>
        </div>
    </div>

    <main class="pt-20">
        @yield('content')
    </main>

    <footer class="bg-[#0f172a] text-gray-400 py-6 mt-16 border-t border-gray-700">
        <div class="max-w-7xl mx-auto text-center">
            <p>&copy; {{ date('Y') }} <span class="text-yellow-400 font-semibold">GoRenK</span>. All rights
                reserved.</p>
        </div>
    </footer>
    @yield('popup')
    @yield('script')

    {{-- Script Modal Login --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnLogin = document.getElementById('btnLogin');
            const modalBackdrop = document.getElementById('modalBackdrop');
            const modalBox = document.getElementById('modalBox');
            const btnYa = document.getElementById('btnYa');
            const btnBatal = document.getElementById('btnBatal');

            btnLogin.addEventListener('click', () => {
                modalBackdrop.classList.remove('hidden');
                setTimeout(() => {
                    modalBox.classList.remove('modal-hidden');
                    modalBox.classList.add('modal-show');
                }, 10);
            });

            function closeModal() {
                modalBox.classList.remove('modal-show');
                modalBox.classList.add('modal-hidden');
                setTimeout(() => {
                    modalBackdrop.classList.add('hidden');
                }, 400);
            }

            btnBatal.addEventListener('click', closeModal);
            btnYa.addEventListener('click', () => {
                closeModal();
                window.location.href = "{{ route('login') }}";
            });

            modalBackdrop.addEventListener('click', (e) => {
                if (e.target === modalBackdrop) closeModal();
            });
        });
    </script>

</body>

</html>
