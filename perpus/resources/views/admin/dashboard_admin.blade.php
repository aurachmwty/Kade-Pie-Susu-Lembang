@extends('admin.index_admin')

@section('konten_admin')

@php
    $roleAdmin = Session::get('role_admin');
@endphp

<div class="container-fluid px-4 py-3">

    {{-- Header --}}
    <div class="row mb-4 align-items-center">
        <div class="col-md-6 col-12 mb-3 mb-md-0">
            <div class="d-flex align-items-center">
                <div class="header-icon-wrap me-3">
                    <i class="fas fa-users-cog"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0 page-title">Dashboard CRM Kade Pie Susu</h4>
                    <p class="text-muted mb-0 small">Analisis hubungan dan retensi pelanggan &mdash;
                        <span id="live-clock" class="fw-semibold text-primary"></span>
                    </p>
                </div>
            </div>
        </div>

        {{-- Filter Tanggal Dinamis --}}
        <div class="col-md-6 col-12 d-flex justify-content-md-end align-items-center gap-2">
            <div class="input-group input-group-sm shadow-sm" style="max-width: 350px;">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-calendar-alt"></i></span>
                <input type="date" id="start_date" class="form-control border-start-0 ps-0" title="Tanggal Mulai">
                <span class="input-group-text bg-light border-start-0 border-end-0">s/d</span>
                <input type="date" id="end_date" class="form-control border-start-0 ps-0" title="Tanggal Akhir">
                <button class="btn btn-primary px-3 fw-bold" id="refreshBtn" onclick="loadDashboardData()">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
            </div>
        </div>
    </div>

    {{-- KPI Cards CRM --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="kpi-card kpi-blue">
                <div class="kpi-icon"><i class="fas fa-users"></i></div>
                <div class="kpi-body">
                    <small>TOTAL PELANGGAN (RETAIL)</small>
                    <div class="kpi-value" id="kpi-pelanggan">
                        <span class="spinner-border spinner-border-sm text-primary"></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kpi-card kpi-amber">
                <div class="kpi-icon"><i class="fas fa-handshake"></i></div>
                <div class="kpi-body">
                    <small>TOTAL MITRA (GROSIR)</small>
                    <div class="kpi-value" id="kpi-mitra">
                        <span class="spinner-border spinner-border-sm text-warning"></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kpi-card kpi-green">
                <div class="kpi-icon"><i class="fas fa-sync-alt"></i></div>
                <div class="kpi-body">
                    <small>TINGKAT RETENSI (REPEAT)</small>
                    <div class="kpi-value" id="kpi-retensi">
                        <span class="spinner-border spinner-border-sm text-success"></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kpi-card kpi-rose">
                <div class="kpi-icon"><i class="fas fa-star"></i></div>
                <div class="kpi-body">
                    <small>RATA-RATA KEPUASAN</small>
                    <div class="kpi-value" id="kpi-kepuasan">
                        <span class="spinner-border spinner-border-sm text-danger"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts & Analisis Produk (Tabs) --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-7">
            <div class="chart-card h-100">
                <div class="chart-header">
                    <div>
                        <h6 class="fw-bold mb-0"><i class="fas fa-chart-line me-2 text-primary"></i>Tren Retensi (Pelanggan vs Mitra)</h6>
                        <small class="text-muted" id="chart-subtitle">Memuat periode data...</small>
                    </div>
                    <div id="chart-loading" class="spinner-border spinner-border-sm text-primary" style="display:none;"></div>
                </div>
                <canvas id="crmBarChart" style="max-height:280px;"></canvas>
            </div>
        </div>
        
        <div class="col-lg-5">
            <div class="chart-card h-100">
                <div class="chart-header mb-2">
                    <h6 class="fw-bold mb-0"><i class="fas fa-box-open me-2 text-warning"></i>Top 4 Produk Terlaris</h6>
                </div>
                
                {{-- Tabs Navigasi --}}
                <ul class="nav nav-tabs custom-tabs mb-3" id="productTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold text-primary" id="retail-tab" data-bs-toggle="tab" data-bs-target="#tab-retail" type="button" role="tab">Pelanggan Ritel</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold text-warning" id="mitra-tab" data-bs-toggle="tab" data-bs-target="#tab-mitra" type="button" role="tab">Mitra Grosir</button>
                    </li>
                </ul>

                {{-- Konten Tabs --}}
                <div class="tab-content" id="productTabsContent">
                    <div class="tab-pane fade show active" id="tab-retail" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-borderless table-hover align-middle mb-0">
                                <tbody id="top-products-retail">
                                    <tr><td class="text-center py-4"><span class="spinner-border spinner-border-sm text-primary"></span></td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="tab-mitra" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-borderless table-hover align-middle mb-0">
                                <tbody id="top-products-mitra">
                                    <tr><td class="text-center py-4"><span class="spinner-border spinner-border-sm text-warning"></span></td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Transactions Table CRM Focused --}}
    <div class="chart-card mb-4">
        <div class="chart-header">
            <div>
                <h6 class="fw-bold mb-0">
                    <i class="fas fa-user-clock me-2 text-primary"></i>Aktivitas Transaksi Terbaru
                </h6>
                <small class="text-muted" id="last-update-text">Memuat data histori transaksi...</small>
            </div>
            <span id="badge-total" class="badge bg-primary rounded-pill px-3"></span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr class="small text-muted text-uppercase" style="letter-spacing:.4px;">
                        <th>Segmen</th>
                        <th>Nama</th>
                        <th>Status Loyalitas</th>
                        <th>Produk</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="transaction-body">
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="spinner-border text-primary" role="status"></div>
                            <div class="small text-muted mt-2">Memuat aktivitas transaksi...</div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Toast Notification --}}
