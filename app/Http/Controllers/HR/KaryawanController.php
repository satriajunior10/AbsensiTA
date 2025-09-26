<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Karyawan;
use App\Models\User;
use App\Models\Jabatan;

class KaryawanController extends Controller
{
    /**
     * Update data karyawan
     */
    public function update(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);

        // Validasi input
        $request->validate([
            'nik' => 'required|unique:karyawans,nik,' . $id,
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp' => 'required|string',
            'tanggal_masuk' => 'required|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'jabatan_id' => 'required|exists:jabatans,id',
            'email' => 'required|email|unique:users,email,' . $karyawan->user_id,
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        DB::beginTransaction();

        try {
            // Update user
            $user = User::findOrFail($karyawan->user_id);
            $user->name = $request->nama;
            $user->email = $request->email;
            $user->alamat = $request->alamat;
            $user->no_hp = $request->no_hp;

            // Update password jika diisi
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            // Save user data
            $user->save();

            // Update data karyawan
            $karyawan->nik = $request->nik;
            $karyawan->nama = $request->nama;
            $karyawan->alamat = $request->alamat;
            $karyawan->no_hp = $request->no_hp;
            $karyawan->tanggal_masuk = $request->tanggal_masuk;
            $karyawan->jabatan_id = $request->jabatan_id;

            // Save karyawan data
            $karyawan->save();

            DB::commit();

            return redirect()->route('hr.karyawan')->with('success', 'Data karyawan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    /**
     * Update foto karyawan
     */
    public function updateFoto(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);

        // Validasi file foto
        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            // Hapus foto lama jika ada
            if ($karyawan->foto && file_exists(storage_path('app/public/' . $karyawan->foto))) {
                Storage::delete('public/' . $karyawan->foto);
            }

            // Ambil file foto baru
            $foto = $request->file('foto');
            
            // Buat nama foto yang unik dan bersih
            $fotoName = time() . '_' . preg_replace('/\s+/', '_', strtolower($karyawan->nama)) . '.' . $foto->getClientOriginalExtension();

            // Tentukan path untuk menyimpan foto di folder 'public/fotos'
            $fotoPath = $foto->storeAs('fotos', $fotoName, 'public');

            // Simpan path foto baru ke database
            $karyawan->foto = $fotoPath;
            $karyawan->save();

            return redirect()->route('hr.karyawan')->with('success', 'Foto berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }
}
