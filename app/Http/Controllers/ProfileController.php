<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // Method lain yang sudah ada...

    public function updatePhoto(Request $request)
{
    $request->validate([
        'profile_photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'  // ubah jadi profile_photo
    ]);

    $user = Auth::user();

    if ($request->hasFile('profile_photo')) {  // ubah jadi profile_photo
        // Hapus foto lama jika ada
        if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        // Upload foto baru
        $path = $request->file('profile_photo')->store('photos', 'public');
        $user->profile_photo = $path;
        $user->save();

        return redirect()->back()->with('success', 'Foto profil berhasil diperbarui!');
    }

    return redirect()->back()->with('error', 'Tidak ada foto yang diupload!');
}
}