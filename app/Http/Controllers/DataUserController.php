<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class DataUserController
{
    public function index(Request $request)
    {
        $query = User::query();

        // Fitur pencarian
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('id', 'desc')->paginate(10)->withQueryString();

        return view('admin.data_user', compact('users'));
    }

    /**
     * Generate password sementara dan kembalikan plaintext-nya sekali
     */
    public function generateTempPassword(User $user)
    {
        $tempPassword = Str::random(10);

        $user->update([
            'password' => Hash::make($tempPassword),
        ]);

        return response()->json([
            'status' => 'success',
            'temporary_password' => $tempPassword,
            'message' => 'Password sementara berhasil dibuat. Berikan ke user untuk login dan ganti segera.'
        ]);
    }

    /**
     * Form tambah user
     */
    public function create()
    {
        return view('admin.data_user.create');
    }

    /**
     * Simpan user baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:admin,customer,owner',
        ]);

        try {
            // Pastikan model User punya $fillable untuk fields ini
            $user = \App\Models\User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
                'role'     => $validated['role'],
            ]);
        } catch (\Throwable $e) {
            Log::error('User store error: ' . $e->getMessage());
            return redirect()->back()->withInput()->withErrors(['error' => 'Terjadi kesalahan server saat menyimpan data.']);
        }

        return redirect()->route('admin.index')->with('success', 'User baru berhasil ditambahkan!');
    }


    /**
     * Form edit user
     */
    public function edit(User $user)
    {
        return view('admin.data_user.edit', compact('user'));
    }

    /**
     * Update data user
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role'  => 'required|in:admin,customer,owner',
        ]);

        $user = User::findOrFail($id);

        $user->name  = $validated['name'];
        $user->email = $validated['email'];
        $user->role  = $validated['role'];

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.index')->with('success', 'User berhasil diperbarui!');
    }

    /**
     * Hapus user
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.index')->with('success', 'User berhasil dihapus.');
    }
}