<div class="position-fixed bottom-0 end-0 p-3" style="z-index:9999">
    <div id="toastMsg" class="toast align-items-center text-white border-0" role="alert" aria-live="assertive">
        <div class="d-flex">
            <div class="toast-body fw-semibold" id="toastText">Data berhasil diperbarui.</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let barChart = null;

// ── Live Clock ────────────────────────────────────────────
function updateClock() {
    document.getElementById('live-clock').textContent =
        new Date().toLocaleString('id-ID', {
            weekday:'long', day:'numeric', month:'long',
            year:'numeric', hour:'2-digit', minute:'2-digit', second:'2-digit'
        });
}
setInterval(updateClock, 1000);
updateClock();

// ── Setup Tanggal Default (7 Hari Terakhir) ───────────────
function setupDefaultDates() {
    const today = new Date();
    const lastWeek = new Date();
    lastWeek.setDate(today.getDate() - 7);
    
    // Format YYYY-MM-DD
    const formatDate = (date) => {
        const y = date.getFullYear();
        const m = String(date.getMonth() + 1).padStart(2, '0');
        const d = String(date.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    };

    document.getElementById('end_date').value = formatDate(today);
    document.getElementById('start_date').value = formatDate(lastWeek);
}

// ── Helpers ───────────────────────────────────────────────
function formatRupiah(val) {
    val = parseFloat(val) || 0;
    if (val >= 1_000_000_000) return 'Rp ' + (val / 1_000_000_000).toFixed(1) + 'M';
    if (val >= 1_000_000)     return 'Rp ' + (val / 1_000_000).toFixed(1) + 'Jt';
    if (val >= 1_000)         return 'Rp ' + (val / 1_000).toFixed(0) + 'K';
    return 'Rp ' + val;
}

function showToast(msg, type = 'success') {
    const el = document.getElementById('toastMsg');
    el.className = `toast align-items-center text-white border-0 bg-${type}`;
    document.getElementById('toastText').textContent = msg;
    bootstrap.Toast.getOrCreateInstance(el, { delay: 3000 }).show();
}

function getStatusBadge(status) {
    const map = {
        'Selesai'             : { cls: 'bg-success-light text-success',   icon: 'fa-check-circle'   },
        'Siap Kirim'          : { cls: 'bg-info-light text-info',         icon: 'fa-box'            },
        'Dikirim'             : { cls: 'bg-info-light text-info',         icon: 'fa-truck'          },
        'Diproses'            : { cls: 'bg-warning-light text-warning',   icon: 'fa-cog'            },
        'Menunggu Pembayaran' : { cls: 'bg-secondary-light text-secondary', icon: 'fa-clock'          },
        'Menunggu Konfirmasi' : { cls: 'bg-warning-light text-warning',   icon: 'fa-hourglass-half' },
        'Pending'             : { cls: 'bg-secondary-light text-secondary', icon: 'fa-clock'          },
        'Dibatalkan'          : { cls: 'bg-danger-light text-danger',     icon: 'fa-times-circle'   },
    };
    const s = map[status] || { cls: 'bg-secondary-light text-secondary', icon: 'fa-circle' };
    return `<span class="badge rounded-pill ${s.cls} px-3 py-2">
                <i class="fas ${s.icon} me-1"></i>${status ?? '-'}
            </span>`;
}

// ── Main Fetch dengan Parameter Tanggal ───────────────────
async function loadDashboardData() {
    const btn = document.getElementById('refreshBtn');
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Memuat...';
    document.getElementById('chart-loading').style.display = 'inline-block';

    try {
        // Gabungkan rentang tanggal ke URL API
        let url = new URL("{{ route('admin.dashboard.data') }}", window.location.origin);
        if (startDate) url.searchParams.append('start_date', startDate);
        if (endDate) url.searchParams.append('end_date', endDate);

        const response = await fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept'          : 'application/json',
            }
        });

        if (!response.ok) {
            const errData = await response.json().catch(() => ({}));
            throw new Error(errData.error || 'HTTP Error ' + response.status);
        }

        const data = await response.json();

        if (data.error) throw new Error(data.error);

        renderKPI(data.kpi);
        renderCharts(data.chart_mingguan);
        
        renderTopProducts(data.top_produk_ritel, 'top-products-retail', '#0d6efd', 'pelanggan');
        renderTopProducts(data.top_produk_mitra, 'top-products-mitra', '#ffc107', 'mitra');
        
        renderTransaksi(data.transaksi_terbaru);

        // Update teks subtitle chart sesuai rentang waktu yang dipilih
        const chartSubtitle = (startDate && endDate) 
            ? `Periode data: ${startDate} s/d ${endDate}` 
            : 'Menampilkan seluruh periode data';
        document.getElementById('chart-subtitle').textContent = chartSubtitle;

        document.getElementById('last-update-text').textContent =
            'Terakhir diperbarui: ' + new Date().toLocaleTimeString('id-ID');
        document.getElementById('badge-total').textContent =
            (data.transaksi_terbaru?.length ?? 0) + ' Interaksi';

        showToast('Data CRM berhasil difilter!', 'success');

    } catch (err) {
        console.error('[Dashboard Error]', err);
        document.getElementById('transaction-body').innerHTML = `
            <tr><td colspan="6" class="text-center py-5 text-danger">
                <i class="fas fa-exclamation-triangle fa-2x mb-2 d-block"></i>
                <strong>Gagal memuat data</strong><br>
                <small class="text-muted">${err.message}</small>
            </td></tr>`;
        showToast('Gagal: ' + err.message, 'danger');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-filter me-1"></i> Filter';
        document.getElementById('chart-loading').style.display = 'none';
    }
}

