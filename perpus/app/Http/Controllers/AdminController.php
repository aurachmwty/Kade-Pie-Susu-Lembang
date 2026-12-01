<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use App\Models\Pesanan;

class AdminController extends Controller
{
    public function pesananPelanggan()
    {
        // Pastikan ada with('detail')
        $semua_pesanan = Pesanan::with('detail')->orderBy('created_at', 'desc')->get();

        return view('admin.pesanan_pelanggan_admin', compact('semua_pesanan'));
    }

    public function informasiDiskon()
    {
        // Tambahkan ->where('status', 'Aktif')
        $promo = \DB::table('promo_diskon')->where('status', 'Aktif')->get();

        return view('pelanggan.diskon', compact('promo'));
    }

    public function pengaturanDiskon()
    {
        // 1. Ambil data dari tabel promo_diskon
        $promo = \DB::table('promo_diskon')->get();

        // 2. Kirim variabel $promo ke view admin
        return view('admin.diskon_pelanggan_admin', compact('promo'));
    }

    public function updatePromo(Request $request, $id)
    {
        DB::table('promo_diskon')->where('id', $id)->update([
            'judul'         => $request->judul,
            'deskripsi'     => $request->deskripsi,
            'updated_at'    => now(),
        ]);

        return redirect()->back()->with('success', 'Info diskon berhasil diperbarui!');
    }

    // Fungsi Refresh dan Sinkronisasi data dari tabel voucher
    public function refreshDiskon()
    {
        // Ambil semua data voucher
        $vouchers = DB::table('vouchers')->get();

        // 1. Kumpulkan semua kode voucher yang valid saat ini ke dalam array
        $kodeVoucherAktif = $vouchers->pluck('kode_voucher');

        // 2. BERSIHKAN DATA LAMA: Hapus data di tabel promo_diskon yang 
        // kode_vouchernya TIDAK ADA di dalam array $kodeVoucherAktif
        DB::table('promo_diskon')
            ->whereNotIn('kode_voucher', $kodeVoucherAktif)
            ->delete();

        // 3. Mulai proses sinkronisasi (Update atau Insert)
        foreach ($vouchers as $v) {
            $besarDiskon = $v->tipe_potongan == 'persen' ? $v->jumlah_potongan . '%' : 'Rp ' . number_format($v->jumlah_potongan, 0, ',', '.');

            DB::table('promo_diskon')->updateOrInsert(
                ['kode_voucher' => $v->kode_voucher],
                [
                    'judul'        => 'Promo Diskon ' . $v->kode_voucher,
                    'deskripsi'    => 'Gunakan kode ' . $v->kode_voucher . ' untuk mendapatkan diskon sebesar ' . $besarDiskon . '.',
                    'besar_diskon' => $besarDiskon,
                    'min_belanja'  => $v->min_belanja,
                    'status'       => str_replace(' ', '', $v->status), 
                ]
            );
        }

        return redirect()->back()->with('success', 'Data diskon berhasil direfresh dan disinkronkan tanpa ada duplikat!');
    }

    public function voucherAdmin()
    {
        $vouchers = DB::table('vouchers')->get();
        return view('admin.voucher_pelanggan_admin', compact('vouchers'));
    }

    /**
     * Memasukkan Data Voucher Pelanggan Baru ke Database
     */
    public function simpanVoucher(Request $request)
    {
        // 2. Proses Insert ke DB tabel 'vouchers'
        DB::table('vouchers')->insert([
            'kode_voucher'         => strtoupper($request->kode_voucher),
            'tipe_potongan'        => $request->tipe_potongan,
            'jumlah_potongan'      => $request->jumlah_potongan,
            'min_belanja'          => $request->min_belanja,
            'berlaku_hingga'       => $request->berlaku_hingga,
            'status'               => $request->status,
            'created_at'           => now(),
            'khusus_pengguna_baru' => $request->khusus_pengguna_baru,
        ]);

        // 3. Kembali ke halaman form dengan notifikasi
        return redirect()->back()->with('success', 'Voucher Pelanggan berhasil ditambahkan!');
    }

