<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class ProfileController extends Controller
{
    // Hitung poin berdasarkan total belanja (setiap Rp 1.000 = 1 poin)
    private function hitungPoin($total_belanja)
    {
        return (int) round($total_belanja / 1000);
        
        // Tambahkan poin dari feedback yang sudah dikirim
    $jumlah_feedback = DB::table('feedback')->where('pelanggan_id', $id_pelanggan)->count();
    $poin_feedback = $jumlah_feedback * 10; // samakan dengan $poin_bonus_feedback di PesananController

    return $poin_belanja + $poin_feedback;
    }

    // Tentukan level member berdasarkan poin
    private function levelMember($poin)
    {
        if ($poin >= 5000) {
            return [
                'level'  => 'PLATINUM',
                'warna'  => 'linear-gradient(135deg, #4a4a6a, #8b7fc7)',
                'badge'  => '#8b7fc7',
                'min'    => 5000,
                'next'   => null,
                'label_next' => null,
                'benefit' => [
                    'Diskon 10% setiap pesanan',
                    'Free ongkir radius 20km',
                    'Priority order & custom packaging',
                    'Akses promo eksklusif lebih awal',
                ],
            ];
        } elseif ($poin >= 2000) {
            return [
                'level'  => 'GOLD',
                'warna'  => 'linear-gradient(135deg, #d35400, #f39c12)',
                'badge'  => '#f39c12',
                'min'    => 2000,
                'next'   => 5000,
                'label_next' => 'Platinum',
                'benefit' => [
                    'Diskon 5% setiap pesanan',
                    'Free ongkir radius 10km',
                    'Birthday surprise gift',
                    'Akses promo member Gold',
                ],
            ];
        } else {
            return [
                'level'  => 'SILVER',
                'warna'  => 'linear-gradient(135deg, #636e72, #b2bec3)',
                'badge'  => '#b2bec3',
                'min'    => 0,
                'next'   => 2000,
                'label_next' => 'Gold',
                'benefit' => [
                    'Poin reward setiap transaksi',
                    'Akses promo member Silver',
                ],
            ];
        }
    }

    public function index()
    {
        $id_pelanggan = Session::get('id_pelanggan');
    
        $profil = DB::table('pelanggan')->where('id', $id_pelanggan)->first();
    
        if (!$profil) {
            return redirect('/login')->with('error', 'Sesi tidak valid, silakan login ulang.');
        }
    
        $total_belanja = DB::table('pesanan')
            ->where('id_pelanggan', $id_pelanggan)
            ->where('status', 'Selesai')
            ->sum('total');
    
        // Sekarang ikut menghitung poin dari feedback juga
        $poin_seharusnya = $this->hitungPoin($total_belanja, $id_pelanggan);
        $member_seharusnya = $this->levelMember($poin_seharusnya);
    
        if ($profil->poin != $poin_seharusnya || $profil->status != $member_seharusnya['level']) {
            DB::table('pelanggan')->where('id', $id_pelanggan)->update([
                'poin'   => $poin_seharusnya,
                'status' => $member_seharusnya['level']
            ]);
            $profil->poin = $poin_seharusnya;
            $profil->status = $member_seharusnya['level'];
        }
    
        $member = $member_seharusnya;
    
        $progress = 100;
        if ($member['next']) {
            $range = $member['next'] - $member['min'];
            $gained = $profil->poin - $member['min'];
            $progress = min(100, round(($gained / $range) * 100));
        }
    
        $riwayat = DB::table('pesanan')
            ->where('id_pelanggan', $id_pelanggan)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
    
        return view('pelanggan.profile', compact('profil', 'member', 'progress', 'riwayat', 'total_belanja'));
    }

    public function updateProfil(Request $request)
    {
        $id_pelanggan = Session::get('id_pelanggan');

        $request->validate([
            'nama'      => 'required|string|max:255',
            'whatsapp'  => 'required|string|max:20',
            'alamat'    => 'nullable|string',
            'email' => 'required|email|unique:pelanggan,email,' . session('id_pelanggan'),
        ]);

        DB::table('pelanggan')->where('id', $id_pelanggan)->update([
            'nama'      => $request->nama,
            'whatsapp'  => $request->whatsapp,
            'alamat'    => $request->alamat,
            'email'     => $request->email,
            'updated_at' => now(),
        ]);

        // Update session nama
        Session::put('nama_pelanggan', $request->nama);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function gantiPassword(Request $request)
    {
        $id_pelanggan = Session::get('id_pelanggan');

        $request->validate([
            'password_lama'     => 'required',
            'password_baru'     => 'required|min:6|confirmed',
        ]);

        $user = DB::table('pelanggan')->where('id', $id_pelanggan)->first();

        if (!Hash::check($request->password_lama, $user->password)) {
            return redirect()->back()->with('error_password', 'Password lama tidak sesuai.');
        }

        DB::table('pelanggan')->where('id', $id_pelanggan)->update([
            'password'   => Hash::make($request->password_baru),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success_password', 'Password berhasil diubah!');
    }

}