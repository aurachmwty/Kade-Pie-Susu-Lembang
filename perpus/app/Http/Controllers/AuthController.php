<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    // 1. REGISTER PELANGGAN
    public function simpanRegister(Request $request)
    {
        // 1. Simpan ke database (Tabel Pelanggan)
        DB::table('pelanggan')->insert([
            'nama'           => $request->nama,
            'alamat'         => $request->alamat,
            'email'          => $request->email,
            'whatsapp'       => $request->whatsapp,
            'password'       => Hash::make($request->password), 
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        // 2. Arahkan ke halaman login dengan informasi sukses
        return redirect('/login')->with('success', 'Daftar akun berhasil!');
    }

    // 2. LOGIN PELANGGAN
   public function prosesLoginPelanggan(Request $request)
    {
        // 1. Cari data pelanggan berdasarkan email
        $user = DB::table('pelanggan')->where('email', $request->email)->first();

        if ($user) {
            // 2. Cek apakah password cocok
            if (Hash::check($request->password, $user->password)) {
                
                // --- BAGIAN UPDATE: MENYIMPAN ID KE SESSION ---
                Session::put('login_pelanggan', true);
                Session::put('id_pelanggan', $user->id); // <--- BARIS WAJIB: Agar ID terbawa otomatis
                Session::put('nama_pelanggan', $user->nama);
                Session::put('email_pelanggan', $user->email);
                // ----------------------------------------------
                
                return redirect('/dashboard-pelanggan'); 
            } else {
                return redirect()->back()->with('error', 'Password salah, silakan coba lagi.');
            }
        } else {
            return redirect()->back()->with('error', 'Akun tidak ditemukan. Silakan daftar terlebih dahulu.');
        }
    }

    // 3. LOGIN MITRA (Update: Menggunakan Hash::check untuk keamanan)
    public function prosesLoginMitra(Request $request)
    {
        $mitra = DB::table('mitra')->where('mitra_id', $request->mitra_id)->first();

        if ($mitra) {
            // Kita gunakan Hash::check karena tadi data di SQL dimasukkan dalam bentuk terenkripsi
            if (Hash::check($request->password, $mitra->password)) {
                
                Session::put('login_mitra', true);
                Session::put('id_mitra', $mitra->mitra_id);
                Session::put('toko', $mitra->nama_toko);

                return redirect('/dashboard-mitra');
            } else {
                return redirect()->back()->with('error', 'Password salah!');
            }
        } else {
            return redirect()->back()->with('error', 'ID Mitra tidak terdaftar!');
        }
    }

    // --- 4. LOGIN ADMIN (Pintu Khusus) ---
    public function prosesLoginAdmin(Request $request)
    {
        // 1. Ambil data admin dari tabel 'admin'
        $admin = DB::table('admin')->where('username', $request->username)->first();

        // 2. Cek apakah admin ada dan password (hash) cocok
        if ($admin && Hash::check($request->password, $admin->password)) {
            
            // 3. Buat Session agar bisa masuk ke halaman index
            Session::put('login_admin', true);
            Session::put('nama_admin', $admin->nama_lengkap);
            Session::put('role_admin', $admin->role); // Simpan role admin ke session

            // 4. REDIRECT ke URL dashboard (Sesuai yang ada di web.php)
            return redirect('/index-admin'); 
            
        } else {
            // 5. Jika gagal, balik ke halaman login (/admin) dengan pesan error
            return redirect('/admin')->with('error', 'Username atau Password salah!');
        }
    }


    // 5. LOGOUT WEB
    public function logout()
    {
        // Menghapus semua session yang ada
        Session::flush();

        // Melempar kembali ke halaman pilih akses atau index
        return redirect('/pilih-akses')->with('sukses', 'Kamu telah berhasil keluar.');
    }

    // 5. LOGOUT ADMIN
    public function logoutAdmin()
    {
        // Menghapus semua session yang ada
        Session::flush();

        // Melempar kembali ke halaman pilih akses atau index
        return redirect('/admin')->with('sukses', 'Kamu telah berhasil keluar.');
    }
    
}
