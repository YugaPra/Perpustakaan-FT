<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class SettingsController extends Controller
{
   public function index()
    {
        $user = Auth::user();

        $settings = [
            'denda'             => Setting::where('key', 'denda')->value('value') ?? 5000,
            'durasi_pinjam'     => Setting::where('key', 'durasi_pinjam')->value('value') ?? 14,
            'notifikasi_email'  => Setting::where('key', 'notifikasi_email')->value('value') ?? 1,
            'mode_pemeliharaan' => Setting::where('key', 'mode_pemeliharaan')->value('value') ?? 0,
            'last_updated'      => Setting::latest('updated_at')->first()?->updated_at?->diffForHumans() ?? '—',
        ];

        return view('admin.setings', compact('user', 'settings'));
    }

    // ← METHOD 2: untuk PATCH /setings
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user->name  = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        Setting::updateOrCreate(['key' => 'denda'],             ['value' => $request->denda]);
        Setting::updateOrCreate(['key' => 'durasi_pinjam'],     ['value' => $request->durasi_pinjam]);
        Setting::updateOrCreate(['key' => 'notifikasi_email'],  ['value' => $request->has('notifikasi_email') ? 1 : 0]);
        Setting::updateOrCreate(['key' => 'mode_pemeliharaan'], ['value' => $request->has('mode_pemeliharaan') ? 1 : 0]);

        return redirect()->back()->with('success', 'Pengaturan berhasil disimpan!');
    }
}