    public function updateVoucher(Request $request, $id)
    {
        DB::table('vouchers')->where('id', $id)->update([
            'kode_voucher'         => strtoupper($request->kode_voucher),
            'tipe_potongan'        => $request->tipe_potongan,
            'jumlah_potongan'      => $request->jumlah_potongan,
            'min_belanja'          => $request->min_belanja,
            'berlaku_hingga'       => $request->berlaku_hingga,
            'status'               => $request->status,
            'khusus_pengguna_baru' => $request->khusus_pengguna_baru,
        ]);

        return redirect()->back()->with('success', 'Voucher berhasil diperbarui!');
    }

    public function hapusVoucher($id)
    {
        // 1. Cari dulu data voucher yang mau dihapus untuk mengetahui Kode Vouchernya
        $vouchers = DB::table('vouchers')->where('id', $id)->first();

        if ($vouchers) {
            // 2. HAPUS DATA ANAK DULU (Hapus Info Diskon berdasarkan kode_voucher)
            DB::table('promo_diskon')
                ->where('kode_voucher', $vouchers->kode_voucher)
                ->delete();

            // 3. BARU HAPUS DATA INDUKNYA (Vouchernya)
            DB::table('vouchers')->where('id', $id)->delete();
        }
        
        return redirect()->back()->with('success', 'Voucher beserta Info Diskon terkait berhasil dihapus permanen!');
    }

    public function produkAdmin()
    {
        $produk = DB::table('produk')->get();
        return view('admin.produk_pelanggan_admin', compact('produk'));
    }

    public function hapusProduk($id)
    {
        // 1. Cari produk berdasarkan ID
        $produk = DB::table('produk')->where('id', $id)->first();

        if ($produk) {
            // 2. Cek dan hapus file gambar dari folder public/gambar
            $pathGambar = $_SERVER['DOCUMENT_ROOT'] . '/gambar/' . $produk->gambar;
            if (file_exists($pathGambar) && !is_dir($pathGambar)) {
                unlink($pathGambar); // Menghapus file fisik
            }

            // 3. Proses hapus data
            DB::table('produk')->where('id', $id)->delete();
        
            return redirect()->back()->with('success', 'Produk berhasil dihapus!');
        }
        return redirect()->back()->with('error', 'Produk tidak ditemukan!');
    }

    // Simpan Produk Baru
    public function simpanProduk(Request $request) {
        $namaGambar = time().'.'.$request->gambar->extension();  
        $request->gambar->move($_SERVER['DOCUMENT_ROOT'] . '/gambar', $namaGambar);

        DB::table('produk')->insert([
            'nama_produk' => $request->nama_produk,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'status'      => $request->stok > 0 ? 'Tersedia' : 'Habis Terjual',
            'gambar'      => $namaGambar,
            'deskripsi'   => $request->deskripsi
        ]);
        return redirect()->back()->with('success', 'Produk Berhasil Ditambahkan');
    }

    // Update Produk (Termasuk Status)
    public function updateProduk(Request $request, $id) {
        $data = [
            'nama_produk' => $request->nama_produk,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'status'      => $request->status, 
            'deskripsi'   => $request->deskripsi,
        ];

        if ($request->hasFile('gambar')) {
            $namaGambar = time().'.'.$request->gambar->extension();  
            $request->gambar->move(public_path('gambar'), $namaGambar);
            $data['gambar'] = $namaGambar;
        }

        DB::table('produk')->where('id', $id)->update($data);
        return redirect()->back()->with('success', 'Data Produk Berhasil Diperbarui');
    }

