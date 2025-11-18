<nav class="bg-white shadow-md px-6 py-4 flex justify-between items-center sticky top-0 z-30 transition-all duration-300"
    :class="{ 'ml-0': !sidebarOpen, 'ml-60': sidebarOpen }">

    {{-- Tombol Sidebar --}}
    <button @click="sidebarOpen = !sidebarOpen" class="text-gray-600 focus:outline-none hover:text-gray-800">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
            class="w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>

    <h1 class="text-lg font-semibold text-gray-800">Dashboard Admin</h1>

    <div class="flex items-center space-x-6">
        {{-- Jam & Tanggal --}}
        <div class="text-right">
            <p class="text-gray-700 text-sm font-semibold" x-text="time"></p>
            <p class="text-gray-500 text-xs" x-text="date"></p>
        </div>

        {{-- User Info & Logout --}}
        <div class="flex items-center space-x-3">
            <span class="text-gray-700 font-medium">{{ Auth::user()->name }}</span>
            <button @click="showLogoutModal = true"
                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded-md text-sm font-medium transition">
                Logout
            </button>
        </div>
    </div>
</nav>
