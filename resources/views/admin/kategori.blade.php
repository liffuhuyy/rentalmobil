@extends('admin.layouts.admin_layout')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-4">Kelola Kategori</h1>
    <p class="text-gray-600">Kelola data kategori untuk detail mobil.</p>

    {{-- CDN untuk Feather Icons --}}
    <script src="https://unpkg.com/feather-icons"></script>

    <div x-data="kategoriPage()" class="bg-white p-6 rounded-lg shadow-md mt-6">

        {{-- Header & Pencarian --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
            <form method="GET" action="{{ route('admin.kategori') }}" class="flex items-center space-x-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Kategori..."
                    class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                <button type="submit"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-md transition">Cari</button>
            </form>

            <button @click="openAdd = true"
                class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md transition">
                Tambah Kategori
            </button>
        </div>

        {{-- Table --}}
        <table class="min-w-full bg-white border border-gray-200">
            <thead>
                <tr>
                    <th class="px-6 py-3 border-b bg-gray-50 text-left text-sm font-semibold text-gray-700">No</th>
                    <th class="px-6 py-3 border-b bg-gray-50 text-left text-sm font-semibold text-gray-700">Kategori</th>
                    <th class="px-6 py-3 border-b bg-gray-50 text-left text-sm font-semibold text-gray-700">Jenis</th>
                    <th class="px-6 py-3 border-b bg-gray-50 text-center text-sm font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategori as $item)
                    <tr>
                        <td class="px-6 py-4 border-b text-sm text-gray-700">
                            {{ ($kategori->currentPage() - 1) * $kategori->perPage() + $loop->iteration }}
                        </td>
                        <td class="px-6 py-4 border-b text-sm text-gray-700">{{ $item->nama_kategori }}</td>
                        <td class="px-6 py-4 border-b text-sm text-gray-700">{{ $item->jenis }}</td>
                        <td class="flex justify-center px-6 py-4 border-b text-sm text-gray-700 space-x-2">

                            {{-- Tombol Edit --}}
                            <button
                                @click="
                                    openEdit = true;
                                    form.id = '{{ $item->id }}';
                                    form.nama_kategori = '{{ $item->nama_kategori }}';
                                    form.jenis = '{{ $item->jenis }}';
                                "
                                class="bg-yellow-500 hover:bg-yellow-600 text-white p-2 rounded-md transition">
                                <i data-feather="edit" class="w-4 h-4"></i>
                            </button>
                            {{-- Tombol Hapus --}}
                            <button @click="openDelete = true; deleteId = {{ $item->id }};"
                                class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-md transition" title="Hapus">
                                <i data-feather="trash-2" class="w-4 h-4"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada data yang ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $kategori->links() }}
        </div>

        <!-- ===================== MODAL TAMBAH ===================== -->
        <div x-show="openAdd" class="fixed inset-0 bg-black bg-opacity-40 flex justify-center items-center z-50">
            <div @click.away="openAdd = false" class="bg-white rounded-lg p-6 w-96">
                <h2 class="text-xl font-semibold mb-4">Tambah Kategori</h2>

                <form method="POST" action="{{ route('admin.kategori.store') }}">
                    @csrf

                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="w-full border px-3 py-2 rounded mb-3">

                    <label>Jenis</label>
                    <input type="text" name="jenis" class="w-full border px-3 py-2 rounded mb-3">

                    <div class="flex justify-end gap-2">
                        <button @click="openAdd = false" type="button"
                            class="bg-gray-400 px-4 py-2 rounded text-white">Batal</button>
                        <button class="bg-blue-600 px-4 py-2 rounded text-white">Simpan</button>
                    </div>
                </form>
            </div>
        </div>


        <!-- ===================== MODAL EDIT ===================== -->
        <div x-show="openEdit" class="fixed inset-0 bg-black bg-opacity-40 flex justify-center items-center z-50">
            <div @click.away="openEdit = false" class="bg-white rounded-lg p-6 w-96">
                <h2 class="text-xl font-semibold mb-4">Edit Kategori</h2>

                <form method="POST" :action="`/admin/kategori/${form.id}`">
                    @csrf
                    @method('PUT')

                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori" x-model="form.nama_kategori"
                        class="w-full border px-3 py-2 rounded mb-3">

                    <label>Jenis</label>
                    <input type="text" name="jenis" x-model="form.jenis" class="w-full border px-3 py-2 rounded mb-3">

                    <div class="flex justify-end gap-2">
                        <button @click="openEdit = false" type="button"
                            class="bg-gray-400 px-4 py-2 rounded text-white">Batal</button>
                        <button class="bg-yellow-500 px-4 py-2 rounded text-white">Update</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ========== MODAL DELETE ========== --}}
        <div x-show="openDelete" x-transition x-cloak
            class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-40 z-50">
            <div class="bg-white rounded-lg shadow-lg p-6 w-80">
                <h3 class="text-lg font-semibold mb-4 text-gray-800">Konfirmasi Hapus</h3>
                <p class="text-gray-600 mb-4">Apakah Anda yakin ingin menghapus data ini?</p>

                <div class="flex justify-end space-x-2">
                    <button @click="openDelete = false"
                        class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">
                        Batal
                    </button>

                    <form :action="`/admin/kategori/${deleteId}`" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => feather.replace());

        function kategoriPage() {
            return {
                openAdd: false,
                openEdit: false,
                openDelete: false,

                deleteId: null,

                form: {
                    id: '',
                    nama_kategori: '',
                    jenis: '',
                },

                editKategori(data) {
                    this.form.id = data.id;
                    this.form.nama_kategori = data.nama_kategori;
                    this.form.jenis = data.jenis;
                    this.openEdit = true;
                },

                confirmDelete(id) {
                    this.deleteId = id;
                    this.openDelete = true;
                }
            }
        }
    </script>
@endsection
