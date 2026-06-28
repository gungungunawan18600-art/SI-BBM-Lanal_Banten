<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * TAMPILAN PROFIL SAYA
     * Menampilkan profil eksklusif untuk Admin yang sedang login.
     */
    public function index()
    {
        // Pastikan mengambil data dari sesi login terbaru
        $user = Auth::user(); 
        
        return view('users.profile', compact('user'));
    }

    /**
     * UPDATE PROFIL (NAMA, EMAIL, & PASSWORD)
     * Sinkronisasi data langsung ke tabel: tbl_users
     */
    public function update(Request $request, $id_users)  // ← Ubah parameter dari $id jadi $id_users
    {
        // 1. SECURITY GATE: Mencegah manipulasi ID lewat URL
        //    Auth::id() mengambil nilai dari kolom primary key user yang login
        if (Auth::id() != $id_users) {  // ← Ubah $id jadi $id_users
            return redirect()->back()->with('error', 'Peringatan: Akses ditolak!');
        }

        // 2. VALIDASI DATA: Sesuai struktur tbl_users
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:tbl_users,email,' . $id_users . ',id_users',  // ← Ubah format unique
            'password' => 'nullable|min:6|confirmed', // Password opsional saat update
        ], [
            // Pesan Error Kustom (Biar Admin lebih paham)
            'email.unique'       => 'Email tersebut sudah digunakan personel lain.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.min'       => 'Password minimal harus 6 karakter.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // 3. AMBIL DATA USER dengan id_users
            $user = User::findOrFail($id_users);  // ← Ubah $id jadi $id_users
            
            // 4. MAPPING DATA: Format Nama Otomatis Uppercase (Standar Militer)
            $data = [
                'name'  => strtoupper($request->name), 
                'email' => $request->email,
            ];

            // 5. UPDATE PASSWORD: Hanya jika Admin mengisi kolom password
            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            // 6. EKSEKUSI KE DATABASE
            $user->update($data);

            return redirect()->back()
                ->with('success', 'BERHASIL! Profil Anda di tbl_users telah diperbarui.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Sistem Error: ' . $e->getMessage())
                ->withInput();
        }
    }
}