<aside
    class="bg-gradient-to-b from-gray-900 via-gray-800 to-gray-900 text-gray-200 w-64 min-h-screen p-5 fixed top-0 left-0 transform transition-transform duration-300 ease-in-out z-40 shadow-2xl"
    :class="{ '-translate-x-64': !sidebarOpen }">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-8">
        <div class="flex items-center space-x-2">
            <div
                class="bg-yellow-400 text-gray-900 font-bold text-lg w-8 h-8 flex items-center justify-center rounded-lg shadow">
                G
            </div>
            <h2 class="text-xl font-semibold tracking-wide">Admin</h2>
        </div>

        <button @click="sidebarOpen = false" class="text-gray-400 hover:text-yellow-400 transition focus:outline-none">

        </button>
    </div>

    {{-- Menu --}}
    <ul class="space-y-2 text-gray-300 font-medium">

        {{-- Dashboard --}}
        <ul class="space-y-2 text-gray-300 font-medium">

            {{-- Dashboard --}}
            <li>
                <a href="{{ url('/admin/dashboard') }}"
                    class="flex items-center space-x-3 py-2.5 px-4 rounded-lg transition-all duration-200
                   hover:bg-yellow-500 hover:text-gray-900
                   {{ request()->is('admin/dashboard') ? 'bg-yellow-500 text-gray-900 font-semibold' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6m-6 0H7v10h10V11h-6z" />
                    </svg>
                    <span>Dashboard</span>
                </a>
            </li>

            {{-- Data Kendaraan --}}
            <li>
                <a href="{{ url('/admin/data-kendaraan') }}"
                    class="flex items-center space-x-3 py-2.5 px-4 rounded-lg transition-all duration-200
                   hover:bg-yellow-500 hover:text-gray-900
                   {{ request()->is('admin/data-kendaraan*') ? 'bg-yellow-500 text-gray-900 font-semibold' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 13l1-5h16l1 5M5 18h14a2 2 0 002-2v-3H3v3a2 2 0 002 2zM6 18a2 2 0 100 4 2 2 0 000-4zm12 0a2 2 0 100 4 2 2 0 000-4z" />
                    </svg>
                    <span>Data Kendaraan</span>
                </a>
            </li>

            {{-- Kelola Kategori --}}
            <li>
                <a href="{{ url('/admin/kategori') }}"
                    class="flex items-center space-x-3 py-2.5 px-4 rounded-lg transition-all duration-200
                   hover:bg-yellow-500 hover:text-gray-900
                   {{ request()->is('admin/kategori*') ? 'bg-yellow-500 text-gray-900 font-semibold' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01M7 3h5a2 2 0 012 2v5a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2zM5 13h.01M5 9h5a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zM13 17h.01M13 13h5a2 2 0 012 2v5a2 2 0 01-2 2h-5a2 2 0 01-2-2v-5a2 2 0 012-2z" />
                    </svg>
                    <span>Kelola Kategori</span>
                </a>
            </li>



            {{-- Manajemen Harga --}}
            <li>
                <a href="{{ url('/admin/harga') }}"
                    class="flex items-center space-x-3 py-2.5 px-4 rounded-lg transition-all duration-200
                   hover:bg-yellow-500 hover:text-gray-900
                   {{ request()->is('admin/harga*') ? 'bg-yellow-500 text-gray-900 font-semibold' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4h10M7 20h10" />
                    </svg>
                    <span>Manajemen Harga</span>
                </a>
            </li>


            {{-- Manajemen Sewa/Rental (ganti dari Transaksi) --}}
            <li>
                <a href="{{ url('/admin/transaksi') }}"
                    class="flex items-center space-x-3 py-2.5 px-4 rounded-lg transition-all duration-200
                   hover:bg-yellow-500 hover:text-gray-900
                   {{ request()->is('admin/transaksi*') ? 'bg-yellow-500 text-gray-900 font-semibold' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18v10H3z" />
                    </svg>
                    <span>Manajemen Sewa/Rental</span>
                </a>
            </li>

            {{-- Pembayaran --}}
            <li>
                <a href="{{ url('/admin/pembayaran') }}"
                    class="flex items-center space-x-3 py-2.5 px-4 rounded-lg transition-all duration-200
                   hover:bg-yellow-500 hover:text-gray-900
                   {{ request()->is('admin/pembayaran*') ? 'bg-yellow-500 text-gray-900 font-semibold' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 10h16M4 14h6m-6 4h10" />
                    </svg>
                    <span>Pembayaran</span>
                </a>
            </li>

            {{-- Data User --}}
            <li>
                <a href="{{ url('/admin/data-user') }}"
                    class="flex items-center space-x-3 py-2.5 px-4 rounded-lg transition-all duration-200
                   hover:bg-yellow-500 hover:text-gray-900
                   {{ request()->is('admin/data-user*') ? 'bg-yellow-500 text-gray-900 font-semibold' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M16 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span>Data User</span>
                </a>
            </li>

            {{-- Laporan --}}
            <li>
                <a href="{{ url('/admin/laporan') }}"
                    class="flex items-center space-x-3 py-2.5 px-4 rounded-lg transition-all duration-200
                   hover:bg-yellow-500 hover:text-gray-900
                   {{ request()->is('admin/laporan*') ? 'bg-yellow-500 text-gray-900 font-semibold' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 17v-6m4 6V7m4 10v-4M3 21h18M3 3h18v4H3V3z" />
                    </svg>
                    <span>Laporan</span>
                </a>
            </li>

        </ul>


        {{-- Footer --}}
        <div class="absolute bottom-5 left-0 w-full px-5">
            <div class="border-t border-gray-700 mt-4 pt-4 text-sm text-gray-400">
                <p>© {{ date('Y') }} <span class="text-yellow-400 font-semibold">CaRent</span></p>
            </div>
        </div>
</aside>
