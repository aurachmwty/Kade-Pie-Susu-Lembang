<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan CRM Live — Kade Pie Susu</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #1a202c; padding: 24px; }

        /* ── Header ── */
        .print-header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #0d6efd; padding-bottom: 12px; }
        .print-header h3 { font-size: 18px; font-weight: 800; color: #0d6efd; }
        .print-header p  { font-size: 11px; color: #6c757d; margin-top: 4px; }

        /* ── KPI ── */
        .kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 20px; }
        .kpi-box  { border: 1px solid #dee2e6; border-radius: 10px; padding: 14px; text-align: center; }
        .kpi-box small { font-size: 9px; text-transform: uppercase; letter-spacing: .4px; color: #6c757d; font-weight: 700; }
        .kpi-box strong { display: block; font-size: 22px; font-weight: 800; color: #1a202c; margin: 4px 0 2px; }
        .kpi-box span   { font-size: 11px; color: #6c757d; }

        /* ── Charts & Top Products ── */
        .chart-section { display: grid; grid-template-columns: 1fr; gap: 16px; margin-bottom: 20px; }
        .product-section { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px; }
        .chart-box { border: 1px solid #dee2e6; border-radius: 10px; padding: 14px; }
        .chart-box h6 { font-size: 12px; font-weight: 700; margin-bottom: 12px; color: #0d6efd; border-bottom: 1px dashed #dee2e6; padding-bottom: 8px;}
        
        /* ── Table ── */
        .section-title { font-size: 13px; font-weight: 700; color: #0d6efd; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; font-size: 11px; }
        thead th { background: #e8f0ff; font-weight: 700; text-align: left;
            padding: 8px 10px; border: 1px solid #c5d3f0; font-size: 10px;
            text-transform: uppercase; letter-spacing: .3px; }
        tbody td { padding: 7px 10px; border: 1px solid #dee2e6; vertical-align: middle; }
        tbody tr:nth-child(even) { background: #f8f9fa; }
        
        .table-borderless td { border: none; border-bottom: 1px solid #f0f0f0; padding: 6px 0;}
        .table-borderless tr:last-child td { border-bottom: none; }
        
        /* ── Badges ── */
        .badge-tipe { font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 20px; display: inline-block; }
        .badge-pelanggan { background: #e8f0ff; color: #0d6efd; }
        .badge-mitra     { background: #fff8e1; color: #b07d00; }
        
        .badge-loyalitas { font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 4px; display: inline-block; }
        .badge-loyal { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .badge-baru  { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }

        /* ── Footer ── */
        .print-footer { text-align: center; margin-top: 20px; font-size: 10px; color: #adb5bd;
            border-top: 1px solid #dee2e6; padding-top: 10px; }

        @media print {
            body { padding: 0; }
            @page { margin: 1.5cm; }
        }
    </style>
</head>
<body>

    {{-- Header --}}
    <div class="print-header">
        <h3>Laporan Customer Relationship Management (CRM) — Kade Pie Susu</h3>
        
        @php
            // Karena ini Cetak Live, kita otomatis menggunakan 7 hari terakhir
            $tglMulai = now()->subDays(7)->translatedFormat('d F Y');
            $tglAkhir = now()->translatedFormat('d F Y');
        @endphp
        
        <p style="font-weight: 700; color: #1a202c; font-size: 13px; margin-top: 8px; margin-bottom: 4px;">
            Status Data: Live Snapshot ({{ $tglMulai }} – {{ $tglAkhir }})
        </p>
        
        <p>Dicetak pada: {{ now()->translatedFormat('l, d F Y — H:i') }} WIB</p>
    </div>

    {{-- KPI CRM --}}
    <div class="kpi-grid">
        <div class="kpi-box">
            <small>Total Pelanggan</small>
            <strong>{{ $kpi['total_pelanggan'] ?? 0 }}</strong>
            <span>Akun Retail</span>
        </div>
        <div class="kpi-box">
            <small>Total Mitra</small>
            <strong>{{ $kpi['total_mitra'] ?? 0 }}</strong>
            <span>Akun Grosir</span>
        </div>
        <div class="kpi-box">
            <small>Tingkat Retensi</small>
            <strong>{{ $kpi['persentase_retensi'] ?? 0 }}%</strong>
            <span>Repeat Order</span>
        </div>
        <div class="kpi-box">
            <small>Rata-Rata Kepuasan</small>
            <strong>{{ $kpi['rata_kepuasan'] ?? 0 }}</strong>
            <span>Bintang</span>
        </div>
    </div>

    {{-- Chart Bar (Retensi) --}}
    <div class="chart-section">
        <div class="chart-box">
            <h6>Tren Retensi (Pelanggan Ritel vs Mitra Grosir)</h6>
            <canvas id="barChart" style="max-height:220px;"></canvas>
        </div>
    </div>

    {{-- Top Produk (Dijejer 2 Kolom) --}}
    <div class="product-section">
        {{-- Tabel Top Ritel --}}
        <div class="chart-box">
            <h6 style="color: #0d6efd;">Top Produk (Pelanggan Ritel)</h6>
            <table class="table-borderless">
                <tbody>
                    @forelse($top_produk_ritel ?? [] as $pr)
                    <tr>
                        <td style="width: 20px; font-weight:bold; color:#0d6efd;">{{ $loop->iteration }}</td>
                        <td>
                            <strong>{{ $pr['nama_produk'] }}</strong><br>
                            <span style="font-size: 9px; color: #6c757d;">Diminati oleh {{ $pr['jumlah_pembeli'] }} pelanggan</span>
                        </td>
                        <td style="text-align: right; font-weight: bold; color: #198754;">{{ $pr['total_terjual'] }} Box</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" style="text-align:center; color:#6c757d;">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tabel Top Mitra --}}
        <div class="chart-box">
            <h6 style="color: #b07d00;">Top Produk (Mitra Grosir)</h6>
            <table class="table-borderless">
                <tbody>
                    @forelse($top_produk_mitra ?? [] as $pm)
                    <tr>
                        <td style="width: 20px; font-weight:bold; color:#ffc107;">{{ $loop->iteration }}</td>
                        <td>
                            <strong>{{ $pm['nama_produk'] }}</strong><br>
                            <span style="font-size: 9px; color: #6c757d;">Diminati oleh {{ $pm['jumlah_pembeli'] }} mitra</span>
                        </td>
                        <td style="text-align: right; font-weight: bold; color: #198754;">{{ $pm['total_terjual'] }} Box</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" style="text-align:center; color:#6c757d;">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tabel Aktivitas CRM --}}
    <div class="section-title">Riwayat Interaksi & Transaksi Pelanggan (Terbaru)</div>
    <table>
        <thead>
            <tr>
                <th>Segmen</th>
                <th>Tanggal Interaksi</th>
                <th>Nama Pelanggan / Toko</th>
                <th>Status Loyalitas</th>
                <th>Produk</th>
                <th>Status Pesanan</th>
                <th style="text-align:right;">Total Bayar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi_terbaru ?? [] as $t)
            <tr>
                <td>
                    <span class="badge-tipe {{ $t['tipe'] === 'Mitra' ? 'badge-mitra' : 'badge-pelanggan' }}">
                        {{ $t['tipe'] }}
                    </span>
                </td>
                <td>{{ \Carbon\Carbon::parse($t['created_at'] ?? now())->format('d/m/Y H:i') }}</td>
                <td style="font-weight: bold;">{{ $t['nama'] ?? '-' }}</td>
                <td>
                    @if($t['tipe'] === 'Mitra')
                        <span class="badge-loyalitas badge-mitra">Mitra Aktif</span>
                    @else
                        <span class="badge-loyalitas {{ $t['loyalitas'] === 'Loyal' ? 'badge-loyal' : 'badge-baru' }}">
                            {{ $t['loyalitas'] === 'Loyal' ? 'Pelanggan Loyal' : 'Pelanggan Baru' }}
                        </span>
                    @endif
                </td>
                <td style="max-width: 150px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $t['produk'] ?? '-' }}">
                    {{ $t['produk'] ?? '-' }}
                </td>
                <td>{{ $t['status'] ?? '-' }}</td>
                <td style="text-align:right; font-weight:bold;">Rp {{ number_format($t['total'] ?? 0, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;padding:20px;color:#6c757d;">
                    Tidak ada aktivitas transaksi saat ini.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="print-footer">
        Laporan CRM ini digenerate otomatis oleh sistem Kade Pie Susu &bull; {{ now()->format('Y') }}
    </div>

    <script>
        // Data dari Controller (Diparsing via JSON)
        const labels         = @json($chart_mingguan['labels'] ?? []);
        const pelangganRitel = @json($chart_mingguan['pelanggan_retensi'] ?? []);
        const mitraGrosir    = @json($chart_mingguan['mitra_retensi'] ?? []);

        // Bar Chart (Pelanggan Ritel vs Mitra Grosir)
        new Chart(document.getElementById('barChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    { label: 'Pelanggan Ritel', data: pelangganRitel, backgroundColor: 'rgba(13,110,253,0.85)', borderRadius: 4 },
                    { label: 'Mitra Grosir',    data: mitraGrosir,    backgroundColor: 'rgba(255,193,7,0.85)',  borderRadius: 4 }
                ]
            },
            options: {
                responsive: true, 
                maintainAspectRatio: false,
                animation: false, // Dimatikan agar print langsung instan selesai tanpa nunggu animasi
                plugins: { legend: { position: 'top' } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 } } }
            }
        });

        // Auto-print setelah rendering awal selesai
        window.addEventListener('load', () => setTimeout(() => window.print(), 500));
    </script>
</body>
</html>