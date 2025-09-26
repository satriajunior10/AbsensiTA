<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Karyawan;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Menampilkan profil pengguna
     */
    public function show()
    {
        // Ambil data user yang sedang login
        $user = Auth::user();
        
        // Ambil data karyawan terkait
        $karyawan = Karyawan::where('user_id', $user->id)->first();
        
        if (!$karyawan) {
            return redirect()->back()->with('error', 'Data karyawan tidak ditemukan');
        }
        
        return view('profile.show', compact('user', 'karyawan'));
    }

    /**
     * Update profil pengguna
     * Karyawan hanya bisa update email dan password
     */
    public function update(Request $request)
    {
        // Ambil data user yang sedang login
        $user = Auth::user();
        
        // Jika yang mengakses adalah karyawan, hanya update email dan password
        if ($user->role === 'karyawan') {
            $rules = [
                'email' => 'required|email|unique:users,email,' . $user->id,
            ];

            if ($request->filled('password')) {
                $rules['password'] = 'required|min:6|confirmed';
            }

            $request->validate($rules);

            // Update email
            $user->email = $request->email;

            // Update password jika diisi
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

        } else { // Jika yang mengakses adalah HR, dapat update semua data
            // Validasi input untuk HR
            $rules = [
                'email' => 'required|email|unique:users,email,' . $user->id,
            ];

            // Jika password diisi, validasi password
            if ($request->filled('password')) {
                $rules['password'] = 'required|min:6|confirmed';
            }

            // Validasi foto (jika ada foto baru)
            if ($request->hasFile('foto')) {
                $rules['foto'] = 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'; // validasi foto baru
            }
            
            $request->validate($rules);

            // Update email
            $user->email = $request->email;

            // Update password jika diisi
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            // Update foto jika ada
            if ($request->hasFile('foto')) {
                // Hapus foto lama jika ada
                if ($user->foto && file_exists(storage_path('app/public/' . $user->foto))) {
                    Storage::delete('public/' . $user->foto);
                }

                // Upload foto baru
                $foto = $request->file('foto');
                $fotoName = time() . '_' . $foto->getClientOriginalName();
                $fotoPath = $foto->storeAs('fotos', $fotoName, 'public');

                // Simpan path foto baru di user
                $user->foto = $fotoPath;
            }
        }

        // Simpan perubahan user
        $user->save();

        return redirect()->route('profile')->with('success', 'Profil berhasil diperbarui');
    }
}
