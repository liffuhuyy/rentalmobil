<!DOCTYPE html>
<html lang="id" x-data="{ showLogoutModal: false }">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/alpinejs" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Beranda - GoRenK Customer</title>
    <style>
        html {
            scroll-behavior: smooth;
        }

        .dropdown-hidden {
            opacity: 0;
            transform: translateY(-10px);
            pointer-events: none;
            transition: all 0.3s ease;
        }

        .dropdown-show {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(234, 179, 8, 0.2);
        }

        .profile-initial {
            background: linear-gradient(135deg, #eab308 0%, #f59e0b 100%);
        }
    </style>
</head>

<body class="font-sans bg-[#0f172a] text-gray-100">

    {{-- Navbar --}}
    <header class="bg-[#1e293b]/90 backdrop-blur-md fixed top-0 left-0 right-0 z-50 shadow-lg">
        <div class="max-w-7xl mx-auto flex items-center justify-between p-4">
            <h1 class="text-2xl font-bold text-yellow-400">GoRenK</h1>

            {{-- Navigasi Customer --}}
            <nav class="hidden md:flex items-center space-x-6">
                <a href="#beranda" class="text-yellow-400 font-semibold transition">Beranda</a>
                <a href="#riwayat" class="hover:text-yellow-400 transition">Riwayat Sewa</a>
                <a href="#pembayaran" class="hover:text-yellow-400 transition">Pembayaran</a>
            </nav>

            {{-- Profile Dropdown --}}
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center space-x-3 focus:outline-none">

                    {{-- Inisial Nama --}}
                    @php
                        $initials = strtoupper(substr(Auth::user()->name, 0, 2));
                    @endphp

                    <div
                        class="profile-initial w-10 h-10 rounded-full flex items-center justify-center text-black font-bold text-sm shadow-lg">
                        {{ $initials }}
                    </div>

                    {{-- Nama User --}}
                    <span class="hidden md:block font-medium">{{ Auth::user()->name }}</span>

                    <i class="fas fa-chevron-down text-sm" :class="{ 'rotate-180': open }"></i>
                </button>

                {{-- Dropdown Menu --}}
                <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 transform scale-95"
                    x-transition:enter-end="opacity-100 transform scale-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 transform scale-100"
                    x-transition:leave-end="opacity-0 transform scale-95"
                    class="absolute right-0 mt-3 w-56 bg-[#1e293b] rounded-xl shadow-2xl border border-yellow-500/30 overflow-hidden">

                    {{-- Profile Info --}}
                    <div class="px-4 py-3 border-b border-gray-700">
                        <p class="text-sm font-semibold text-yellow-400">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-400">{{ Auth::user()->email }}</p>
                    </div>

                    {{-- Menu Items --}}
                    <a href="#profil" class="block px-4 py-3 hover:bg-[#334155] transition flex items-center space-x-3">
                        <i class="fas fa-user text-yellow-400"></i>
                        <span>Profil Saya</span>
                    </a>

                    <hr class="border-gray-700">

                    <button @click="showLogoutModal = true"
                        class="w-full text-left px-4 py-3 hover:bg-red-900/30 transition flex items-center space-x-3 text-red-400">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </div>
            </div>
    </header>

    <main class="pt-24 px-4">
        @yield('content')
    </main>

    <footer class="bg-[#0f172a] text-gray-400 py-6 mt-16 border-t border-gray-700">
        <div class="max-w-7xl mx-auto text-center px-4">
            <p>&copy; 2025 <span class="text-yellow-400 font-semibold">GoRenK</span>. All rights reserved.</p>
        </div>
    </footer>

    {{-- Logout Modal --}}
    <div x-show="showLogoutModal" x-transition.opacity
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-[#1e293b] rounded-xl shadow-lg w-80 p-6 text-center">
            <h2 class="text-xl font-semibold mb-3 text-yellow-400">Konfirmasi Logout</h2>
            <p class="text-gray-300 mb-6">Apakah Anda yakin ingin melakukan logout?</p>
            <div class="flex justify-center space-x-4">
                <button @click="showLogoutModal = false"
                    class="bg-gray-700 text-gray-100 px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                    Batal
                </button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="bg-yellow-500 text-black font-semibold px-4 py-2 rounded-lg hover:bg-yellow-400 transition">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Function untuk generate inisial dari nama
        function generateInitials(name) {
            return name
                .split(' ')
                .map(word => word[0])
                .join('')
                .toUpperCase()
                .substring(0, 2);
        }
    </script>

</body>

</html>
