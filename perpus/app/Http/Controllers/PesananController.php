<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\PesananDetail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function simpanPesanan(Request $request)
    {
    // 1. Validasi Session Pelanggan
        if (!Session::has('id_pelanggan')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Ambil Profil Pelanggan dari Database
        $id_pelanggan = Session::get('id_pelanggan');
        $profil = DB::table('pelanggan')->where('id', $id_pelanggan)->first();

        if (!$profil) {
            return redirect()->back()->with('error', 'Profil pelanggan tidak ditemukan.');
        }

        // ====================================================
        // 3. LOGIKA PERHITUNGAN DINAMIS (Berdasarkan Array Input Form)
        // ====================================================
        $input_qty = $request->qty; // Menerima array dari name="qty[id]" di form blade
        
        if (!$input_qty || empty(array_filter($input_qty))) {
            return redirect()->back()->with('error', 'Silakan masukkan jumlah pesanan minimal 1 produk.');
        }

        $total_bayar = 0;
        $detail_keranjang = []; 
        $detail_teks = [];      

        // Looping setiap input jumlah barang yang dikirim dari form
        foreach ($input_qty as $produk_id => $jumlah) {
            if ($jumlah > 0) {
                // Cari data asli produk di database (termasuk harganya)
                $produk = DB::table('produk')->where('id', $produk_id)->first();
                
                if ($produk) {
                    $subtotal = $produk->harga * $jumlah;
                    $total_bayar += $subtotal;

                    // Simpan data untuk dimasukkan ke tabel detail nanti
                    $detail_keranjang[] = [
                        'produk_id'    => $produk->id,
                        'harga_satuan' => $produk->harga,
                        'jumlah'       => $jumlah,
                        'subtotal'     => $subtotal
                    ];

                    // Format teks untuk kolom tabel lama: misal "Original(5)"
                    $nama_singkat = str_replace('Pie Susu ', '', $produk->nama_produk);
                    $detail_teks[] = $nama_singkat . "($jumlah)";
                }
            }
        }

        // Validasi jika total bayar masih 0 (Berarti tidak ada input lebih dari 0)
        if ($total_bayar == 0) {
            return redirect()->back()->with('error', 'Silakan pilih varian pie susu terlebih dahulu.');
        }

// --- LOGIKA DISKON & VALIDASI PENGGUNA PERTAMA ---

    if (Session::has('diskon_aktif')) {

        // 1. Cek secara dinamis berdasarkan kolom database
        if (Session::get('khusus_pengguna_baru') == 'Ya') {
            $riwayatOrder = Pesanan::where('id_pelanggan', $id_pelanggan)->exists();

            if ($riwayatOrder) {
                return redirect()->back()->with('error', 'Maaf, voucher promo ini khusus untuk pengguna baru / pesanan pertama.');
            }
        }

        // 2. Ambil data potongan
        $potongan = (float) Session::get('diskon_aktif'); 
        $tipe = Session::get('tipe_voucher');          
        $nominal_diskon = 0;

        // 3. Hitung Nominal Diskon
        if ($tipe == 'persen') {
            $nominal_diskon = ($total_bayar * $potongan) / 100;
        } else {
            $nominal_diskon = $potongan;
        }

        // 4. Kurangi total bayar & Sabuk Pengaman
        $total_bayar = $total_bayar - $nominal_diskon;

        if ($total_bayar < 0) {
            $total_bayar = 0;
        }

    }

    // 5. Simpan ke Tabel Pesanan (Menggunakan Model Pesanan)
    DB::beginTransaction();
    try {
        $pesanan = new Pesanan();
        $pesanan->no_order = 'KADE-' . strtoupper(Str::random(5));
        $pesanan->id_pelanggan = $id_pelanggan;
        
        // Data diambil dari tabel pelanggan agar tidak NULL
        $pesanan->nama = $profil->nama; 
        $pesanan->alamat = $profil->alamat;
        $pesanan->whatsapp = $profil->whatsapp;
        
        $pesanan->produk = implode(", ", $detail_teks);
        $pesanan->total = $total_bayar;
        $pesanan->status = 'Menunggu Pembayaran';
        $pesanan->kode_voucher = Session::get('kode_voucher');
        
        $pesanan->save();

        // ====================================================
        // BARU: PROSES SIMPAN KE TABEL PESANAN_DETAIL
        // ====================================================
        if (!empty($detail_keranjang)) {
            foreach ($detail_keranjang as $item) {
                $detailPesanan = new PesananDetail();
                $detailPesanan->pesanan_id   = $pesanan->id; // ID pesanan utama yang baru disimpan di atas
                $detailPesanan->produk_id    = $item['produk_id'];    // ID produk
                $detailPesanan->harga_satuan = $item['harga_satuan']; // Harga satuan produk
                $detailPesanan->jumlah       = $item['jumlah'];  // Qty atau jumlah beli
                $detailPesanan->subtotal     = $item['subtotal']; // Total per item
                $detailPesanan->save();
            }
        }
        // ====================================================

        // Jika data utama dan semua detail sukses disimpan tanpa error, kunci datanya!
        DB::commit();

        // 6. Bersihkan Session Voucher setelah pesanan tersimpan
        Session::forget(['diskon_aktif', 'tipe_voucher', 'kode_voucher', 'khusus_pengguna_baru']);

        // Redirect ke halaman pembayaran atau sukses
        return redirect()->route('halaman.bayar', $pesanan->id)->with('success', 'Pesanan berhasil dibuat!');

    } catch (\Exception $e) {

    DB::rollBack();

    return redirect()->back()->with('error','Gagal menyimpan pesanan: ' . $e->getMessage()
            );
        }
    }
    /**
     * SISI PELANGGAN: Menampilkan halaman detail pembayaran
     */
    public function halamanBayar($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        return view('pelanggan.bayar', compact('pesanan'));
    }

    /**
     * SISI PELANGGAN: Proses upload bukti transfer
     */
    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'bukti_transfer' => 'required|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $pesanan = Pesanan::findOrFail($id);

        if ($request->hasFile('bukti_transfer')) {
            if (!File::isDirectory(public_path('gambar/bukti'))) {
                File::makeDirectory(public_path('gambar/bukti'), 0777, true, true);
            }

            $file = $request->file('bukti_transfer');
            $nama_file = 'BUKTI_' . $pesanan->no_order . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($_SERVER['DOCUMENT_ROOT'] . '/gambar/bukti', $nama_file);

            $pesanan->bukti_transfer = $nama_file;
            $pesanan->status = 'Konfirmasi';
            $pesanan->save();

            return redirect()->back()->with('success', 'Bukti transfer berhasil diunggah!');
        }

        return redirect()->back()->with('error', 'Gagal mengunggah gambar.');
    }

    /**
     * SISI ADMIN: Menampilkan semua pesanan pelanggan
     */
    public function indexAdmin()
    {
        // Menggunakan latest() agar pesanan terbaru muncul di paling atas
        $semua_pesanan = Pesanan::latest()->get();
        return view('admin.pesanan_pelanggan_admin', compact('semua_pesanan'));
    }

    /**
     * SISI ADMIN: Update status dan refresh halaman
     */
    public function updateStatus(Request $request, $id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->status = $request->status;
        $pesanan->save();

        return redirect()->back()->with('success', 'Status pesanan ' . $pesanan->no_order . ' diperbarui!');
    }

    /**
     * SISI PELANGGAN: Melihat riwayat belanja
     */
    public function riwayatPesanan()
    {
        $id_pelanggan = Session::get('id_pelanggan');
        
        // Cukup gunakan satu query ini saja (Query Builder yang lama dihapus)
        $riwayat = Pesanan::with(['detail.produk', 'feedback'])
            ->where('id_pelanggan', $id_pelanggan)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pelanggan.riwayat_pesanan', compact('riwayat')); 
    }

    public function feedbackPelangganAdmin()
    {
        $feedback = DB::table('feedback')
            ->join('pelanggan', 'feedback.pelanggan_id', '=', 'pelanggan.id')
            ->leftJoin('pesanan', 'feedback.pesanan_id', '=', 'pesanan.id')
            ->select('feedback.*', 'pelanggan.nama as nama_pelanggan', 'pesanan.no_order')
            ->latest('feedback.created_at')
            ->get();
    
        return view('admin.feedback_admin', compact('feedback'));
    }

    public function simpanFeedbackPelanggan(Request $request)
    {
        $pelangganId = session('id_pelanggan');
        if (!$pelangganId) {
            return redirect()->back()->with('error', 'Sesi login habis. Silakan login kembali.');
        }
    
        $request->validate([
            'pesanan_id' => 'required|exists:pesanan,id',
            'rating'     => 'required',
            'subjek'     => 'required',
            'pesan'      => 'required',
        ]);
    
        // Cegah duplikat feedback untuk pesanan yang sama
        if (DB::table('feedback')->where('pesanan_id', $request->pesanan_id)->exists()) {
            return redirect()->back()->with('error', 'Pesanan ini sudah diberi ulasan sebelumnya.');
        }
    
        $pelanggan = DB::table('pelanggan')->where('id', $pelangganId)->first();
        if (!$pelanggan) {
            return redirect()->back()->with('error', 'Profil pelanggan tidak ditemukan.');
        }
    
        $poin_bonus_feedback = 10; // <-- ubah di sini kalau mau nominal lain
    
        DB::beginTransaction();
        try {
            DB::table('feedback')->insert([
                'pelanggan_id' => $pelanggan->id,
                'pesanan_id'   => $request->pesanan_id,
                'nama'         => $pelanggan->nama,
                'rating'       => $request->rating,
                'subjek'       => $request->subjek,
                'pesan'        => $request->pesan,
                'created_at'   => now(),
            ]);
    
            // Tambahkan poin bonus ke akun pelanggan
            DB::table('pelanggan')->where('id', $pelangganId)->increment('poin', $poin_bonus_feedback);
    
            DB::commit();
            return redirect()->route('riwayat.pesanan')->with('success', "Feedback berhasil dikirim! Kamu mendapat {$poin_bonus_feedback} poin bonus.");
    
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal mengirim feedback: ' . $e->getMessage());
        }
    }
    
    public function formFeedback($id_pesanan)
    {
        $pesanan = Pesanan::findOrFail($id_pesanan);
    
        if ($pesanan->id_pelanggan != Session::get('id_pelanggan')) {
            return redirect()->back()->with('error', 'Pesanan tidak ditemukan.');
        }
    
        if ($pesanan->status != 'Selesai') {
            return redirect()->back()->with('error', 'Feedback hanya bisa diberikan untuk pesanan yang sudah Selesai.');
        }
    
        if (DB::table('feedback')->where('pesanan_id', $id_pesanan)->exists()) {
            return redirect()->back()->with('error', 'Pesanan ini sudah diberi ulasan.');
        }
    
        return view('pelanggan.feedback', compact('pesanan'));
    }

    public function cekVoucher(Request $request)
    {
        $kode = strtoupper($request->kode_voucher); // Jadikan huruf besar agar pencarian akurat
        $id_pelanggan = Session::get('id_pelanggan');

        // 1. Cek jika input kosong
        if (!$kode) {
            return redirect()->back()->withInput()->with('error_voucher', 'Silakan ketik kode voucher terlebih dahulu!');
        }

        // 2. Cari voucher di database
        $voucher = DB::table('vouchers')
                    ->where('kode_voucher', $kode)
                    ->where('status', 'Aktif')
                    ->first();

        // 3. Validasi keberadaan voucher
        if (!$voucher) {
            return redirect()->back()->withInput()->with('error_voucher', 'Kode voucher tidak valid atau sudah tidak aktif!');
        }

        // 4. Validasi masa berlaku (Opsional tapi sangat disarankan)
        if (isset($voucher->berlaku_hingga) && $voucher->berlaku_hingga < now()->toDateString()) {
            return redirect()->back()->withInput()->with('error_voucher', 'Maaf, masa berlaku voucher ini sudah habis!');
        }

        // 5. CEK PESANAN PERTAMA SECARA DINAMIS 
        if ($voucher->khusus_pengguna_baru == 'Ya') {
            // Pastikan pelanggan sudah login
            if (!$id_pelanggan) {
                return redirect()->back()->withInput()->with('error_voucher', 'Sesi Anda telah habis. Silakan login kembali.');
            }

            $cekOrder = DB::table('pesanan')->where('id_pelanggan', $id_pelanggan)->count();
            if ($cekOrder > 0) {
                return redirect()->back()->withInput()->with('error_voucher', 'Voucher promo ini khusus pesanan pertama / pengguna baru!');
            }
        }

        // 6. SIMPAN KE SESSION 
        Session::put('diskon_aktif', $voucher->jumlah_potongan);
        Session::put('tipe_voucher', $voucher->tipe_potongan); 
        Session::put('kode_voucher', $kode); 
        Session::put('khusus_pengguna_baru', $voucher->khusus_pengguna_baru);

        return redirect()->back()->withInput()->with('success_voucher', 'Voucher valid dan berhasil dipasang!');
    }

    public function katalog()
    {
        // KITA TAMBAHKAN: where('status', 'Tersedia') 
        // Agar produk yang "Habis Terjual" tidak ikut muncul di form pemesanan
        $produk = DB::table('produk')->where('status', 'Tersedia')->get(); 

        return view('pelanggan.produk', compact('produk'));
    }
}