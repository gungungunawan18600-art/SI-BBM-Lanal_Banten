<?php

namespace App\Http\Controllers; 

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller; // Pastikan ini sudah ditambahkan

class ProfileController extends Controller
{
    // Metode edit untuk menampilkan form (sudah ada)
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }
    
    /**
     * Update data profil pengguna.
     * Menggunakan ProfileUpdateRequest untuk validasi.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        // 1. Mengisi (fill) model user dengan data yang sudah divalidasi
        // Perhatikan bahwa ProfileUpdateRequest sudah divalidasi secara otomatis.
        $request->user()->fill($request->validated());
        
        // 2. Jika email diubah, kita harus mereset status verifikasi email
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }
        
        // 3. Simpan perubahan ke database
        $request->user()->save();
        
        // 4. Redirect kembali ke halaman edit dengan pesan sukses
        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }
    
    // ... (Metode destroy dan lainnya)
}