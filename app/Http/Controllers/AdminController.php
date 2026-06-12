<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    // 1. Tampilkan halaman daftar anggota
    public function members()
    {
        $members = User::where('role', 'mahasiswa')->latest()->get();
        $totalMembers = $members->count();
        return view('admin.members', compact('members', 'totalMembers'));
    }

    // 2. Tampilkan form TAMBAH anggota (Mengatasi Error "createMember")
    public function createMember()
    {
        return view('admin.addMember');
    }

    // 3. Simpan data anggota BARU
    public function storeMember(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'mahasiswa',
            'status' => 'active',
        ]);

        return redirect('/members')->with('success', 'Mahasiswa baru berhasil ditambahkan!');
    }

    // 4. Tampilkan form EDIT anggota
    public function editMember($id)
    {
        $member = User::findOrFail($id);
        return view('admin.editMember', compact('member')); 
    }

    // 5. Simpan perubahan EDIT anggota
    public function updateMember(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$id,
        ]);

        $member = User::findOrFail($id);
        $member->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect('/members')->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    // 6. Ubah status Aktif / Banned
    public function toggleStatus($id)
    {
        $member = User::findOrFail($id);
        
        if ($member->status === 'banned') {
            $member->update(['status' => 'active']);
        } else {
            $member->update(['status' => 'banned']);
        }

        return back()->with('success', 'Status anggota diperbarui!');
    }
}