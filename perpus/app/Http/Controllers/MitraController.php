<?php

namespace App\Http\Controllers;

use App\Models\PesananMitra;
use App\Models\PesananMitraDetail;
use App\Models\ProdukMitra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class MitraController extends Controller
{
    /**
     * SISI MITRA: Menampilkan form order stok grosir
     */
    public function dashboardGrosir()
    {
    $produk = ProdukMitra::all();
    return view('mitra.pesanan_mitra', compact('produk'));
    }

    /**
     * SISI MITRA: Menyimpan pesanan grosir (Sistem Relasi Induk & Detail - 100% DINAMIS)
     */
    public function simpanPesananMitra(Request $request)
    {
        // 1. CEK SESSION (Gatekeeper)
        if (!Session::has('id_mitra')) {
            return redirect('/login-mitra')->with('error', 'Silakan login terlebih dahulu untuk melakukan pemesanan grosir.');
        }

        // 2. AMBIL DATA MITRA DARI DATABASE
        $id_mitra = Session::get('id_mitra');
        $mitra = DB::table('mitra')->where('mitra_id', $id_mitra)->first();

        if (!$mitra) {
            return redirect()->back()->with('error', 'Data profil mitra tidak ditemukan. Silakan login ulang.');
        }

        // 3. LOGIKA PERHITUNGAN PESANAN (DINAMIS DARI DATABASE)
        $semua_produk = DB::table('produk_mitra')->get(); 

        $subtotal = 0;
        $total_qty_seluruhnya = 0;
        $rincian = [];
        $detail_keranjang = []; 
        $ada_yang_dipesan = false;

        foreach ($semua_produk as $produk) {
            // Mengekstrak kata terakhir dari nama produk untuk mendeteksi nama input lama (contoh: qty_cokelat)
            $nama_pecah = explode(' ', strtolower($produk->nama_produk));
            $varian = end($nama_pecah);

            // Deteksi cerdas input dari form (Mendukung array qty[id] atau format lama qty_varian)
            $qty = 0;
            if (is_array($request->qty) && isset($request->qty[$produk->id])) {
                $qty = (int) $request->qty[$produk->id];
            } elseif ($request->has('qty_' . $varian)) {
                $qty = (int) $request->input('qty_' . $varian);
            }

            if ($qty > 0) {
                // Syarat Grosir: Minimal 24 box per varian
                if ($qty < 24) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Produk ' . $produk->nama_produk . ' harus dipesan minimal 24 box.');
                }
                
                // Tiering Price: >= 100 (15rb), 50-99 (16rb)
                $harga = ($qty >= 100) ? 15000 : 16000;
                $subtotal_item = $qty * $harga;
                
                $subtotal += $subtotal_item;
                $total_qty_seluruhnya += $qty; 
                $rincian[] = $produk->nama_produk . " ($qty)";
                $ada_yang_dipesan = true;

                // Masukkan ke keranjang detail relasional
                $detail_keranjang[] = [
                    'produk_mitra_id' => $produk->id, 
                    'harga_satuan'    => $harga,
                    'jumlah'          => $qty,
                    'subtotal'        => $subtotal_item
                ];
            }
        }

        if (!$ada_yang_dipesan) {
            return redirect()->back()->with('error', 'Silakan pilih setidaknya satu produk.');
        }

        // 4. LOGIKA DISKON VOUCHER
        $diskon_voucher = 0;
        $total_bayar = $subtotal;
        
        if (Session::has('diskon_mitra_aktif')) {
            $tipe_potongan   = strtolower(Session::get('tipe_voucher_mitra'));
            $jumlah_potongan = (float) Session::get('diskon_mitra_aktif');
            $min_box         = (int) Session::get('min_belanja_mitra');

            if ($total_qty_seluruhnya >= $min_box) {
                if ($tipe_potongan == 'persen') {
                    $diskon_voucher = ($total_bayar * $jumlah_potongan) / 100;
                } else {
                    $diskon_voucher = $jumlah_potongan;
                }
            } else {
                Session::forget(['kode_voucher_mitra', 'diskon_mitra_aktif', 'tipe_voucher_mitra', 'min_belanja_mitra']);
                return redirect()->back()->withInput()->with('error', 'Pesanan gagal: Jumlah pesanan Anda (' . $total_qty_seluruhnya . ' box) kurang dari syarat minimal promo (' . $min_box . ' box). Silakan cek ulang pesanan Anda.');
            }
        }

        $total_bayar = $total_bayar - $diskon_voucher;
        if ($total_bayar < 0) {
            $total_bayar = 0;
        }

        // 5. SIMPAN DATA KE DATABASE MENGGUNAKAN ELOQUENT & TRANSACTION (INDUK + DETAIL)
        DB::beginTransaction();
        try {
            // A. Simpan ke tabel Induk (pesanan_mitra)
            $pesanan = new PesananMitra();
            $pesanan->no_order     = 'GROSIR-' . strtoupper(Str::random(5));
            $pesanan->id_mitra     = $mitra->mitra_id ?? 0;
            $pesanan->nama_pemilik = $mitra->nama_pemilik;
            $pesanan->alamat       = $mitra->alamat; 
            $pesanan->whatsapp     = $mitra->whatsapp; 
            $pesanan->produk       = implode(", ", $rincian); 
            $pesanan->total        = $total_bayar;
            $pesanan->status       = 'Menunggu Pembayaran';
            $pesanan->kode_voucher_mitra = Session::get('kode_voucher_mitra', null);
            $pesanan->save();

            // B. Simpan ke tabel Detail (pesanan_mitra_detail)
            foreach ($detail_keranjang as $item) {
                $detail = new PesananMitraDetail();
                $detail->pesanan_mitra_id = $pesanan->id;
                $detail->produk_mitra_id  = $item['produk_mitra_id'];
                $detail->harga_satuan     = $item['harga_satuan'];
                $detail->jumlah           = $item['jumlah'];
                $detail->subtotal         = $item['subtotal'];
                $detail->save();
            }

            DB::commit();
            return redirect()->route('halaman.bayar.mitra', $pesanan->id);

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal memproses pesanan: ' . $e->getMessage());
        }
    }

    /**
     * SISI MITRA: Halaman bayar QRIS
     */
    public function halamanBayarMitra($id)
    {
        $pesanan = PesananMitra::with(['detail.produk'])->where('id', $id)->first();
        
        if (!$pesanan) {
            return redirect('/pesanan-mitra')->with('error', 'Data pesanan tidak ditemukan.');
        }

        return view('mitra.bayar_mitra', compact('pesanan'));
    }

    /**
     * SISI MITRA: Upload Bukti Scan QRIS
     */
    public function uploadBuktiMitra(Request $request, $id)
    {
        $request->validate([
            'bukti_transfer' => 'required|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        if ($request->hasFile('bukti_transfer')) {
            if (!File::isDirectory(public_path('gambar/bukti'))) {
                File::makeDirectory(public_path('gambar/bukti'), 0777, true, true);
            }

            $file = $request->file('bukti_transfer');
            $nama_file = 'BUKTI_MITRA_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($_SERVER['DOCUMENT_ROOT'] . '/gambar/bukti', $nama_file);

            DB::table('pesanan_mitra')->where('id', $id)->update([
                'bukti_transfer' => $nama_file,
                'status' => 'Konfirmasi',
                'updated_at' => now()
            ]);

            return redirect()->back()->with('success', 'Bukti transfer berhasil diunggah! Admin akan segera memverifikasi.');
        }

        return redirect()->back()->with('error', 'Gagal mengunggah gambar bukti.');
    }

    /**
     * SISI MITRA: Menampilkan riwayat pesanan milik mitra yang login
     */
    public function riwayatMitra()
    {
        $id_mitra = Session::get('id_mitra');

        if (!$id_mitra) {
            return redirect('/login-mitra')->with('error', 'Sesi berakhir, silakan login kembali.');
        }

        $mitra = DB::table('mitra')->where('mitra_id', $id_mitra)->first();

        if (!$mitra) {
            return redirect('/login-mitra')->with('error', 'Data mitra tidak ditemukan.');
        }

        $riwayat = PesananMitra::with(['detail.produk', 'feedback'])
            ->where('id_mitra', $mitra->mitra_id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('mitra.riwayat_mitra', compact('riwayat', 'mitra'));
    }

    /**
     * SISI ADMIN: Monitoring semua pesanan mitra
     */
    public function indexAdminMitra()
    {
        $semua_pesanan = PesananMitra::with(['detail.produk'])
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('admin.pesanan_mitra_admin', compact('semua_pesanan'));
    }

    /**
     * SISI ADMIN: Update Status
     */
    public function updateStatusMitra(Request $request, $id)
    {
        $request->validate([
            'status' => 'required'
        ]);

        DB::table('pesanan_mitra')->where('id', $id)->update([
            'status' => $request->status,
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Status pesanan mitra berhasil diperbarui!');
    }

    /**
     * SISI MITRA: Menampilkan form Laporan Stok (DINAMIS)
     */
    public function halamanLaporanStok()
    {
        // Panggil master produk untuk di-looping di form
        $produk_mitra = DB::table('produk_mitra')->get();
        return view('mitra.laporan_stok', compact('produk_mitra'));
    }

    /**
     * SISI MITRA: Simpan Laporan Stok
     */
    public function simpanLaporanStok(Request $request)
    {
        DB::beginTransaction();
        try {
            // 1. Simpan tabel induk (Laporan Stok)
            $laporan = new \App\Models\LaporanStok();
            $laporan->mitra_id   = session('id_mitra'); // Sesuaikan dengan session milikmu
            $laporan->catatan    = $request->catatan;
            $laporan->status     = 'Menunggu Penjemputan';
            $laporan->save();

            // 2. Simpan tabel detail dari input array form
            $input_stok = $request->sisa_stok; 

            if ($input_stok && is_array($input_stok)) {
                foreach ($input_stok as $produk_id => $jumlah) {
                    
                    // PENGECEKAN BARU: Hanya simpan jika jumlah lebih besar dari 0
                    if ($jumlah > 0) {
                        $detail = new \App\Models\LaporanStokDetail();
                        $detail->laporan_stok_id = $laporan->id;
                        $detail->produk_mitra_id = $produk_id;
                        $detail->jumlah          = $jumlah;
                        $detail->save();
                    }
                    
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Laporan berhasil dikirim! Admin akan segera mengabari Anda.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal mengirim laporan: ' . $e->getMessage());
        }
    }

    /**
     * SISI ADMIN: Manajemen Stok Produk Mitra 
     */
    public function stokMitraAdmin()
    {
        // Menggunakan Eloquent untuk menarik relasi anak (detail.produk) dan tabel mitra
        $laporan_stok = \App\Models\LaporanStok::with(['detail.produk'])
            ->join('mitra', 'laporan_stok.mitra_id', '=', 'mitra.mitra_id')
            ->select('laporan_stok.*', 'mitra.nama_toko', 'mitra.alamat as lokasi', 'mitra.whatsapp')
            ->orderBy('laporan_stok.created_at', 'desc')
            ->get();

        return view('admin.stok_mitra_admin', compact('laporan_stok'));
    }

    /**
     * SISI ADMIN: Konfirmasi Stok Mitra 
     */    
    public function konfirmasiStok($id)
    {
        \DB::table('laporan_stok')->where('id', $id)->update([
            'status' => 'Selesai Diambil',
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Status stok berhasil diperbarui!');
    }

    /**
     * SISI MITRA: Katalog Mitra
     */
    public function katalogMitra()
    {
        $produk = \DB::table('produk_mitra')->get();
        return view('mitra.katalog_mitra', compact('produk'));
    }


    /**
     * SISI MITRA: Tampilkan form feedback untuk 1 pesanan tertentu
     */
    public function formFeedback($id_pesanan)
    {
        $pesanan = PesananMitra::findOrFail($id_pesanan);
        $id_mitra = Session::get('id_mitra');
    
        if (!$id_mitra || $pesanan->id_mitra != $id_mitra) {
            return redirect()->back()->with('error', 'Pesanan tidak ditemukan.');
        }
    
        if ($pesanan->status != 'Selesai') {
            return redirect()->back()->with('error', 'Feedback hanya bisa diberikan untuk pesanan yang sudah Selesai.');
        }
    
        if (DB::table('feedback_mitra')->where('pesanan_mitra_id', $id_pesanan)->exists()) {
            return redirect()->back()->with('error', 'Pesanan ini sudah diberi ulasan.');
        }
    
        return view('mitra.feedback_mitra', compact('pesanan'));
    }
    
    /**
     * SISI MITRA: Simpan Feedback (revisi — terikat ke 1 pesanan)
     */  
    public function simpanFeedback(Request $request)
    {
        $id_mitra = session('id_mitra');
        if (!$id_mitra) {
            return redirect()->back()->with('error', 'Sesi login habis. Silakan login kembali.');
        }
    
        $request->validate([
            'pesanan_mitra_id' => 'required|exists:pesanan_mitra,id',
            'rating'           => 'required',
            'subjek'           => 'required',
            'pesan'            => 'required',
        ]);
    
        if (DB::table('feedback_mitra')->where('pesanan_mitra_id', $request->pesanan_mitra_id)->exists()) {
            return redirect()->back()->with('error', 'Pesanan ini sudah diberi ulasan sebelumnya.');
        }
    
        DB::table('feedback_mitra')->insert([
            'mitra_id'         => $id_mitra,
            'pesanan_mitra_id' => $request->pesanan_mitra_id,
            'rating'           => $request->rating,
            'subjek'           => $request->subjek,
            'pesan'            => $request->pesan,
            'created_at'       => now(),
        ]);
    
        return redirect()->route('riwayat.mitra')->with('success', 'Terima kasih! Feedback kamu telah terkirim ke Admin.');
    }

    /**
     * SISI ADMIN: Lihat Feedback Mitra
     */  
    public function feedbackMitraAdmin()
    {
        $feedback_mitra = DB::table('feedback_mitra')
            ->join('mitra', 'feedback_mitra.mitra_id', '=', 'mitra.mitra_id')
            ->leftJoin('pesanan_mitra', 'feedback_mitra.pesanan_mitra_id', '=', 'pesanan_mitra.id')
            ->select('feedback_mitra.*', 'mitra.nama_toko', 'pesanan_mitra.no_order')
            ->latest()
            ->get();
    
        return view('admin.feedback_mitra_admin', compact('feedback_mitra'));
    }

    // Hitung Total Box dari Teks Produk (Sudah otomatis dan dinamis menggunakan Regex, tidak perlu diubah)
    private function hitungTotalBox($produk_string)
    {
        preg_match_all('/\((\d+)\)/', $produk_string ?? '', $matches);
        return array_sum(array_map('intval', $matches[1]));
    }
 
    // Hitung poin mitra: 24 box = 50 poin (proporsional & dibulatkan) 
    private function hitungPoinMitra($id_mitra)
    {
        $pesanan_selesai = DB::table('pesanan_mitra')
            ->where('id_mitra', $id_mitra)
            ->where('status', 'Selesai')
            ->get(['produk']);
    
        $total_box = 0;
        foreach ($pesanan_selesai as $p) {
            $total_box += $this->hitungTotalBox($p->produk);
        }
    
        // Rumus: (Total Box x 100) dibagi 24
        return (int) round(($total_box * 50) / 24);
    }
 
    // Level member mitra 
    private function levelMemberMitra($poin)
    {
        if ($poin >= 5000) {
            return [
                'level'      => 'PLATINUM',
                'warna'      => 'linear-gradient(135deg, #4a4a6a, #8b7fc7)',
                'min'        => 5000,
                'next'       => null,
                'label_next' => null,
                'benefit'    => [
                    'Diskon 5% harga grosir per pesanan',
                    'Free ongkir pengiriman ke toko',
                    'Priority stok & custom packaging',
                    'Akses penawaran eksklusif lebih awal',
                ],
            ];
        } elseif ($poin >= 2000) {
            return [
                'level'      => 'GOLD',
                'warna'      => 'linear-gradient(135deg, #d35400, #f39c12)',
                'min'        => 2000,
                'next'       => 5000,
                'label_next' => 'Platinum',
                'benefit'    => [
                    'Diskon 2% harga grosir per pesanan',
                    'Priority konfirmasi pesanan',
                    'Akses promo member Gold',
                    'Birthday surprise gift',
                ],
            ];
        } else {
            return [
                'level'      => 'SILVER',
                'warna'      => 'linear-gradient(135deg, #636e72, #b2bec3)',
                'min'        => 0,
                'next'       => 2000,
                'label_next' => 'Gold',
                'benefit'    => [
                    'Poin reward setiap transaksi selesai',
                    'Akses promo member Silver',
                ],
            ];
        }
    }
 
    // Halaman Profile Mitra 
    // Halaman Profile Mitra 
    public function profileMitra()
    {
        $id_mitra = Session::get('id_mitra');

        if (!$id_mitra) {
            return redirect('/login-mitra')->with('error', 'Sesi berakhir, silakan login kembali.');
        }

        $mitra = DB::table('mitra')->where('mitra_id', $id_mitra)->first();

        if (!$mitra) {
            return redirect('/login-mitra')->with('error', 'Data mitra tidak ditemukan.');
        }

        // 1. Hitung poin dan level YANG SEHARUSNYA saat ini
        $total_poin_seharusnya = $this->hitungPoinMitra($mitra->mitra_id);
        $member = $this->levelMemberMitra($total_poin_seharusnya);

        // 2. CEK & UPDATE DATABASE (Inilah bagian yang membuat otomatis terupdate)
        // Jika poin di database ATAU status level di database berbeda dengan hitungan saat ini
        if ($mitra->poin != $total_poin_seharusnya || $mitra->status != $member['level']) {
            
            // Simpan perubahan ke database
            DB::table('mitra')->where('mitra_id', $id_mitra)->update([
                'poin'   => $total_poin_seharusnya,
                'status' => $member['level'] // Otomatis simpan SILVER/GOLD/PLATINUM
            ]);

            // Perbarui data object $mitra agar tampilan view langsung berubah
            $mitra->poin = $total_poin_seharusnya;
            $mitra->status = $member['level'];
        }

        $pesanan_selesai = DB::table('pesanan_mitra')
            ->where('id_mitra', $mitra->mitra_id)
            ->where('status', 'Selesai')
            ->get(['produk', 'total']);

        $total_box_selesai = 0;
        $total_belanja     = 0;
        foreach ($pesanan_selesai as $p) {
            $total_box_selesai += $this->hitungTotalBox($p->produk);
            $total_belanja     += $p->total;
        }

        $progress = 100;
        if ($member['next']) {
            $range    = $member['next'] - $member['min'];
            $gained   = $mitra->poin - $member['min']; // <-- Gunakan poin yang sudah terupdate
            $progress = min(100, round(($gained / max(1, $range)) * 100));
        }

        $riwayat = DB::table('pesanan_mitra')
            ->where('id_mitra', $mitra->mitra_id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                $box = $this->hitungTotalBox($item->produk);
                $item->poin_didapat = $item->status === 'Selesai' ? (int) round(($box * 50) / 24) : 0;
                $item->total_box    = $box;
                return $item;
            });

        return view('mitra.profile_mitra', compact(
            'mitra', 'member', 'progress', 'riwayat',
            'total_belanja', 'total_box_selesai'
        ));
    }
 
    // Ganti Password Mitra 
    public function gantiPasswordMitra(Request $request)
    {
        $id_mitra = Session::get('id_mitra');
 
        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:6|confirmed',
        ]);
 
        $mitra = DB::table('mitra')->where('mitra_id', $id_mitra)->first();
 
        $pin_valid = str_starts_with($mitra->password, '$2y$')
            ? Hash::check($request->password_lama, $mitra->password)
            : ($mitra->password === $request->password_lama);
 
        if (!$pin_valid) {
            return redirect()->back()->with('error_password', 'Password lama tidak sesuai.');
        }
 
        DB::table('mitra')->where('mitra_id', $id_mitra)->update([
            'password'   => Hash::make($request->password_baru),
            'updated_at' => now(),
        ]);
 
        return redirect()->back()->with('success', 'Password berhasil diubah!');
    }

    public function indexDiskonMitra()
    {
        $promos = \DB::table('promo_diskonmitra')
                    ->where('status', 'Aktif')
                    ->get();

        return view('mitra.diskon_mitra', compact('promos'));
    }

    public function diskonMitraAdmin()
    {
        $promo = \DB::table('promo_diskonmitra')->get();
        return view('admin.diskon_mitra_admin', compact('promo'));
    }

    public function refreshDiskonMitra()
    {
        // 1. Ambil semua data voucher mitra
        $vouchers = DB::table('vouchers_mitra')->get(); 

        // 2. Kumpulkan semua kode voucher mitra yang aktif/valid saat ini
        $kodeVoucherAktif = $vouchers->pluck('kode_voucher_mitra');

        // 3. BERSIHKAN DATA LAMA: Hapus data di tabel promo_diskonmitra yang 
        // kode_vouchernya sudah TIDAK ADA di tabel vouchers_mitra
        DB::table('promo_diskonmitra')
            ->whereNotIn('kode_voucher_mitra', $kodeVoucherAktif)
            ->delete();

        // 4. Mulai proses sinkronisasi (Update atau Insert)
        foreach ($vouchers as $v) {
            $besarDiskon = $v->tipe_potongan == 'persen' ? $v->jumlah_potongan . '%' : 'Rp ' . number_format($v->jumlah_potongan, 0, ',', '.');

            DB::table('promo_diskonmitra')->updateOrInsert(
                ['kode_voucher_mitra' => $v->kode_voucher_mitra],
                [
                    'judul'        => 'Promo Diskon ' . $v->kode_voucher_mitra,
                    'deskripsi'    => 'Gunakan kode ' . $v->kode_voucher_mitra . ' untuk mendapatkan diskon sebesar ' . $besarDiskon . '.',
                    'besar_diskon' => $besarDiskon,
                    'min_box'      => $v->min_box,
                    'status'       => $v->status,
                    'updated_at'   => now(), // Pastikan nama kolom di database sudah diubah menjadi 'updated_at' ya!
                ]
            );
        }

        return redirect()->back()->with('success', 'Data diskon mitra berhasil direfresh dan disinkronkan tanpa duplikat!');
    }

    public function voucherMitraAdmin()
    {
        $vouchers = DB::table('vouchers_mitra')->get();
        
        return view('admin.voucher_mitra_admin', compact('vouchers'));
    }

    public function simpanVoucherMitra(Request $request)
    {
        DB::table('vouchers_mitra')->insert([
                'kode_voucher_mitra' => strtoupper($request->kode_voucher_mitra),
                'tipe_potongan'   => $request->tipe_potongan,
                'jumlah_potongan' => $request->jumlah_potongan,
                'min_box'         => $request->min_box,
                'berlaku_hingga'  => $request->berlaku_hingga,
                'status'          => $request->status, 
                'created_at'      => now(),
            ]);

            return redirect()->back()->with('success', 'Voucher Mitra berhasil ditambahkan ke database!');
    }

    public function produkMitraAdmin()
    {
        $produk = DB::table('produk_mitra')->get();
        return view('admin.produk_mitra_admin', compact('produk'));
    }

    public function updatePromoMitra(Request $request, $id)
    {
        DB::table('promo_diskonmitra')->where('id', $id)->update([
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Info diskon mitra berhasil diperbarui!');
    }

    /**
     * Proses Cek dan Terapkan Voucher Mitra (100% DINAMIS)
     */
    public function cekVoucherMitra(Request $request)
    {
        $kode = strtoupper($request->kode_voucher);

        if (!$kode) {
            return redirect()->back()->withInput()->with('error_voucher', 'Silakan ketik kode voucher terlebih dahulu!');
        }

        // Hitung total box secara dinamis membaca database
        $semua_produk = DB::table('produk_mitra')->get();
        $total_box = 0;

        foreach ($semua_produk as $produk) {
            $nama_pecah = explode(' ', strtolower($produk->nama_produk));
            $varian = end($nama_pecah);

            if (is_array($request->qty) && isset($request->qty[$produk->id])) {
                $total_box += (int) $request->qty[$produk->id];
            } else {
                $total_box += (int) $request->input('qty_' . $varian, 0);
            }
        }

        $voucher = DB::table('vouchers_mitra')->where('kode_voucher_mitra', $kode)->first();

        if (!$voucher || $voucher->status !== 'Aktif') {
            return redirect()->back()->withInput()->with('error_voucher', 'Kode voucher tidak ditemukan atau sudah tidak aktif.');
        }

        if ($voucher->berlaku_hingga < now()->toDateString()) {
            return redirect()->back()->withInput()->with('error_voucher', 'Maaf, masa berlaku voucher ini sudah habis.');
        }

        if ($total_box < $voucher->min_box) {
            return redirect()->back()->withInput()->with('error_voucher', 'Voucher ditolak: Anda baru memesan ' . $total_box . ' box. Syarat minimal promo ini adalah ' . $voucher->min_box . ' box.');
        }

        Session::put('kode_voucher_mitra', $voucher->kode_voucher_mitra);
        Session::put('diskon_mitra_aktif', $voucher->jumlah_potongan);
        Session::put('tipe_voucher_mitra', $voucher->tipe_potongan);
        Session::put('min_belanja_mitra', $voucher->min_box);

        return redirect()->back()->withInput()->with('success_voucher', 'Voucher valid! Potongan akan dihitung saat Anda menekan Kirim Pesanan.');
    }

    public function updateVoucherMitra(Request $request, $id)
    {
        DB::table('vouchers_mitra')->where('id', $id)->update([
            'kode_voucher_mitra' => strtoupper($request->kode_voucher_mitra),
            'tipe_potongan'   => $request->tipe_potongan,
            'jumlah_potongan' => $request->jumlah_potongan,
            'min_box'         => $request->min_box,
            'berlaku_hingga'  => $request->berlaku_hingga,
            'status'          => $request->status,
        ]);

        return redirect()->back()->with('success', 'Voucher berhasil diperbarui!');
    }

    public function hapusVoucherMitra($id)
    {
        $vouchers = DB::table('vouchers_mitra')->where('id', $id)->first();

        if ($vouchers) {
            DB::table('promo_diskonmitra')
                ->where('kode_voucher_mitra', $vouchers->kode_voucher_mitra)
                ->delete();

            DB::table('vouchers_mitra')->where('id', $id)->delete();
        }
        
        return redirect()->back()->with('success', 'Voucher beserta Info Diskon terkait berhasil dihapus permanen!');
    }
}