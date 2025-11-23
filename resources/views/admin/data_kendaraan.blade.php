@extends('admin.layouts.admin_layout')

@section('content')
    <div>
        <h1 class="text-3xl font-bold text-gray-800 mb-4">Data Kendaraan</h1>
        <p class="text-gray-600">Halaman untuk mengelola data kendaraan akan segera hadir.</p>
    </div>

    <div x-data="kendaraanPage()" class="bg-white p-6 rounded-lg shadow-md mt-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">

            <!-- FORM SEARCH + FILTER -->
            <form action="{{ route('admin.data_kendaraan') }}" method="GET" class="flex items-center space-x-2">

                <!-- SEARCH INPUT -->
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kendaraan..."
                    class="border border-gray-300 rounded-md px-4 py-2 w-64 focus:outline-none focus:ring-2 focus:ring-green-500">

                <!-- FILTER KATEGORI -->
                <select name="kategori"
                    class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id }}" @if (request('kategori') == $k->id) selected @endif>
                            {{ $k->nama_kategori }} - {{ $k->jenis }}
                        </option>
                    @endforeach
                </select>

                <!-- BUTTON SUBMIT -->
                <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-md transition">
                    Cari
                </button>

            </form>

            <!-- BUTTON TAMBAH -->
            <button @click="openAdd = true"
                class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md transition">
                Tambah Kendaraan
            </button>
        </div>


        <!-- TABLE -->
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200">
                <thead>
                    <tr>
                        <th class="px-6 py-3 border-b bg-gray-50 text-left text-sm font-semibold">No</th>
                        <th class="px-6 py-3 border-b bg-gray-50 text-left text-sm font-semibold">Foto</th>
                        <th class="px-6 py-3 border-b bg-gray-50 text-left text-sm font-semibold">Merek</th>
                        <th class="px-6 py-3 border-b bg-gray-50 text-left text-sm font-semibold">Nama</th>
                        <th class="px-6 py-3 border-b bg-gray-50 text-left text-sm font-semibold">Kategori</th>
                        <th class="px-6 py-3 border-b bg-gray-50 text-left text-sm font-semibold">Status</th>
                        <th class="px-6 py-3 border-b bg-gray-50 text-left text-sm font-semibold text-center">Deskripsi</th>
                        <th class="px-6 py-3 border-b bg-gray-50 text-left text-sm font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kendaraan as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 border-b">
                                {{ ($kendaraan->currentPage() - 1) * $kendaraan->perPage() + $loop->iteration }}
                            </td>
                            <td class="px-6 py-4 border-b">
                                <img src="{{ asset('foto_kendaraan/' . $item->foto) }}" alt="Foto" class="w-20 h-12">
                            </td>
                            <td class="px-6 py-4 border-b">{{ $item->merek }}</td>
                            <td class="px-6 py-4 border-b">{{ $item->nama_kendaraan }}</td>
                            <td class="px-6 py-4 border-b">{{ $item->kategori->nama_kategori }}</td>
                            <td class="px-6 py-4 border-b">{{ ucfirst($item->status) }}</td>
                            <td class="px-6 py-4 border-b text-center">
                                <button @click="openDeskripsi = true; deskripsiText = `{{ $item->deskripsi }}`"
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded">
                                    Lihat
                                </button>

                            </td>
                            <td class="px-6 py-4 border-b text-center">
                                <div class="flex justify-center items-center space-x-2">

                                    <!-- EDIT -->
                                    <button
                                        @click="
                                            openEdit = true;
                                            form = {{ json_encode($item) }};
                                        "
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white p-2 rounded">
                                        <i data-feather="edit" class="w-4 h-4"></i>
                                    </button>

                                    <!-- DELETE -->
                                    <button @click="openDelete = true; deleteId = '{{ $item->id }}'"
                                        class="bg-red-500 hover:bg-red-600 text-white p-2 rounded">
                                        <i data-feather="trash-2" class="w-4 h-4"></i>
                                    </button>

                                </div>
                            </td>
                        </tr>
                    @endforeach
                    <!--belum ada data-->
                    @if ($kendaraan->isEmpty())
                        <tr>
                            <td colspan="8" class="px-6 py-4 text-center text-gray-500">Belun ada data yang ditemukan.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- ==== MODAL TAMBAH ===== -->
        <div x-show="openAdd" x-transition
            class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-40 z-50">
            <div @click.away="openAdd = false" class="bg-white rounded-lg shadow-lg w-96 p-6">
                <h2 class="text-xl font-semibold mb-4">Tambah Kendaraan</h2>

                <form method="POST" action="{{ route('admin.data_kendaraan.store') }}" enctype="multipart/form-data">
                    @csrf

                    <label>Foto</label>
                    <input type="file" name="foto" class="w-full border px-3 py-2 rounded mb-3">

                    <label>Merek</label>
                    <input type="text" name="merek" class="w-full border px-3 py-2 rounded mb-3">

                    <label>Nama Kendaraan</label>
                    <input type="text" name="nama_kendaraan" class="w-full border px-3 py-2 rounded mb-3">

                    <label>Kategori</label>
                    <select name="id_kategori" class="w-full border px-3 py-2 rounded mb-3">
                        @foreach ($kategori as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kategori }} - {{ $k->jenis }}</option>
                        @endforeach
                    </select>

                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="w-full border px-3 py-2 rounded mb-3"></textarea>

                    <div class="flex justify-end space-x-2">
                        <button type="button" @click="openAdd=false" class="bg-gray-300 px-4 py-2 rounded">Batal</button>
                        <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <div x-show="openDeskripsi" x-transition
            class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-40 z-50">
            <div @click.away="openDeskripsi=false" class="bg-white rounded-lg shadow-lg w-96 p-6">
                <h2 class="text-xl font-semibold mb-4">Deskripsi Kendaraan</h2>

                <p class="text-gray-700 mb-4" x-text="deskripsiText"></p>

                <div class="flex justify-end">
                    <button @click="openDeskripsi=false" class="bg-gray-300 px-4 py-2 rounded">Tutup</button>
                </div>
            </div>
        </div>

        <!-- ==== MODAL EDIT ===== -->
        <div x-show="openEdit" x-transition
            class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-40 z-50">
            <div @click.away="openEdit = false" class="bg-white rounded-lg shadow-lg w-96 p-6">
                <h2 class="text-xl font-semibold mb-4">Edit Kendaraan</h2>

                <form method="POST" :action="'/admin/data-kendaraan/' + form.id" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <label>Foto</label>
                    <input type="file" name="foto" class="w-full border px-3 py-2 rounded mb-3">

                    <label>Merek</label>
                    <input type="text" name="merek" x-model="form.merek"
                        class="w-full border px-3 py-2 rounded mb-3">

                    <label>Nama Kendaraan</label>
                    <input type="text" name="nama_kendaraan" x-model="form.nama_kendaraan"
                        class="w-full border px-3 py-2 rounded mb-3">

                    <label>Kategori</label>
                    <select name="id_kategori" x-model="form.id_kategori" class="w-full border px-3 py-2 rounded mb-3">
                        @foreach ($kategori as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kategori }} - {{ $k->jenis }}</option>
                        @endforeach
                    </select>


                    <label>Deskripsi</label>
                    <textarea name="deskripsi" x-model="form.deskripsi" class="w-full border px-3 py-2 rounded mb-3"></textarea>

                    <div class="flex justify-end space-x-2">
                        <button type="button" @click="openEdit=false"
                            class="bg-gray-300 px-4 py-2 rounded">Batal</button>
                        <button class="bg-yellow-600 text-white px-4 py-2 rounded">Update</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ==== MODAL DELETE ===== -->
        <div x-show="openDelete" x-transition
            class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-40 z-50">
            <div @click.away="openDelete=false" class="bg-white rounded-lg shadow-lg w-96 p-6">
                <h3 class="text-lg font-semibold mb-4">Konfirmasi Hapus</h3>
                <p class="text-gray-600 mb-4">Anda y akin ingin menghapus data Kendaraan ini?</p>

                <form :action="'/admin/data-kendaraan/' + deleteId" method="POST">
                    @csrf
                    @method('DELETE')

                    <div class="flex justify-center space-x-3">
                        <button type="button" @click="openDelete=false"
                            class="bg-gray-300 px-4 py-2 rounded">Batal</button>
                        <button class="bg-red-600 text-white px-4 py-2 rounded">Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => feather.replace());

        function kendaraanPage() {
            return {
                openAdd: false,
                openEdit: false,
                openDelete: false,
                openDeskripsi: false,

                deskripsiText: "",

                search: "",
                filterKategori: "",

                deleteId: null,

                form: {
                    id: '',
                    merek: '',
                    nama_kendaraan: '',
                    id_kategori: '',
                    deskripsi: '',
                }
            }
        }
    </script>
@endsection