    // Simpan Produk Baru Khusus untuk Mitra (Tabel: produk_mitra)
    public function simpanProdukMitra(Request $request) {
        $namaGambar = time().'_mitra.'.$request->gambar->extension();  
        $request->gambar->move($_SERVER['DOCUMENT_ROOT'] . '/gambar', $namaGambar);

        DB::table('produk_mitra')->insert([
            'nama_produk'    => $request->nama_produk,
            'harga_grosir_1' => $request->harga_grosir_1,
            'harga_grosir_2' => $request->harga_grosir_2,
            'status'         => $request->stok > 0 ? 'Tersedia' : 'Habis Terjual',
            'gambar'         => $namaGambar,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return redirect()->back()->with('success', 'Produk Grosir Mitra Berhasil Ditambahkan ke Gudang Produksi!');
    }

    // Fungsi untuk memperbarui harga grosir produk mitra
    public function updateHargaGrosir(Request $request, $id)
    {
        // 1. Validasi input
        $request->validate([
            'harga_grosir_1' => 'required|numeric',
            'harga_grosir_2' => 'required|numeric',
        ]);

        // 2. Update data ke tabel produk_mitra (Bukan tabel produk lagi)
        \DB::table('produk_mitra')->where('id', $id)->update([
            'harga_grosir_1' => $request->harga_grosir_1,
            'harga_grosir_2' => $request->harga_grosir_2,
            'updated_at'     => now(),
        ]);

        // 3. Kembali ke halaman sebelumnya dengan pesan sukses
        return redirect()->back()->with('success', 'Harga grosir berhasil diperbarui di database!');
    }

    // Hapus Produk Mitra
    public function hapusProdukMitra($id)
    {
        // 1. Cari produk berdasarkan ID
        $produk = DB::table('produk_mitra')->where('id', $id)->first();

        if ($produk) {
            // 2. Cek dan hapus file gambar dari folder public/gambar
            $pathGambar = $_SERVER['DOCUMENT_ROOT'] . '/gambar/' . $produk->gambar;
            if (file_exists($pathGambar) && !is_dir($pathGambar)) {
                unlink($pathGambar); // Menghapus file fisik
            }

            // 3. Hapus data dari database
            DB::table('produk_mitra')->where('id', $id)->delete();

            return redirect()->back()->with('success', 'Produk Mitra berhasil dihapus!');
        }

        return redirect()->back()->with('error', 'Produk tidak ditemukan!');
    }

    public function manajemenUser()
    {
        // Ambil data dari tabel 'admin'
        $pengelola = DB::table('admin')
            ->whereIn('role', ['manajer', 'owner', 'admin'])
            ->get();

        // Ambil data pelanggan + hitung total pesanan
        $pelanggan = DB::table('pelanggan')
            ->leftJoin('pesanan', 'pelanggan.id', '=', 'pesanan.id_pelanggan')
            ->select('pelanggan.*', DB::raw('COUNT(pesanan.id) as total_pesanan'))
            ->groupBy(
                'pelanggan.id', 'pelanggan.nama', 'pelanggan.alamat',
                'pelanggan.email', 'pelanggan.whatsapp', 'pelanggan.password',
                'pelanggan.poin', 'pelanggan.status','pelanggan.created_at', 'pelanggan.updated_at'
            )
            ->orderBy('pelanggan.created_at', 'desc')
            ->get();
 
        // ── PERBAIKAN LOGIKA RELASI MITRA BERDASARKAN ID MITRA ──
        $mitra = DB::table('mitra')
            ->leftJoin('pesanan_mitra', 'mitra.mitra_id', '=', 'pesanan_mitra.id_mitra')
            ->select('mitra.*', DB::raw('COUNT(pesanan_mitra.id) as total_pesanan'))
            ->groupBy(
                'mitra.id', 'mitra.mitra_id', 'mitra.password', 'mitra.nama_toko',
                'mitra.nama_pemilik', 'mitra.alamat', 'mitra.whatsapp', 'mitra.status', 'mitra.poin',
                'mitra.created_at', 'mitra.updated_at'
            )
            ->orderBy('mitra.created_at', 'desc')
            ->get();
 
        return view('admin.manajemen_user', compact('pengelola', 'pelanggan', 'mitra'));
    }

    /**
     * Proses Simpan Admin / Pengelola Baru
     */
    public function simpanPengelola(Request $request)
    {
        // 2. Masukkan data ke tabel 'admin'
        DB::table('admin')->insert([
            'nama_lengkap' => $request->nama_lengkap,
            'username'     => $request->username,
            'email'        => $request->email,
            'role'         => $request->role,
            'password'     => $request->password ? Hash::make($request->password) : Hash::make('defaultpassword'),
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return redirect()->back()->with('success', 'Akun pengelola baru berhasil ditambahkan!');
    }

    /**
     * Proses Update Data Pengelola
     */
    public function updatePengelola(Request $request, $id)
    {
        if (session('role_admin') !== 'manajer') {
            return redirect()->back()->with('error', 'Akses Ditolak: Hanya Manajer yang boleh mengubah data pengelola.');
        }

        $dataUpdate = [
            'nama_lengkap' => $request->nama_lengkap,
            'username'     => $request->username,
            'email'        => $request->email,
            'role'         => $request->role,
            'updated_at'   => now(),
        ];

        if ($request->filled('password')) {
            $dataUpdate['password'] = Hash::make($request->password);
        }

        DB::table('admin')->where('id', $id)->update($dataUpdate);

        return redirect()->back()->with('success', 'Data pengelola berhasil diperbarui!');
    }

    /**
     * Proses Hapus Akun Pengelola
     */
    public function hapusUser($id)
    {
        if (session('role_admin') !== 'manajer') {
            return redirect()->back()->with('error', 'Akses Ditolak: Hanya Manajer yang boleh menghapus pengelola.');
        }

        DB::table('admin')->where('id', $id)->delete();
        
        return redirect()->back()->with('success', 'Akun pengelola berhasil dihapus dari sistem.');
    }

    public function hapusPelanggan($id)
    {
        DB::table('pelanggan')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Pelanggan berhasil dihapus.');
    }

    public function updateMitra(Request $request, $id)
    {
        $dataUpdate = [
            'nama_toko'    => $request->nama_toko,
            'nama_pemilik' => $request->nama_pemilik,
            'whatsapp'     => $request->whatsapp,
            'alamat'       => $request->alamat,
            'updated_at'   => now(),
        ];

        DB::table('mitra')->where('id', $id)->update($dataUpdate);

        return redirect()->back()->with('success', 'Data mitra berhasil diperbarui!');
    }
 
    public function hapusMitra($id)
    {
        $mitra = DB::table('mitra')->where('id', $id)->first();

        if ($mitra) {
            DB::table('mitra')->where('id', $id)->delete();
            return redirect()->back()->with('success', 'Akun Mitra "' . $mitra->nama_toko . '" berhasil dihapus permanen.');
        }

        return redirect()->back()->with('error', 'Gagal menghapus: Data mitra tidak ditemukan.');
    }

    // Tambah Mitra Baru dari Manajemen User
    public function simpanMitra(Request $request)
    {
        $totalMitra = DB::table('mitra')->count();
        $idMitraBaru = 'MITRA' . str_pad($totalMitra + 1, 2, '0', STR_PAD_LEFT);

        DB::table('mitra')->insert([
            'mitra_id'     => $idMitraBaru,
            'nama_toko'    => $request->nama_toko,
            'nama_pemilik' => $request->nama_pemilik,
            'whatsapp'     => $request->whatsapp,
            'alamat'       => $request->alamat,
            'password'     => Hash::make($request->password), 
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return redirect()->back()->with('success', 'Akun Mitra Baru berhasil ditambahkan! ID Mitra: ' . $idMitraBaru);
    }

    public function getDashboardData(Request $request)
    {
        try {
            // ── TANGKAP TANGGAL DARI FRONTEND ──
            $start_date = $request->start_date ? $request->start_date . ' 00:00:00' : null;
            $end_date   = $request->end_date ? $request->end_date . ' 23:59:59' : null;

            // Fungsi bantuan untuk menempelkan filter tanggal ke query
            $applyFilter = function($query) use ($start_date, $end_date) {
                if ($start_date && $end_date) {
                    $query->whereBetween('created_at', [$start_date, $end_date]);
                }
                return $query;
            };

            // ── 1. KPI CRM (Akun Unik & Tingkat Retensi Gabungan) ──
            $total_pelanggan = $applyFilter(DB::table('pesanan'))->distinct('nama')->count('nama');
            $total_mitra     = $applyFilter(DB::table('pesanan_mitra'))->distinct('id_mitra')->count('id_mitra');
            $total_semua_akun = $total_pelanggan + $total_mitra;

            // Menghitung Pelanggan Retail yang Repeat Order
            $pelanggan_counts = $applyFilter(DB::table('pesanan'))
                ->select('nama', DB::raw('count(*) as total_order'))
                ->groupBy('nama')
                ->get();
            $repeat_retail = $pelanggan_counts->where('total_order', '>', 1)->count();

            // Menghitung Mitra yang Repeat Order berdasarkan id_mitra
            $mitra_counts = $applyFilter(DB::table('pesanan_mitra'))
                ->select('id_mitra', DB::raw('count(*) as total_order'))
                ->groupBy('id_mitra')
                ->get();
            $repeat_mitra = $mitra_counts->where('total_order', '>', 1)->count();

            $total_repeat = $repeat_retail + $repeat_mitra;
            $persentase_retensi = $total_semua_akun > 0 ? round(($total_repeat / $total_semua_akun) * 100) : 0;

            // ── Menghitung Rata-rata Kepuasan ──
            $avg_ritel   = $applyFilter(DB::table('feedback'))->avg('rating') ?? 0;
            $count_ritel = $applyFilter(DB::table('feedback'))->count();

            $avg_mitra   = $applyFilter(DB::table('feedback_mitra'))->avg('rating') ?? 0;
            $count_mitra = $applyFilter(DB::table('feedback_mitra'))->count();

            $total_ulasan = $count_ritel + $count_mitra;
            $rata_kepuasan = $total_ulasan > 0 ? round((($avg_ritel * $count_ritel) + ($avg_mitra * $count_mitra)) / $total_ulasan, 1) : 0;

            // ── 3. Grafik Mingguan (Sesuaikan dengan tanggal akhir yang dipilih) ──
            $namaHari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
            $labels = []; 
            $pelanggan_mingguan = []; 
            $mitra_mingguan = [];

            // Patokan grafik mundur 7 hari dari tanggal akhir pencarian
            $target_date = $request->end_date ? date('Y-m-d', strtotime($request->end_date)) : date('Y-m-d');

            for ($i = 6; $i >= 0; $i--) {
                $date     = date('Y-m-d', strtotime("$target_date -$i days"));
                $labels[] = $namaHari[date('w', strtotime($date))];
                $pelanggan_mingguan[] = DB::table('pesanan')->whereDate('created_at', $date)->count();
                $mitra_mingguan[]     = DB::table('pesanan_mitra')->whereDate('created_at', $date)->count();
            }

            // ── 4. Preferensi Produk ──
            $prosesTopProduk = function($dataPesanan, $kolomKeyIdentifier) {
                $rekap = [];
                foreach ($dataPesanan as $row) {
                    if (empty($row->produk)) continue;
                    
                    $items = explode(',', $row->produk);
                    foreach ($items as $item) {
                        if (preg_match('/(.*?)\((\d+)\)/', trim($item), $matches)) {
                            $nama_produk = trim($matches[1]);
                            $qty = (int)$matches[2];
                            $identifier = $row->$kolomKeyIdentifier; 

                            if (!isset($rekap[$nama_produk])) {
                                $rekap[$nama_produk] = [
                                    'nama_produk' => $nama_produk,
                                    'total_terjual' => 0,
                                    'list_pembeli' => []
                                ];
                            }
                            
                            $rekap[$nama_produk]['total_terjual'] += $qty;
                            
                            if (!in_array($identifier, $rekap[$nama_produk]['list_pembeli'])) {
                                $rekap[$nama_produk]['list_pembeli'][] = $identifier;
                            }
                        }
                    }
                }

                return collect($rekap)->map(function ($item) {
                    return [
                        'nama_produk'    => $item['nama_produk'],
                        'total_terjual'  => $item['total_terjual'],
                        'jumlah_pembeli' => count($item['list_pembeli'])
                    ];
                })->sortByDesc('total_terjual')->take(4)->values()->all();
            };

            $data_ritel = $applyFilter(DB::table('pesanan'))->select('produk', 'nama')->get();
            $data_mitra = $applyFilter(DB::table('pesanan_mitra'))->select('produk', 'id_mitra')->get();

            $top_produk_ritel = $prosesTopProduk($data_ritel, 'nama');
            $top_produk_mitra = $prosesTopProduk($data_mitra, 'id_mitra');

            // ── 5. Histori Aktivitas Pelanggan & Mitra Terbaru ──
            $p = $applyFilter(DB::table('pesanan'))
                ->select('created_at', DB::raw("'Pelanggan' as tipe"), 'nama', 'produk', 'total', 'status')
                ->orderBy('created_at', 'desc')
                ->limit(6)
                ->get();

            $m = $applyFilter(DB::table('pesanan_mitra'))
                ->select('created_at', DB::raw("'Mitra' as tipe"), 'nama_pemilik as nama', 'produk', 'total', 'status')
                ->orderBy('created_at', 'desc')
                ->limit(6)
                ->get();

            $transaksi = $p->merge($m)
                ->sortByDesc('created_at')
                ->take(6) 
                ->values()
                ->map(function ($item) {
                    $loyalitas = 'Baru';
                    if ($item->tipe === 'Mitra') {
                        $loyalitas = 'Mitra';
                    } else {
                        $order_count = DB::table('pesanan')->where('nama', $item->nama)->count();
                        $loyalitas = $order_count > 1 ? 'Loyal' : 'Baru';
                    }
                    return [
                        'tipe'       => $item->tipe,
                        'nama'       => $item->nama ?? 'Tanpa Nama',
                        'loyalitas'  => $loyalitas,
                        'produk'     => $item->produk ?? '-',
                        'total'      => $item->total ?? 0,
                        'status'     => $item->status ?? 'Pending',
                        'menit_lalu' => max(0, round((time() - strtotime($item->created_at)) / 60)),
                    ];
                });

            return response()->json([
                'kpi' => [
                    'total_pelanggan'    => $total_pelanggan,
                    'trend_pelanggan'    => 0,
                    'total_mitra'        => $total_mitra,
                    'trend_mitra'        => 0,
                    'persentase_retensi' => $persentase_retensi,
                    'trend_retensi'      => 0,
                    'rata_kepuasan'      => $rata_kepuasan,
                    'trend_kepuasan'     => 0
                ],
                'chart_mingguan' => [
                    'labels'            => $labels,
                    'pelanggan_retensi' => $pelanggan_mingguan, 
                    'mitra_retensi'     => $mitra_mingguan,     
                ],
                'top_produk_ritel'  => $top_produk_ritel,
                'top_produk_mitra'  => $top_produk_mitra,
                'transaksi_terbaru' => $transaksi,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'line'  => $e->getLine(),
            ], 500);
        }
    }

    public function printDashboard(Request $request)
    {
        $tgl_mulai = $request->tanggal_mulai ? $request->tanggal_mulai . ' 00:00:00' : now()->subDays(7)->startOfDay();
        $tgl_akhir = $request->tanggal_akhir ? $request->tanggal_akhir . ' 23:59:59' : now()->endOfDay();

        // ── 1. KPI CRM (Semua Waktu) ──
        $total_pelanggan = DB::table('pesanan')->distinct('nama')->count('nama');
        $total_mitra     = DB::table('pesanan_mitra')->distinct('id_mitra')->count('id_mitra');
        $total_semua_akun = $total_pelanggan + $total_mitra;

        $repeat_retail = DB::table('pesanan')->select('nama', DB::raw('count(*) as total'))->groupBy('nama')->havingRaw('count(*) > 1')->get()->count();
        $repeat_mitra  = DB::table('pesanan_mitra')->select('id_mitra', DB::raw('count(*) as total'))->groupBy('id_mitra')->havingRaw('count(*) > 1')->get()->count();
        
        $total_repeat = $repeat_retail + $repeat_mitra;
        $persentase_retensi = $total_semua_akun > 0 ? round(($total_repeat / $total_semua_akun) * 100) : 0;

        $avg_ritel = DB::table('feedback')->avg('rating') ?? 0;
        $count_ritel = DB::table('feedback')->count();
        $avg_mitra = DB::table('feedback_mitra')->avg('rating') ?? 0;
        $count_mitra = DB::table('feedback_mitra')->count();
        $total_ulasan = $count_ritel + $count_mitra;
        $rata_kepuasan = $total_ulasan > 0 ? round((($avg_ritel * $count_ritel) + ($avg_mitra * $count_mitra)) / $total_ulasan, 1) : 0;

        $kpi = [
            'total_pelanggan'    => $total_pelanggan,
            'total_mitra'        => $total_mitra,
            'persentase_retensi' => $persentase_retensi,
            'rata_kepuasan'      => $rata_kepuasan
        ];

        // ── 2. Grafik Mingguan ──
        $namaHari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        $labels = []; 
        $pelanggan_mingguan = []; 
        $mitra_mingguan = [];

        for ($i = 6; $i >= 0; $i--) {
            $date     = date('Y-m-d', strtotime("-$i days"));
            $labels[] = $namaHari[date('w', strtotime($date))];
            $pelanggan_mingguan[] = DB::table('pesanan')->whereDate('created_at', $date)->count();
            $mitra_mingguan[]     = DB::table('pesanan_mitra')->whereDate('created_at', $date)->count();
        }
        
        $chart_mingguan = [
            'labels'            => $labels,
            'pelanggan_retensi' => $pelanggan_mingguan, 
            'mitra_retensi'     => $mitra_mingguan,     
        ];

        // ── 3. Preferensi Produk ──
        $prosesTopProduk = function($dataPesanan, $kolomKeyIdentifier) {
            $rekap = [];
            foreach ($dataPesanan as $row) {
                if (empty($row->produk)) continue;
                $items = explode(',', $row->produk);
                foreach ($items as $item) {
                    if (preg_match('/(.*?)\((\d+)\)/', trim($item), $matches)) {
                        $nama_produk = trim($matches[1]);
                        $qty = (int)$matches[2];
                        $identifier = $row->$kolomKeyIdentifier;

                        if (!isset($rekap[$nama_produk])) {
                            $rekap[$nama_produk] = ['nama_produk' => $nama_produk, 'total_terjual' => 0, 'list_pembeli' => []];
                        }
                        $rekap[$nama_produk]['total_terjual'] += $qty;
                        if (!in_array($identifier, $rekap[$nama_produk]['list_pembeli'])) {
                            $rekap[$nama_produk]['list_pembeli'][] = $identifier;
                        }
                    }
                }
            }
            return collect($rekap)->map(function ($item) {
                return ['nama_produk' => $item['nama_produk'], 'total_terjual' => $item['total_terjual'], 'jumlah_pembeli' => count($item['list_pembeli'])];
            })->sortByDesc('total_terjual')->take(5)->values()->all();
        };

        $data_ritel = DB::table('pesanan')->whereBetween('created_at', [$tgl_mulai, $tgl_akhir])->select('produk', 'nama')->get();
        $data_mitra = DB::table('pesanan_mitra')->whereBetween('created_at', [$tgl_mulai, $tgl_akhir])->select('produk', 'id_mitra')->get();
        
        $top_produk_ritel = $prosesTopProduk($data_ritel, 'nama');
        $top_produk_mitra = $prosesTopProduk($data_mitra, 'id_mitra');

        // ── 4. Histori Transaksi ──
        $p = DB::table('pesanan')
            ->whereBetween('created_at', [$tgl_mulai, $tgl_akhir])
            ->select('created_at', DB::raw("'Pelanggan' as tipe"), 'nama', 'produk', 'total', 'status')
            ->get();

        $m = DB::table('pesanan_mitra')
            ->whereBetween('created_at', [$tgl_mulai, $tgl_akhir])
            ->select('created_at', DB::raw("'Mitra' as tipe"), 'nama_pemilik as nama', 'produk', 'total', 'status')
            ->get();

        $transaksi_terbaru = $p->merge($m)->sortByDesc('created_at')->values()->map(function ($item) {
            $loyalitas = 'Baru';
            if ($item->tipe === 'Mitra') {
                $loyalitas = 'Mitra';
            } else {
                $order_count = DB::table('pesanan')->where('nama', $item->nama)->count();
                $loyalitas = $order_count > 1 ? 'Loyal' : 'Baru';
            }
            return [
                'tipe'      => $item->tipe,
                'nama'      => $item->nama ?? 'Tanpa Nama',
                'loyalitas' => $loyalitas,
                'produk'    => $item->produk ?? '-',
                'total'     => $item->total ?? 0,
                'status'    => $item->status ?? 'Pending',
                'created_at'=> $item->created_at,
            ];
        });

        return view('admin.dashboard_print', compact(
            'kpi', 
            'chart_mingguan', 
            'top_produk_ritel', 
            'top_produk_mitra', 
            'transaksi_terbaru'
        ));
    }
}