@extends('admin.layouts.admin_layout')

@section('content')
    <div>
        <h1 class="text-3xl font-bold text-gray-800 mb-4">Manajemen Harga</h1>
        <p class="text-gray-600">Halaman untuk mengelola data Harga Kendaraan untuk disewakan.</p>
    </div>

    <div x-data="hargaPage()" class="bg-white p-6 rounded-lg shadow-md mt-6">

        <!-- SEARCH + BUTTON TAMBAH -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">

            <form method="GET" action="{{ route('admin.harga') }}" class="flex items-center space-x-2">
                <input type="text" name="search" placeholder="Cari kendaraan..." value="{{ request('search') }}"
                    class="border px-4 py-2 rounded-md focus:ring-2 focus:ring-green-500">
                <button class="bg-yellow-500 text-white px-4 py-2 rounded-md hover:bg-yellow-600">
                    Cari
                </button>
            </form>

            <button @click="openAdd = true" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md">
                Tambah Harga
            </button>
        </div>

        <!-- TABLE -->
        <div class="overflow-x-auto">
            <table class="min-w-full border">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="px-6 py-3 border-b bg-gray-50 text-left text-sm font-semibold text-gray-700">No</th>
                        <th class="px-6 py-3 border-b bg-gray-50 text-left text-sm font-semibold text-gray-700">Kendaraan
                        </th>
                        <th class="px-6 py-3 border-b bg-gray-50 text-left text-sm font-semibold text-gray-700">Harga / Hari
                        </th>
                        <th class="px-6 py-3 border-b bg-gray-50 text-left text-sm font-semibold text-gray-700">Tanggal
                            Berlaku</th>
                        <th class="px-6 py-3 border-b bg-gray-50 text-left text-sm font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($harga as $item)
                        <tr>
                            <td class="px-6 py-4 border-b text-sm text-gray-700">
                                {{ ($harga->currentPage() - 1) * $harga->perPage() + $loop->iteration }}
                            </td>
                            <td class="px-6 py-4 border-b text-sm text-gray-700">
                                {{ $item->kendaraan->merek }} - {{ $item->kendaraan->nama_kendaraan }}
                            </td>
                            <td class="px-6 py-4 border-b text-sm text-gray-700">Rp
                                {{ number_format($item->harga_perhari, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 border-b text-sm text-gray-700">{{ $item->tanggal_berlaku }}</td>
                            <td class="px-6 py-4 border-b text-center">

                                <button @click="openEdit = true; form = {{ json_encode($item) }}"
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white p-2 rounded-md transition">
                                    <i data-feather="edit" class="w-4 h-4"></i>
                                </button>

                                <button @click="openDelete = true; deleteId = '{{ $item->id }}'"
                                    class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-md transition">
                                    <i data-feather="trash-2" class="w-4 h-4"></i>
                                </button>

                            </td>
                        </tr>
                    @endforeach
                    @if ($harga->isEmpty())
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belun ada data yang
                                ditemukan.
                            </td>
                        </tr>
                    @endif
                </tbody>

            </table>
        </div>

        <!-- MODAL TAMBAH -->
        <div x-show="openAdd" class="fixed inset-0 bg-black bg-opacity-40 flex justify-center items-center z-50">
            <div class="bg-white p-6 rounded-lg w-96" @click.away="openAdd=false">
                <h2 class="text-xl font-semibold mb-4">Tambah Harga</h2>

                <form action="{{ route('admin.harga.store') }}" method="POST">
                    @csrf

                    <label>Kendaraan</label>
                    <select name="id_kendaraan" class="w-full border px-3 py-2 rounded mb-3">
                        @foreach ($kendaraan as $k)
                            <option value="{{ $k->id }}">{{ $k->merek }} - {{ $k->nama_kendaraan }}</option>
                        @endforeach
                    </select>

                    <label>Harga Per Hari</label>
                    <input type="number" name="harga_perhari" class="w-full border px-3 py-2 rounded mb-3">

                    <label>Tanggal Berlaku</label>
                    <input type="date" name="tanggal_berlaku" class="w-full border px-3 py-2 rounded mb-3">

                    <div class="flex justify-end space-x-2">
                        <button type="button" @click="openAdd=false" class="bg-gray-300 px-4 py-2 rounded">
                            Batal
                        </button>
                        <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL EDIT -->
        <div x-show="openEdit" class="fixed inset-0 bg-black bg-opacity-40 flex justify-center items-center z-50">
            <div class="bg-white p-6 rounded-lg w-96" @click.away="openEdit=false">

                <h2 class="text-xl font-semibold mb-4">Edit Harga</h2>

                <form :action="'/admin/harga/' + form.id" method="POST">
                    @csrf
                    @method('PUT')

                    <label>Kendaraan</label>
                    <input type="text" class="w-full border px-3 py-2 rounded mb-3 cursor-not-allowed"
                        value="@foreach ($kendaraan_all as $k) {{ $k->merek }} - {{ $k->nama_kendaraan }} @endforeach"
                        readonly>

                    <label>Harga Per Hari</label>
                    <input type="number" name="harga_perhari" x-model="form.harga_perhari"
                        class="w-full border px-3 py-2 rounded mb-3">

                    <label>Tanggal Berlaku</label>
                    <input type="date" name="tanggal_berlaku" x-model="form.tanggal_berlaku"
                        class="w-full border px-3 py-2 rounded mb-3">

                    <div class="flex justify-end space-x-2">
                        <button type="button" @click="openEdit=false" class="bg-gray-300 px-4 py-2 rounded">
                            Batal
                        </button>
                        <button class="bg-yellow-600 text-white px-4 py-2 rounded">Update</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL DELETE -->
        <div x-show="openDelete" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center">
            <div class="bg-white p-6 rounded-lg w-96" @click.away="openDelete=false">

                <h3 class="text-lg font-semibold mb-4">Yakin ingin menghapus?</h3>

                <form :action="'/admin/harga/' + deleteId" method="POST">
                    @csrf
                    @method('DELETE')

                    <div class="flex justify-end space-x-3">
                        <button type="button" @click="openDelete=false"
                            class="bg-gray-300 px-4 py-2 rounded">Batal</button>
                        <button class="bg-red-600 text-white px-4 py-2 rounded">Hapus</button>
                    </div>
                </form>

            </div>
        </div>

    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            feather.replace(); // render ikon Feather
        });

        function hargaPage() {
            return {
                openAdd: false,
                openEdit: false,
                openDelete: false,
                deleteId: null,
                form: {}
            }
        }
    </script>
@endsection
