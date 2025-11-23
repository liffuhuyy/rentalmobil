@extends('admin.layouts.admin_layout')

@section('content')
    <div x-data="userPage()">

        <h1 class="text-3xl font-bold text-gray-800 mb-4">Data User</h1>
        <p class="text-gray-600">Kelola data user yang terdaftar di sistem.</p>

        <script src="https://unpkg.com/feather-icons"></script>
        <!-- Searchbar & Tambah -->
        <div class="bg-white p-6 rounded-lg shadow-md mt-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                <form action="{{ route('admin.index') }}" method="GET" class="flex items-center space-x-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari user..."
                        class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                    <button type="submit"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-md transition">Cari</button>
                </form>

                <button @click="openAdd = true"
                    class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md transition">Tambah Akun</button>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 border-b bg-gray-50 text-left text-sm font-semibold text-gray-700">No
                            </th>
                            <th class="px-6 py-3 border-b bg-gray-50 text-left text-sm font-semibold text-gray-700">Nama
                            </th>
                            <th class="px-6 py-3 border-b bg-gray-50 text-left text-sm font-semibold text-gray-700">Email
                            </th>
                            <th class="px-6 py-3 border-b bg-gray-50 text-left text-sm font-semibold text-gray-700">Role
                            </th>
                            <th class="px-6 py-3 border-b bg-gray-50 text-left text-sm font-semibold text-gray-700">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 border-b">
                                    {{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}
                                </td>
                                <td class="px-6 py-4 border-b">{{ $user->name }}</td>
                                <td class="px-6 py-4 border-b">{{ $user->email }}</td>
                                <td class="px-6 py-4 border-b">{{ ucfirst($user->role) }}</td>
                                <td class="px-6 py-4 border-b text-center">
                                    <div class="flex justify-center items-center space-x-2">
                                        {{-- Tombol Edit --}}
                                        <button
                                            @click="
                                            openEdit = true;
                                            form.id = '{{ $user->id }}';
                                            form.name = '{{ $user->name }}';
                                            form.email = '{{ $user->email }}';
                                            form.role = '{{ $user->role }}';"
                                            class="bg-yellow-500 hover:bg-yellow-600 text-white p-2 rounded-md transition"
                                            title="Edit User">
                                            <i data-feather="edit" class="w-4 h-4"></i>
                                        </button>

                                        {{-- Tombol Hapus --}}
                                        <button
                                            @click="
                                            openDelete = true;
                                            deleteId = '{{ $user->id }}';"
                                            class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-md transition"
                                            title="Hapus User">
                                            <i data-feather="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                </td>
                        @endforeach
                        <!--belum ada data-->
                        @if ($users->isEmpty())
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belun ada data yang
                                    ditemukan.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- ================= MODAL TAMBAH ================= -->
            <div x-show="openAdd" x-transition
                class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-40 z-50">
                <div @click.away="openAdd = false" class="bg-white rounded-lg shadow-lg w-96 p-6">
                    <h2 class="text-xl font-semibold mb-4">Tambah User</h2>
                    <form method="POST" action="{{ route('admin.data_user.store') }}">
                        @csrf
                        <label class="block mb-2 text-sm font-medium text-gray-700">Nama</label>
                        <input type="text" name="name" class="w-full border px-3 py-2 rounded mb-3"
                            placeholder="Masukkan nama">

                        <label class="block mb-2 text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" class="w-full border px-3 py-2 rounded mb-3"
                            placeholder="Masukkan email">

                        <label class="block mb-2 text-sm font-medium text-gray-700">Password</label>
                        <input type="password" name="password" class="w-full border px-3 py-2 rounded mb-3"
                            placeholder="Masukkan password">

                        <label class="block mb-2 text-sm font-medium text-gray-700">Role</label>
                        <select name="role" class="w-full border px-3 py-2 rounded mb-4">
                            <option value="admin">Admin</option>
                            <option value="customer">Customer</option>
                            <option value="owner">Owner</option>
                        </select>

                        <div class="flex justify-end space-x-2">
                            <button type="button" @click="openAdd = false"
                                class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Batal</button>
                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- ================= MODAL EDIT ================= -->
            <div x-show="openEdit" x-transition
                class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-40 z-50">
                <div @click.away="openEdit = false" class="bg-white rounded-lg shadow-lg w-96 p-6">
                    <h2 class="text-xl font-semibold mb-4">Edit User</h2>
                    <form method="POST" :action="`/admin/data-user/update/${form.id}`">
                        @csrf
                        @method('PUT')

                        <label class="block mb-2 text-sm font-medium text-gray-700">Nama</label>
                        <input type="text" name="name" x-model="form.name"
                            class="w-full border px-3 py-2 rounded mb-3">

                        <label class="block mb-2 text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" x-model="form.email"
                            class="w-full border px-3 py-2 rounded mb-3">

                        <label class="block mb-2 text-sm font-medium text-gray-700">Password</label>
                        <div x-data="{ showPwd: false }" class="relative mb-3">
                            <input :type="showPwd ? 'text' : 'password'" name="password"
                                placeholder="Kosongkan jika tidak diubah" class="w-full border px-3 py-2 rounded pr-10">
                            <button type="button" @click="showPwd = !showPwd"
                                class="absolute right-3 top-2.5 text-gray-500 hover:text-gray-700">
                                <template x-if="!showPwd">
                                    👁️
                                </template>
                                <template x-if="showPwd">
                                    🚫
                                </template>
                            </button>
                        </div>

                        <label class="block mb-2 text-sm font-medium text-gray-700">Role</label>
                        <select name="role" x-model="form.role" class="w-full border px-3 py-2 rounded mb-4">
                            <option value="admin">Admin</option>
                            <option value="customer">Customer</option>
                            <option value="owner">Owner</option>
                        </select>

                        <div class="flex justify-end space-x-2">
                            <button type="button" @click="openEdit = false"
                                class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Batal</button>
                            <button type="submit"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Update</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- ================= MODAL DELETE ================= -->
            <div x-show="openDelete" x-transition
                class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-40 z-50">
                <div class="bg-white rounded-lg shadow-lg p-6 w-80">
                    <h3 class="text-lg font-semibold mb-4">Konfirmasi Hapus</h3>
                    <p class="text-gray-600 mb-4">Yakin ingin menghapus user ini?</p>
                    <div class="flex justify-end space-x-2">
                        <button @click="openDelete = false"
                            class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Batal</button>
                        <form :action="`/admin/data-user/${deleteId}`" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                feather.replace(); // render ikon Feather
            });

            function userPage() {
                return {
                    openAdd: false,
                    openEdit: false,
                    openDelete: false,
                    deleteId: null,
                    form: {
                        id: '',
                        name: '',
                        email: '',
                        role: ''
                    },

                    editUser(user) {
                        this.form.id = user.id;
                        this.form.name = user.name;
                        this.form.email = user.email;
                        this.form.role = user.role;
                        this.openEdit = true;
                    },
                    confirmDelete(id) {
                        this.deleteId = id;
                        this.openDelete = true;
                    },
                };
            }
        </script>
    @endsection
