<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class PengaturanController extends Controller
{
    // ===================== PROFIL =====================
    public function profil()
    {
        $user = Auth::user();
        return view('pengaturan.profil', compact('user'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
            $user->save();
            return back()->with('password_success', 'Password berhasil diganti!');
        }

        $user->save();
        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    // ===================== PREFERENSI =====================
    public function preferensi()
    {
        return view('pengaturan.preferensi');
    }

    public function updatePreferensi(Request $request)
    {
        // Simpan preferensi ke session (atau bisa ke DB kalau mau persistent)
        session([
            'tema' => $request->tema,
            'bahasa' => $request->bahasa,
        ]);

        return back()->with('success', 'Preferensi berhasil disimpan!');
    }

    // ===================== USER MANAGEMENT (ADMIN SAJA) =====================
    public function users()
    {
        $users = User::all();
        return view('pengaturan.users', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,user',
        ]);

        User::create([
            'username' => $request->username,
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
        ]);

        return back()->with('success', 'User baru berhasil ditambahkan!');
    }

    public function deleteUser($id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success', 'User berhasil dihapus!');
    }
}
