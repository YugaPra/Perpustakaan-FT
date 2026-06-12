<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Mengambil total seluruh member di database untuk card statistik
        $totalMembers = User::count();

        // Query mengambil data member dengan fitur pencarian nama atau email
        $members = User::when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        // Sesuaikan nama view dengan lokasi file blade Anda (misal: admin.members)
        return view('admin.members', compact('members', 'totalMembers'));
    }
}