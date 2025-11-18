<!DOCTYPE html>
<html lang="id" x-data="{ sidebarOpen: false, showLogoutModal: false, time: '', date: '' }" x-init="setInterval(() => {
    const now = new Date();
    time = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    date = now.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
}, 1000);">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') | CaRent</title>

    @vite('resources/css/app.css')
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://unpkg.com/feather-icons"></script>
</head>

<body class="bg-gray-100 flex overflow-hidden">

    {{-- Sidebar --}}
    @include('admin.layouts.sidebar')

    {{-- Main Content --}}
    <div class="flex flex-col flex-1 min-h-screen transition-all duration-300 ease-in-out"
        :class="{ 'ml-0': !sidebarOpen, 'ml-1': sidebarOpen }">

        {{-- Navbar --}}
        @include('admin.layouts.navbar')

        {{-- Content --}}
        <main class="p-6 transition-all duration-300 ease-in-out"
            :class="{ 'ml-0': !sidebarOpen, 'ml-64': sidebarOpen }">
            @yield('content')
        </main>
    </div>

    {{-- Logout Modal --}}
    <div x-show="showLogoutModal" x-transition.opacity
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-lg w-80 p-6 text-center">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Konfirmasi Logout</h2>
            <p class="text-gray-600 mb-6">Apakah Anda yakin ingin melakukan logout?</p>
            <div class="flex justify-center space-x-4">
                <button @click="showLogoutModal = false"
                    class="px-4 py-2 rounded-md bg-gray-300 hover:bg-gray-400 text-gray-800">
                    Batal
                </button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="px-4 py-2 rounded-md bg-yellow-500 hover:bg-yellow-600 text-white font-medium">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Notifikasi Global --}}
    <div x-data="{
        show: {{ session('success') || session('error') ? 'true' : 'false' }},
        type: '{{ session('success') ? 'success' : (session('error') ? 'error' : '') }}'
    }" x-init="if (show) setTimeout(() => show = false, 3500)" x-show="show" x-transition.opacity
        class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-40 z-50">
        <div x-show="type === 'success'" x-transition.scale
            class="bg-white rounded-lg shadow-xl p-6 text-center w-80 border-l-8 border-green-500">
            <svg class="mx-auto w-12 h-12 text-green-500 mb-3" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9 12l2 2l4 -4m5 2a9 9 0 11-18 0a9 9 0 0118 0z" />
            </svg>
            <h2 class="text-lg font-semibold text-green-700">Berhasil!</h2>
            <p class="text-gray-600 mt-1">{{ session('success') }}</p>
            <button @click="show = false"
                class="mt-4 px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-md">Tutup</button>
        </div>

        <div x-show="type === 'error'" x-transition.scale
            class="bg-white rounded-lg shadow-xl p-6 text-center w-80 border-l-8 border-red-500">
            <svg class="mx-auto w-12 h-12 text-red-500 mb-3" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856C18.07 19 19 18.07 19 16.938V7.062C19 5.93 18.07 5 16.938 5H7.062C5.93 5 5 5.93 5 7.062v9.876C5 18.07 5.93 19 7.062 19z" />
            </svg>
            <h2 class="text-lg font-semibold text-red-700">Gagal!</h2>
            <p class="text-gray-600 mt-1">{{ session('error') }}</p>
            <button @click="show = false"
                class="mt-4 px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-md">Tutup</button>
        </div>
    </div>

</body>

</html>