// ── Render KPI CRM ────────────────────────────────────────────
function renderKPI(kpi) {
    document.getElementById('kpi-pelanggan').innerHTML =
        `<strong>${kpi.total_pelanggan}</strong> <span class="fs-6 fw-normal text-muted">Akun</span>`;

    document.getElementById('kpi-mitra').innerHTML =
        `<strong>${kpi.total_mitra}</strong> <span class="fs-6 fw-normal text-muted">Akun</span>`;

    document.getElementById('kpi-retensi').innerHTML =
        `<strong>${kpi.persentase_retensi}%</strong>`;

    document.getElementById('kpi-kepuasan').innerHTML =
        `<strong>${kpi.rata_kepuasan}</strong> <span class="fs-6 fw-normal text-warning"><i class="fas fa-star"></i></span>`;
}

// ── Render Top Produk Dinamis (Tab Ritel & Mitra) ──────────────
function renderTopProducts(produk, elementId, colorCode, labelTipe) {
    const container = document.getElementById(elementId);
    
    if (!produk || produk.length === 0) {
        container.innerHTML = `<tr><td colspan="3" class="text-center py-4 text-muted small">Belum ada data penjualan produk pada periode ini.</td></tr>`;
        return;
    }

    const rows = produk.map((p, i) => `
        <tr>
            <td style="width: 40px;">
                <div class="fw-bold bg-light rounded-circle text-center d-flex align-items-center justify-content-center" 
                     style="width: 30px; height: 30px; color: ${colorCode};">
                     ${i+1}
                </div>
            </td>
            <td>
                <strong>${p.nama_produk}</strong><br>
                <small class="text-muted">Diminati oleh ${p.jumlah_pembeli} ${labelTipe}</small>
            </td>
            <td class="text-end fw-bold text-success">${p.total_terjual} Box</td>
        </tr>`).join('');

    container.innerHTML = rows;
}

// ── Render Grafik Bar Perbandingan ────────────────────────────
function renderCharts(chart) {
    if (barChart) barChart.destroy();
    barChart = new Chart(document.getElementById('crmBarChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: chart.labels,
            datasets: [
                { 
                    label: 'Pelanggan Ritel', 
                    data: chart.pelanggan_retensi, 
                    backgroundColor: 'rgba(13,110,253,0.85)',
                    borderRadius: 4
                },
                { 
                    label: 'Mitra Grosir', 
                    data: chart.mitra_retensi, 
                    backgroundColor: 'rgba(255,193,7,0.85)',
                    borderRadius: 4
                }
            ]
        },
        options: { 
            responsive: true, 
            plugins: { legend: { position: 'top' } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 } } }
        }
    });
}

