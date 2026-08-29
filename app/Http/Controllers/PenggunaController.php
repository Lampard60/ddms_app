<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $pengguna = User::orderBy('name')->paginate(10);

        return view('pengguna.index', compact('pengguna'));
    }

    public function create(): View
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        return view('pengguna.create');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', Rules\Password::defaults()],
            'role' => ['required', 'in:admin,pengguna,approver'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => 'aktif',
        ]);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function show(User $pengguna): View
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('pengguna.show', compact('pengguna'));
    }

    public function edit(User $pengguna): View
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('pengguna.edit', compact('pengguna'));
    }

    public function update(Request $request, User $pengguna): RedirectResponse
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $pengguna->id],
            'password' => ['nullable', Rules\Password::defaults()],
            'role' => ['required', 'in:admin,pengguna,approver'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'status' => $request->status,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $pengguna->update($data);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $pengguna): RedirectResponse
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        
        // Cegah admin menghapus dirinya sendiri
        if (auth()->id() === $pengguna->id) {
            return redirect()->route('pengguna.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $pengguna->delete();

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}