// ── Render Tabel Transaksi / Interaksi ────────────────────────────────
function renderTransaksi(transaksi) {
    if (!transaksi || transaksi.length === 0) {
        document.getElementById('transaction-body').innerHTML = `
            <tr><td colspan="6" class="text-center py-5 text-muted">
                <i class="fas fa-users-slash fa-2x mb-2 d-block"></i>
                Belum ada aktivitas pelanggan pada rentang tanggal tersebut.
            </td></tr>`;
        return;
    }

    const rows = transaksi.map(t => {
        const tipeBadge = t.tipe === 'Mitra'
            ? `<span class="badge bg-warning text-dark px-2 py-1"><i class="fas fa-handshake me-1"></i> Mitra</span>`
            : `<span class="badge bg-primary px-2 py-1"><i class="fas fa-user me-1"></i> Ritel</span>`;

        const loyalitasBadge = t.loyalitas === 'Loyal' || t.loyalitas === 'Mitra'
            ? `<span class="badge bg-success-light text-success px-2 py-1"><i class="fas fa-medal me-1"></i> ${t.loyalitas}</span>`
            : `<span class="badge bg-info-light text-info px-2 py-1"><i class="fas fa-user-plus me-1"></i> Baru</span>`;

        return `
        <tr>
            <td>${tipeBadge}</td>
            <td><strong>${t.nama ?? '-'}</strong></td>
            <td>${loyalitasBadge}</td>
            <td class="text-muted small" style="max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="${t.produk ?? '-'}">${t.produk ?? '-'}</td>
            <td class="fw-bold small">${formatRupiah(t.total)}</td>
            <td>${getStatusBadge(t.status)}</td>
        </tr>`;
    }).join('');

    document.getElementById('transaction-body').innerHTML = rows;
}

// ── Load Data Saat Halaman Selesai Dimuat ───────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    setupDefaultDates(); // Isi input tanggal dengan rentang 7 hari terakhir
    loadDashboardData(); // Memanggil data awal
});

</script>

<style>
.page-title { font-size: 1.25rem; color: #1a202c; }

.header-icon-wrap {
    width: 44px; height: 44px; border-radius: 12px;
    background: linear-gradient(135deg, #0d6efd, #6ea8fe);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 1.1rem;
}

/* KPI Cards */
.kpi-card {
    background: #fff;
    border-radius: 14px;
    padding: 18px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: 0 2px 12px rgba(0,0,0,.06);
    border-left: 5px solid transparent;
    transition: transform .15s ease, box-shadow .15s ease;
}
.kpi-card:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,.1); }
.kpi-blue  { border-color: #0d6efd; }
.kpi-amber { border-color: #ffc107; }
.kpi-green { border-color: #198754; }
.kpi-rose  { border-color: #dc3545; }

.kpi-icon {
    width: 52px; height: 52px; border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem; flex-shrink: 0;
}
.kpi-blue  .kpi-icon { background: #e8f0ff; color: #0d6efd; }
.kpi-amber .kpi-icon { background: #fff8e1; color: #e0a800; }
.kpi-green .kpi-icon { background: #e9f7ef; color: #198754; }
.kpi-rose  .kpi-icon { background: #fdecea; color: #dc3545; }

.kpi-body small { font-size:.68rem; color:#6c757d; font-weight:700; letter-spacing:.4px; text-transform:uppercase; }
.kpi-value { font-size:1.6rem; font-weight:800; line-height:1.2; color:#1a202c; }
.kpi-sub   { font-size:.8rem; }

/* Chart Cards */
.chart-card {
    background: #fff;
    border-radius: 16px;
    padding: 22px;
    box-shadow: 0 2px 12px rgba(0,0,0,.06);
}
.chart-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 16px;
}

/* Custom Tabs */
.custom-tabs { border-bottom: 2px solid #f0f0f0; }
.custom-tabs .nav-link { 
    border: none; 
    background: transparent; 
    color: #6c757d; 
    border-bottom: 2px solid transparent; 
    padding: 0.5rem 1rem; 
    margin-bottom: -2px; 
    transition: all 0.2s; 
}
.custom-tabs .nav-link:hover { color: #1a202c; border-bottom-color: #dee2e6; }
.custom-tabs .nav-link.active#retail-tab { color: #0d6efd !important; border-bottom-color: #0d6efd; }
.custom-tabs .nav-link.active#mitra-tab { color: #ffc107 !important; border-bottom-color: #ffc107; }

/* Table */
.table thead th { font-size:.72rem; font-weight:700; border-bottom:2px solid #f0f0f0; }
.table tbody tr { transition: background .1s; }
.table td { vertical-align: middle; }

/* Status Badges */
.bg-success-light   { background: #d4edda; }
.bg-info-light      { background: #d1ecf1; }
.bg-warning-light   { background: #fff3cd; }
.bg-secondary-light { background: #e2e3e5; }
.bg-danger-light    { background: #f8d7da; }
</style>

@endsection