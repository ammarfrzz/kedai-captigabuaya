@extends('admin.layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <h1>Dashboard</h1>
        <p>Selamat datang kembali. Berikut ringkasan operasional Kedai Cap Tiga Buaya.</p>
    </div>
    <div class="page-header-right">
        <a href="{{ route('home') }}" target="_blank" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i> Kunjungi Toko
        </a>
    </div>
</div>

{{-- STAT CARDS UTAMA --}}
<div class="stat-grid" style="margin-bottom:24px;">
    {{-- Total Omset --}}
    <div class="stat-card">
        <div>
            <div class="stat-label">Total Omset</div>
            @if($totalRevenue > 0)
                <div class="stat-value" style="color:var(--green-700);">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div class="stat-note">Semua pesanan lunas</div>
            @else
                <div class="stat-value" style="color:var(--text-3); font-size:18px;">-</div>
                <div class="stat-note">Belum ada transaksi lunas</div>
            @endif
        </div>
        <div class="stat-icon" style="width:46px; height:46px; border-radius:12px; background:rgba(255,255,255,0.7); backdrop-filter:blur(8px); -webkit-backdrop-filter:blur(8px); border:1px solid rgba(229,233,230,0.85); box-shadow:0 4px 12px rgba(0,0,0,0.03), inset 0 1px 0 rgba(255,255,255,0.9); color:#111827; display:flex; align-items:center; justify-content:center;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect width="20" height="14" x="2" y="5" rx="2"></rect>
                <line x1="2" x2="22" y1="10" y2="10"></line>
                <path d="M6 15h2"></path>
                <circle cx="16" cy="15" r="1"></circle>
            </svg>
        </div>
    </div>

    {{-- Total Pesanan --}}
    <div class="stat-card">
        <div>
            <div class="stat-label">Total Pesanan</div>
            @if($totalOrdersCount > 0)
                <div class="stat-value">{{ number_format($totalOrdersCount) }}</div>
                <div class="stat-note">Hari ini: <strong>{{ $todayOrdersCount }}</strong> pesanan</div>
            @else
                <div class="stat-value" style="color:var(--text-3); font-size:18px;">-</div>
                <div class="stat-note">Belum ada pesanan masuk</div>
            @endif
        </div>
        <div class="stat-icon" style="width:46px; height:46px; border-radius:12px; background:rgba(255,255,255,0.7); backdrop-filter:blur(8px); -webkit-backdrop-filter:blur(8px); border:1px solid rgba(229,233,230,0.85); box-shadow:0 4px 12px rgba(0,0,0,0.03), inset 0 1px 0 rgba(255,255,255,0.9); color:#111827; display:flex; align-items:center; justify-content:center;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M16 2v4"></path>
                <path d="M8 2v4"></path>
                <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                <path d="M3 10h18"></path>
                <path d="m9 16 2 2 4-4"></path>
            </svg>
        </div>
    </div>

    {{-- Menu Aktif --}}
    <div class="stat-card">
        <div>
            <div class="stat-label">Menu Aktif</div>
            <div class="stat-value">{{ $activeMenusCount }}</div>
            <div class="stat-note">Item tersedia di menu</div>
        </div>
        <div class="stat-icon" style="width:46px; height:46px; border-radius:12px; background:rgba(255,255,255,0.7); backdrop-filter:blur(8px); -webkit-backdrop-filter:blur(8px); border:1px solid rgba(229,233,230,0.85); box-shadow:0 4px 12px rgba(0,0,0,0.03), inset 0 1px 0 rgba(255,255,255,0.9); color:#111827; display:flex; align-items:center; justify-content:center;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M17 8h1a4 4 0 1 1 0 8h-1"></path>
                <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z"></path>
                <line x1="6" y1="2" x2="6" y2="4"></line>
                <line x1="10" y1="2" x2="10" y2="4"></line>
                <line x1="14" y1="2" x2="14" y2="4"></line>
            </svg>
        </div>
    </div>

    {{-- Jam Terpadat --}}
    <div class="stat-card">
        <div>
            <div class="stat-label">Jam Terpadat</div>
            @if($peakHour)
                <div class="stat-value" style="font-size:16px; color:#111827;">{{ $peakHour }}</div>
                <div class="stat-note">Jam tersibuk dari data nyata</div>
            @else
                <div class="stat-value" style="color:var(--text-3); font-size:18px;">-</div>
                <div class="stat-note">Belum ada data transaksi</div>
            @endif
        </div>
        <div class="stat-icon" style="width:46px; height:46px; border-radius:12px; background:rgba(255,255,255,0.7); backdrop-filter:blur(8px); -webkit-backdrop-filter:blur(8px); border:1px solid rgba(229,233,230,0.85); box-shadow:0 4px 12px rgba(0,0,0,0.03), inset 0 1px 0 rgba(255,255,255,0.9); color:#111827; display:flex; align-items:center; justify-content:center;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
        </div>
    </div>
</div>

{{-- GRAFIK PENJUALAN & PENDAPATAN --}}
<div class="dash-chart-card">
    <div class="chart-card-header">
        <div class="chart-card-title-wrap">
            <h3>Grafik Penjualan &amp; Pendapatan</h3>
            <p id="chartPeriodSubtitle">
                @if($totalOrdersCount > 0)
                    Periode aktif: {{ $initialChart['periodLabel'] }}
                @else
                    Tren transaksi pesanan dan akumulasi omset Kedai Cap Tiga Buaya
                @endif
            </p>
        </div>

        @if($totalOrdersCount > 0)
        <div class="chart-controls-wrap">
            <div class="chart-tabs-bar" role="group" aria-label="Pilih periode grafik penjualan">
                <button type="button" class="chart-tab" data-period="hari" aria-pressed="false" aria-label="Tampilkan grafik Harian per jam">Harian</button>
                <button type="button" class="chart-tab active" data-period="minggu" aria-pressed="true" aria-label="Tampilkan grafik Minggu Ini">Minggu Ini</button>
                <button type="button" class="chart-tab" data-period="bulan" aria-pressed="false" aria-label="Tampilkan grafik Bulan Ini">Bulan Ini</button>
                <button type="button" class="chart-tab" data-period="tahun" aria-pressed="false" aria-label="Tampilkan grafik 1 Tahun terakhir">1 Tahun</button>
                <button type="button" class="chart-tab" data-period="maks" aria-pressed="false" aria-label="Tampilkan grafik seluruh riwayat Maks">Maks</button>
            </div>

            {{-- Pemilih Tanggal Khusus Mode Harian --}}
            <div class="chart-daily-bar" id="dailyDateToolbar" style="display: none;" aria-label="Navigasi tanggal mode harian">
                <button type="button" class="chart-date-nav-btn" id="btnPrevDay" aria-label="Lihat hari sebelumnya">
                    <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                </button>
                <label for="chartDateInput" class="chart-sr-only">Pilih tanggal laporan harian</label>
                <input
                    type="date"
                    id="chartDateInput"
                    class="chart-date-input"
                    value="{{ $todayDate }}"
                    max="{{ $todayDate }}"
                    aria-label="Pilih tanggal laporan harian"
                >
                <button type="button" class="chart-date-nav-btn" id="btnNextDay" aria-label="Lihat hari berikutnya" disabled>
                    <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                </button>
                <span class="chart-daily-human" id="dailyDateHumanLabel"></span>
            </div>
        </div>
        @endif
    </div>

    @if($totalOrdersCount > 0)
        @php
            $s = $initialChart['summary'];
        @endphp
        {{-- 4 KARTU HIGHLIGHT PERIODE AKTIF --}}
        <div class="dash-highlights">
            <div class="highlight-card">
                <div class="highlight-label" id="stat-omset-title">{{ $s['omsetTitle'] }}</div>
                <div class="highlight-value highlight-value--green" id="stat-omset">
                    {{ $s['omset'] > 0 ? 'Rp ' . number_format($s['omset'], 0, ',', '.') : '-' }}
                </div>
                <div class="highlight-note" id="stat-omset-note">{{ $s['omsetNote'] }}</div>
                <div class="highlight-comparison" id="stat-omset-comparison" style="display: none;"></div>
            </div>

            <div class="highlight-card">
                <div class="highlight-label">Total Transaksi</div>
                <div class="highlight-value" id="stat-transaksi">
                    {{ $s['orders'] > 0 ? $s['orders'] . ' Pesanan' : '-' }}
                </div>
                <div class="highlight-note" id="stat-transaksi-note">{{ $s['ordersNote'] }}</div>
            </div>

            <div class="highlight-card">
                <div class="highlight-label" id="stat-rata-label">{{ $s['avgLabel'] }}</div>
                <div class="highlight-value" id="stat-rata">
                    {{ $s['avg'] > 0 ? 'Rp ' . number_format($s['avg'], 0, ',', '.') : '-' }}
                </div>
                <div class="highlight-note" id="stat-rata-note">{{ $s['avgNote'] }}</div>
            </div>

            <div class="highlight-card">
                <div class="highlight-label">Jam Terpadat</div>
                <div class="highlight-value" id="stat-peak-hour">
                    {{ $s['peakHour'] ?? '-' }}
                </div>
                <div class="highlight-note" id="stat-peak-note">
                    {{ $s['peakHour'] ? 'Pada periode terpilih' : 'Belum ada transaksi' }}
                </div>
            </div>
        </div>

        {{-- EMPTY-PERIOD NOTICE (hanya muncul bila periode terpilih memiliki 0 pesanan) --}}
        <div class="chart-empty-banner" id="chartEmptyBanner" style="{{ $s['orders'] === 0 ? '' : 'display: none;' }}">
            <i class="fa-regular fa-calendar-xmark" aria-hidden="true"></i>
            <span id="chartEmptyText">Belum ada transaksi pada periode ini.</span>
        </div>

        {{-- AREA CANVAS CHART + LOADING & ERROR STATE --}}
        <div class="chart-canvas-wrap" id="chartCanvasWrap">
            <canvas id="salesChart" aria-label="Grafik garis penjualan dan pendapatan"></canvas>

            {{-- Loading State --}}
            <div class="chart-overlay-state" id="chartLoadingOverlay" style="display: none;" aria-busy="true" aria-label="Memuat data grafik">
                <div class="chart-spinner" aria-hidden="true"></div>
                <span>Memuat data grafik...</span>
            </div>

            {{-- Error State --}}
            <div class="chart-overlay-state chart-overlay-state--error" id="chartErrorState" style="display: none;" role="alert">
                <i class="fa-solid fa-triangle-exclamation" style="font-size: 24px;" aria-hidden="true"></i>
                <p id="chartErrorMessage">Gagal memuat data grafik dari server.</p>
                <button type="button" class="btn btn-primary btn-sm" id="btnRetryChart">Coba Lagi</button>
            </div>
        </div>

        {{-- FOOTER GRAFIK & UNDUH CSV --}}
        <div class="chart-card-footer">
            <div class="chart-legend-group">
                <span class="chart-legend-item">
                    <span class="chart-legend-line" aria-hidden="true"></span>
                    <span>Tren Omset Lunas (Garis Lurus)</span>
                </span>
                <span class="chart-drilldown-hint" id="chartDrilldownHint">
                    Klik titik hari pada grafik untuk melihat rincian per jam.
                </span>
            </div>

            <button type="button" class="chart-csv-btn" id="btnDownloadCsv" aria-label="Unduh laporan data grafik periode aktif">
                <i class="fa-solid fa-file-excel" aria-hidden="true"></i>
                <span>Unduh Laporan</span>
            </button>
        </div>

    @else
        {{-- EMPTY STATE GLOBAL: belum ada pesanan sama sekali --}}
        <div style="padding:48px 0; text-align:center; color:var(--text-2);">
            <i class="fa-solid fa-chart-line" style="font-size:40px; opacity:0.3; display:block; margin-bottom:16px;" aria-hidden="true"></i>
            <div style="font-size:15px; font-weight:700; color:var(--text-1); margin-bottom:6px;">Belum ada data penjualan</div>
            <div style="font-size:13px;">Grafik akan tampil otomatis setelah ada pesanan masuk dari pelanggan.</div>
        </div>
    @endif
</div>

@endsection

@push('styles')
<style>
    .chart-sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }

    .dash-chart-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 24px;
        box-shadow: var(--shadow-sm);
        margin-bottom: 24px;
    }

    .chart-card-header {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
        padding-bottom: 18px;
        border-bottom: 1px solid var(--border);
    }

    .chart-card-title-wrap h3 {
        font-size: 16px;
        font-weight: 700;
        color: var(--text-1);
    }

    .chart-card-title-wrap p {
        font-size: 12.5px;
        color: var(--text-2);
        margin-top: 4px;
    }

    .chart-controls-wrap {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 10px;
        max-width: 100%;
    }

    .chart-tabs-bar {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 4px;
        background: var(--bg);
        border-radius: var(--radius-sm);
        padding: 4px;
        border: 1px solid var(--border);
    }

    .chart-tab {
        border: none;
        background: transparent;
        min-height: 34px;
        padding: 6px 12px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--text-2);
        border-radius: 6px;
        cursor: pointer;
        transition: background var(--transition), color var(--transition), box-shadow var(--transition);
        font-family: inherit;
        white-space: nowrap;
    }

    .chart-tab:hover:not(:disabled) {
        color: var(--text-1);
        background: rgba(255, 255, 255, 0.55);
    }

    .chart-tab.active {
        background: #1D3B23;
        color: #FFFFFF;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .14);
    }

    .chart-tab:focus-visible,
    .chart-date-nav-btn:focus-visible,
    .chart-date-input:focus-visible,
    .chart-csv-btn:focus-visible {
        outline: 3px solid #D97706;
        outline-offset: 2px;
    }

    .chart-tab:disabled,
    .chart-date-nav-btn:disabled,
    .chart-csv-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    .chart-daily-bar {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }

    .chart-date-nav-btn {
        min-width: 36px;
        min-height: 36px;
        border-radius: 8px;
        border: 1px solid var(--border);
        background: var(--surface);
        color: var(--text-1);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        transition: background var(--transition), border-color var(--transition);
    }

    .chart-date-nav-btn:hover:not(:disabled) {
        background: var(--green-50);
        border-color: var(--green-500);
        color: #1D3B23;
    }

    .chart-date-input {
        min-height: 36px;
        padding: 5px 10px;
        border-radius: 8px;
        border: 1px solid var(--border);
        background: var(--surface);
        color: var(--text-1);
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .chart-daily-human {
        font-size: 12.5px;
        font-weight: 700;
        color: #1D3B23;
        padding: 4px 10px;
        background: #ECFDF5;
        border: 1px solid #BBF7D0;
        border-radius: 99px;
    }

    .dash-highlights {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }

    .highlight-card {
        background: var(--bg);
        border-radius: var(--radius-md);
        padding: 14px 16px;
        border: 1px solid var(--border);
    }

    .highlight-label {
        font-size: 11.5px;
        color: var(--text-2);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .highlight-value {
        font-size: 19px;
        font-weight: 800;
        color: var(--text-1);
        margin-top: 4px;
        font-variant-numeric: tabular-nums;
    }

    .highlight-value--green {
        color: #1D3B23;
    }

    .highlight-note {
        font-size: 12px;
        color: var(--text-2);
        margin-top: 4px;
    }

    .highlight-comparison {
        margin-top: 6px;
        font-size: 11.5px;
        font-weight: 700;
        color: #1D3B23;
    }

    .highlight-comparison.is-negative {
        color: #991B1B;
    }

    .chart-empty-banner {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        margin-bottom: 14px;
        border-radius: 8px;
        background: #F8FAFC;
        border: 1px dashed #CBD5E1;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
    }

    .chart-canvas-wrap {
        position: relative;
        width: 100%;
        height: 280px;
        padding-top: 8px;
    }

    .chart-overlay-state {
        position: absolute;
        inset: 0;
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(2px);
        border-radius: 10px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 20px;
        text-align: center;
        color: var(--text-1);
        font-size: 13.5px;
        font-weight: 600;
        z-index: 5;
    }

    .chart-overlay-state--error {
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #991B1B;
    }

    .chart-spinner {
        width: 28px;
        height: 28px;
        border: 3px solid #D1FAE5;
        border-top-color: #1D3B23;
        border-radius: 50%;
        animation: chartSpin 0.75s linear infinite;
    }

    @keyframes chartSpin {
        to { transform: rotate(360deg); }
    }

    .chart-card-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 18px;
        padding-top: 14px;
        border-top: 1px solid #f1f5f3;
    }

    .chart-legend-group {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px 18px;
        font-size: 12.5px;
        color: var(--text-2);
    }

    .chart-legend-item {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-weight: 600;
    }

    .chart-legend-line {
        width: 18px;
        height: 3px;
        background: #2d7a40;
        border-radius: 2px;
    }

    .chart-drilldown-hint {
        color: var(--text-2);
        font-size: 12px;
    }

    .chart-csv-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        min-height: 36px;
        padding: 6px 14px;
        border-radius: 8px;
        border: 1.5px solid var(--border);
        background: var(--surface);
        color: var(--text-1);
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        transition: background var(--transition), border-color var(--transition), color var(--transition);
    }

    .chart-csv-btn:hover:not(:disabled) {
        background: var(--green-50);
        border-color: #1D3B23;
        color: #1D3B23;
    }

    @media (prefers-reduced-motion: reduce) {
        .chart-spinner { animation: none; }
        .chart-tab,
        .chart-date-nav-btn,
        .chart-csv-btn { transition: none; }
    }

    @media (max-width: 1024px) {
        .dash-highlights {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 900px) {
        .stat-grid {
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 16px !important;
        }

        .stat-grid .stat-card:nth-child(1),
        .stat-grid .stat-card:nth-child(4) { grid-column: 1 / -1; }

        .stat-grid .stat-card:nth-child(1) {
            background: linear-gradient(135deg, #ecfdf3 0%, #ffffff 72%);
            border-color: #cfe9d9;
        }

        .stat-grid .stat-card:nth-child(1) .stat-value { font-size: 24px; }
        .stat-grid .stat-card:nth-child(2),
        .stat-grid .stat-card:nth-child(3) { padding: 14px !important; }
        .stat-grid .stat-card:nth-child(2) .stat-icon,
        .stat-grid .stat-card:nth-child(3) .stat-icon {
            width: 36px !important;
            height: 36px !important;
        }

        .chart-controls-wrap {
            width: 100%;
            align-items: stretch;
        }

        .dash-chart-card {
            padding: 16px !important;
            border-radius: var(--radius-md) !important;
        }
    }

    @media (max-width: 767px) {
        .chart-tabs-bar {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            width: 100%;
            gap: 6px;
            padding: 6px;
        }

        .chart-tab {
            min-height: 44px;
            padding: 8px 6px;
            font-size: 12.5px;
            text-align: center;
        }

        .chart-daily-bar {
            width: 100%;
        }

        .chart-date-nav-btn {
            min-width: 44px;
            min-height: 44px;
        }

        .chart-date-input {
            flex: 1 1 auto;
            min-width: 0;
            min-height: 44px;
            font-size: 14px;
        }

        .chart-daily-human {
            flex: 1 1 100%;
            text-align: center;
        }

        .dash-highlights {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .highlight-card {
            padding: 12px;
        }

        .highlight-value {
            font-size: 16px;
        }

        .chart-canvas-wrap {
            height: 240px;
        }

        .chart-csv-btn {
            width: 100%;
            min-height: 44px;
            justify-content: center;
        }
    }
</style>
@endpush

@if($totalOrdersCount > 0)
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const chartDataUrl = "{{ route('admin.dashboard.chart') }}";
    const todayIso = "{{ $todayDate }}";
    let activeChartData = @json($initialChart);
    let activePeriod = activeChartData.period || 'minggu';
    let activeDate = activeChartData.date || todayIso;
    let lastRequested = { period: activePeriod, date: activeDate };

    const tabButtons = document.querySelectorAll('.chart-tab');
    const dailyBar = document.getElementById('dailyDateToolbar');
    const dateInput = document.getElementById('chartDateInput');
    const btnPrevDay = document.getElementById('btnPrevDay');
    const btnNextDay = document.getElementById('btnNextDay');
    const dailyHumanEl = document.getElementById('dailyDateHumanLabel');
    const subtitleEl = document.getElementById('chartPeriodSubtitle');
    const drilldownHintEl = document.getElementById('chartDrilldownHint');

    const statOmsetTitle = document.getElementById('stat-omset-title');
    const statOmset = document.getElementById('stat-omset');
    const statOmsetNote = document.getElementById('stat-omset-note');
    const statOmsetComp = document.getElementById('stat-omset-comparison');
    const statTransaksi = document.getElementById('stat-transaksi');
    const statTransaksiNote = document.getElementById('stat-transaksi-note');
    const statRataLabel = document.getElementById('stat-rata-label');
    const statRata = document.getElementById('stat-rata');
    const statRataNote = document.getElementById('stat-rata-note');
    const statPeakHour = document.getElementById('stat-peak-hour');
    const statPeakNote = document.getElementById('stat-peak-note');

    const emptyBanner = document.getElementById('chartEmptyBanner');
    const emptyText = document.getElementById('chartEmptyText');
    const loadingOverlay = document.getElementById('chartLoadingOverlay');
    const errorState = document.getElementById('chartErrorState');
    const errorMsgEl = document.getElementById('chartErrorMessage');
    const btnRetry = document.getElementById('btnRetryChart');
    const btnCsv = document.getElementById('btnDownloadCsv');
    const canvasEl = document.getElementById('salesChart');

    function formatRpCompact(n) {
        const num = Number(n || 0);
        if (num <= 0) return 'Rp 0';
        if (num >= 1_000_000) return 'Rp ' + (num / 1_000_000).toFixed(1).replace('.0', '').replace('.', ',') + ' Jt';
        if (num >= 1_000) return 'Rp ' + Math.round(num / 1_000) + ' Rb';
        return 'Rp ' + num.toLocaleString('id-ID');
    }

    function formatRpExact(n) {
        const num = Number(n || 0);
        return 'Rp ' + Math.round(num).toLocaleString('id-ID');
    }

    function shiftIsoDate(isoDate, deltaDays) {
        const parts = isoDate.split('-').map(Number);
        const d = new Date(parts[0], parts[1] - 1, parts[2]);
        d.setDate(d.getDate() + deltaDays);
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return `${y}-${m}-${day}`;
    }

    // Plugin kustom garis crosshair vertikal putus-putus ala Google Finance
    const crosshairPlugin = {
        id: 'googleCrosshair',
        afterDatasetsDraw(chart) {
            const active = chart.getActiveElements();
            if (!active || active.length === 0) return;

            const x = active[0].element.x;
            const { top, bottom } = chart.chartArea;
            const c = chart.ctx;

            c.save();
            c.beginPath();
            c.setLineDash([4, 4]);
            c.lineWidth = 1.25;
            c.strokeStyle = 'rgba(29, 59, 35, 0.45)';
            c.moveTo(x, top);
            c.lineTo(x, bottom);
            c.stroke();
            c.restore();
        }
    };

    const ctx = canvasEl.getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 260);
    gradient.addColorStop(0, 'rgba(45, 122, 64, 0.30)');
    gradient.addColorStop(0.7, 'rgba(45, 122, 64, 0.06)');
    gradient.addColorStop(1, 'rgba(45, 122, 64, 0.00)');

    const salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: activeChartData.labels,
            datasets: [{
                label: 'Omset Lunas',
                data: activeChartData.omset,
                fill: true,
                backgroundColor: gradient,
                borderColor: '#2d7a40',
                borderWidth: 2.5,
                tension: 0,
                pointBackgroundColor: '#1D3B23',
                pointBorderColor: '#FFFFFF',
                pointBorderWidth: 2,
                pointRadius: (context) => {
                    const val = context.dataset.data[context.dataIndex];
                    return Number(val) > 0 ? 2.5 : 0;
                },
                pointHoverRadius: 6,
                pointHoverBackgroundColor: '#1D3B23',
                pointHoverBorderColor: '#FFFFFF',
                pointHoverBorderWidth: 2.5,
                pointHitRadius: 16
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            onHover(event, elements, chart) {
                const idx = elements && elements.length ? elements[0].index : null;
                const hasDrillDate = idx !== null && activeChartData.dates && activeChartData.dates[idx];
                chart.canvas.style.cursor = hasDrillDate ? 'pointer' : 'crosshair';
            },
            onClick(event, _elements, chart) {
                const points = chart.getElementsAtEventForMode(event, 'index', { intersect: false }, true);
                if (!points || points.length === 0) return;
                const idx = points[0].index;
                const targetDate = activeChartData.dates && activeChartData.dates[idx];
                if (targetDate) {
                    loadChart('hari', targetDate);
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0f2d18',
                    titleColor: '#FFFFFF',
                    bodyColor: '#FFFFFF',
                    padding: 12,
                    cornerRadius: 8,
                    displayColors: false,
                    titleFont: { size: 12.5, weight: '700' },
                    bodyFont: { size: 12.5, weight: '600' },
                    callbacks: {
                        title(items) {
                            if (!items || !items.length) return '';
                            const idx = items[0].dataIndex;
                            return (activeChartData.fullLabels && activeChartData.fullLabels[idx]) || items[0].label;
                        },
                        label(context) {
                            const idx = context.dataIndex;
                            const omsetVal = Number(context.parsed.y || 0);
                            const countVal = (activeChartData.jumlah && activeChartData.jumlah[idx]) || 0;
                            return [
                                'Omset: ' + formatRpExact(omsetVal),
                                'Transaksi: ' + countVal + ' Pesanan Lunas'
                            ];
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { color: '#f4f7f5' },
                    ticks: {
                        color: '#576b5d',
                        font: { size: 11.5, weight: '600' },
                        maxRotation: 0,
                        autoSkip: true,
                        maxTicksLimit: 12
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: '#f4f7f5', drawBorder: false },
                    ticks: {
                        color: '#576b5d',
                        font: { size: 11.5 },
                        callback: (v) => formatRpCompact(v)
                    }
                }
            }
        },
        plugins: [crosshairPlugin]
    });

    function setControlsDisabled(disabled) {
        tabButtons.forEach(b => { b.disabled = disabled; });
        if (dateInput) dateInput.disabled = disabled;
        if (btnPrevDay) btnPrevDay.disabled = disabled;
        if (btnNextDay) btnNextDay.disabled = disabled || activeDate >= todayIso;
        if (btnCsv) btnCsv.disabled = disabled;
    }

    function syncControlsUI() {
        tabButtons.forEach(btn => {
            const isMatch = btn.dataset.period === activePeriod;
            btn.classList.toggle('active', isMatch);
            btn.setAttribute('aria-pressed', isMatch ? 'true' : 'false');
        });

        const isDaily = activePeriod === 'hari';
        if (dailyBar) dailyBar.style.display = isDaily ? 'flex' : 'none';
        if (dateInput) dateInput.value = activeDate;
        if (btnNextDay) btnNextDay.disabled = activeDate >= todayIso;
        if (dailyHumanEl) {
            dailyHumanEl.textContent = isDaily ? (activeChartData.periodLabel || activeDate) : '';
        }

        const canDrillDown = ['minggu', 'bulan'].includes(activePeriod);
        if (drilldownHintEl) {
            drilldownHintEl.style.display = canDrillDown ? 'inline' : 'none';
        }
    }

    function applyChartPayload(payload) {
        activeChartData = payload;
        activePeriod = payload.period || 'minggu';
        activeDate = payload.date || todayIso;

        const summary = payload.summary || {};

        if (subtitleEl) {
            subtitleEl.textContent = 'Periode aktif: ' + (payload.periodLabel || '');
        }

        if (statOmsetTitle) statOmsetTitle.textContent = summary.omsetTitle || 'Omset';
        if (statOmset) statOmset.textContent = summary.omset > 0 ? formatRpExact(summary.omset) : '-';
        if (statOmsetNote) statOmsetNote.textContent = summary.omsetNote || '';

        if (statOmsetComp) {
            if (summary.comparison) {
                statOmsetComp.textContent = summary.comparison;
                statOmsetComp.classList.toggle('is-negative', String(summary.comparison).startsWith('-'));
                statOmsetComp.style.display = 'block';
            } else {
                statOmsetComp.style.display = 'none';
                statOmsetComp.textContent = '';
            }
        }

        if (statTransaksi) statTransaksi.textContent = summary.orders > 0 ? summary.orders + ' Pesanan' : '-';
        if (statTransaksiNote) statTransaksiNote.textContent = summary.ordersNote || '';

        if (statRataLabel) statRataLabel.textContent = summary.avgLabel || 'Rata-rata';
        if (statRata) statRata.textContent = summary.avg > 0 ? formatRpExact(summary.avg) : '-';
        if (statRataNote) statRataNote.textContent = summary.avgNote || '';

        if (statPeakHour) statPeakHour.textContent = summary.peakHour || '-';
        if (statPeakNote) statPeakNote.textContent = summary.peakHour ? 'Pada periode terpilih' : 'Belum ada transaksi';

        if (emptyBanner && emptyText) {
            if (Number(summary.orders || 0) === 0) {
                emptyText.textContent = activePeriod === 'hari'
                    ? `Belum ada transaksi pada tanggal ${payload.periodLabel}.`
                    : 'Belum ada transaksi pada periode ini.';
                emptyBanner.style.display = 'flex';
            } else {
                emptyBanner.style.display = 'none';
            }
        }

        salesChart.data.labels = payload.labels || [];
        salesChart.data.datasets[0].data = payload.omset || [];
        salesChart.update('active');

        syncControlsUI();
    }

    async function loadChart(period, date = activeDate) {
        lastRequested = { period, date };
        if (errorState) errorState.style.display = 'none';
        if (loadingOverlay) loadingOverlay.style.display = 'flex';
        setControlsDisabled(true);

        try {
            const params = new URLSearchParams({ period });
            if (period === 'hari' && date) {
                params.set('date', date);
            }
            const res = await fetch(`${chartDataUrl}?${params.toString()}`, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                throw new Error(data.message || `Gagal memuat data grafik (HTTP ${res.status}).`);
            }
            applyChartPayload(data);
        } catch (err) {
            console.error('Dashboard chart error:', err);
            if (errorMsgEl) errorMsgEl.textContent = err.message || 'Gagal memuat data grafik. Periksa koneksi lalu coba lagi.';
            if (errorState) errorState.style.display = 'flex';
        } finally {
            if (loadingOverlay) loadingOverlay.style.display = 'none';
            setControlsDisabled(false);
            syncControlsUI();
        }
    }

    tabButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const targetPeriod = btn.dataset.period;
            if (!targetPeriod) return;
            loadChart(targetPeriod, activeDate);
        });
    });

    if (dateInput) {
        dateInput.addEventListener('change', () => {
            const chosen = dateInput.value;
            if (!chosen) return;
            const safeDate = chosen > todayIso ? todayIso : chosen;
            loadChart('hari', safeDate);
        });
    }

    if (btnPrevDay) {
        btnPrevDay.addEventListener('click', () => {
            const prev = shiftIsoDate(activeDate, -1);
            loadChart('hari', prev);
        });
    }

    if (btnNextDay) {
        btnNextDay.addEventListener('click', () => {
            if (activeDate >= todayIso) return;
            const next = shiftIsoDate(activeDate, 1);
            loadChart('hari', next > todayIso ? todayIso : next);
        });
    }

    if (btnRetry) {
        btnRetry.addEventListener('click', () => {
            loadChart(lastRequested.period, lastRequested.date);
        });
    }

    if (btnCsv) {
        const escapeXml = (str) => String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&apos;');

        const crc32Table = (() => {
            const table = new Uint32Array(256);
            for (let i = 0; i < 256; i++) {
                let c = i;
                for (let k = 0; k < 8; k++) {
                    c = (c & 1) ? (0xEDB88320 ^ (c >>> 1)) : (c >>> 1);
                }
                table[i] = c >>> 0;
            }
            return table;
        })();

        const crc32 = (bytes) => {
            let crc = 0xFFFFFFFF;
            for (let i = 0; i < bytes.length; i++) {
                crc = crc32Table[(crc ^ bytes[i]) & 0xFF] ^ (crc >>> 8);
            }
            return (crc ^ 0xFFFFFFFF) >>> 0;
        };

        const buildZipStore = (files) => {
            const encoder = new TextEncoder();
            const localParts = [];
            const centralParts = [];
            let offset = 0;

            files.forEach((f) => {
                const nameBytes = encoder.encode(f.name);
                const dataBytes = encoder.encode(f.content);
                const crc = crc32(dataBytes);
                const size = dataBytes.length;

                const localHeader = new Uint8Array(30 + nameBytes.length);
                const lv = new DataView(localHeader.buffer);
                lv.setUint32(0, 0x04034B50, true);
                lv.setUint16(4, 20, true);
                lv.setUint16(6, 0x0800, true);
                lv.setUint16(8, 0, true);
                lv.setUint16(10, 0, true);
                lv.setUint16(12, 0, true);
                lv.setUint32(14, crc, true);
                lv.setUint32(18, size, true);
                lv.setUint32(22, size, true);
                lv.setUint16(26, nameBytes.length, true);
                lv.setUint16(28, 0, true);
                localHeader.set(nameBytes, 30);

                localParts.push(localHeader, dataBytes);

                const centralHeader = new Uint8Array(46 + nameBytes.length);
                const cv = new DataView(centralHeader.buffer);
                cv.setUint32(0, 0x02014B50, true);
                cv.setUint16(4, 20, true);
                cv.setUint16(6, 20, true);
                cv.setUint16(8, 0x0800, true);
                cv.setUint16(10, 0, true);
                cv.setUint16(12, 0, true);
                cv.setUint16(14, 0, true);
                cv.setUint32(16, crc, true);
                cv.setUint32(20, size, true);
                cv.setUint32(24, size, true);
                cv.setUint16(28, nameBytes.length, true);
                cv.setUint16(30, 0, true);
                cv.setUint16(32, 0, true);
                cv.setUint16(34, 0, true);
                cv.setUint16(36, 0, true);
                cv.setUint32(38, 0, true);
                cv.setUint32(42, offset, true);
                centralHeader.set(nameBytes, 46);

                centralParts.push(centralHeader);
                offset += localHeader.length + dataBytes.length;
            });

            const centralSize = centralParts.reduce((sum, p) => sum + p.length, 0);
            const eocd = new Uint8Array(22);
            const ev = new DataView(eocd.buffer);
            ev.setUint32(0, 0x06054B50, true);
            ev.setUint16(4, 0, true);
            ev.setUint16(6, 0, true);
            ev.setUint16(8, files.length, true);
            ev.setUint16(10, files.length, true);
            ev.setUint32(12, centralSize, true);
            ev.setUint32(16, offset, true);
            ev.setUint16(20, 0, true);

            return new Blob([...localParts, ...centralParts, eocd], {
                type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            });
        };

        btnCsv.addEventListener('click', () => {
            const fullLabels = activeChartData.fullLabels || activeChartData.labels || [];
            const jumlahArr = activeChartData.jumlah || [];
            const omsetArr = activeChartData.omset || [];
            const periodTitle = activeChartData.periodLabel || activePeriod;

            let totalQty = 0;
            let totalAmt = 0;
            let dataRowsXml = '';
            let rowIdx = 5;

            for (let i = 0; i < fullLabels.length; i++) {
                const label = escapeXml(fullLabels[i] || '');
                const qty = Number(jumlahArr[i] || 0);
                const amt = Number(omsetArr[i] || 0);
                totalQty += qty;
                totalAmt += amt;

                dataRowsXml += `<row r="${rowIdx}" ht="20" customHeight="1">`
                    + `<c r="A${rowIdx}" t="inlineStr" s="4"><is><t>${label}</t></is></c>`
                    + `<c r="B${rowIdx}" s="5"><v>${qty}</v></c>`
                    + `<c r="C${rowIdx}" s="5"><v>${amt}</v></c>`
                    + `</row>`;
                rowIdx++;
            }

            const totalRowXml = `<row r="${rowIdx}" ht="22" customHeight="1">`
                + `<c r="A${rowIdx}" t="inlineStr" s="6"><is><t>TOTAL</t></is></c>`
                + `<c r="B${rowIdx}" s="7"><v>${totalQty}</v></c>`
                + `<c r="C${rowIdx}" s="7"><v>${totalAmt}</v></c>`
                + `</row>`;

            const sheetXml = `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>`
                + `<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">`
                + `<cols>`
                + `<col min="1" max="1" width="38" customWidth="1"/>`
                + `<col min="2" max="2" width="24" customWidth="1"/>`
                + `<col min="3" max="3" width="24" customWidth="1"/>`
                + `</cols>`
                + `<sheetData>`
                + `<row r="1" ht="24" customHeight="1"><c r="A1" t="inlineStr" s="1"><is><t>Laporan Penjualan &amp; Pendapatan - Kedai Cap Tiga Buaya</t></is></c></row>`
                + `<row r="2" ht="18" customHeight="1"><c r="A2" t="inlineStr" s="2"><is><t>Periode: ${escapeXml(periodTitle)}</t></is></c></row>`
                + `<row r="4" ht="24" customHeight="1">`
                + `<c r="A4" t="inlineStr" s="3"><is><t>Waktu / Tanggal</t></is></c>`
                + `<c r="B4" t="inlineStr" s="3"><is><t>Jumlah Pesanan Lunas</t></is></c>`
                + `<c r="C4" t="inlineStr" s="3"><is><t>Omset Lunas (Rp)</t></is></c>`
                + `</row>`
                + dataRowsXml
                + totalRowXml
                + `</sheetData>`
                + `</worksheet>`;

            const stylesXml = `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>`
                + `<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">`
                + `<numFmts count="1"><numFmt numFmtId="164" formatCode="#,##0"/></numFmts>`
                + `<fonts count="4">`
                + `<font><sz val="11"/><name val="Calibri"/></font>`
                + `<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>`
                + `<font><b/><sz val="11"/><color rgb="FF1D3B23"/><name val="Calibri"/></font>`
                + `<font><b/><sz val="13"/><color rgb="FF1D3B23"/><name val="Calibri"/></font>`
                + `</fonts>`
                + `<fills count="4">`
                + `<fill><patternFill patternType="none"/></fill>`
                + `<fill><patternFill patternType="gray125"/></fill>`
                + `<fill><patternFill patternType="solid"><fgColor rgb="FF1D3B23"/></patternFill></fill>`
                + `<fill><patternFill patternType="solid"><fgColor rgb="FFECFDF5"/></patternFill></fill>`
                + `</fills>`
                + `<borders count="2">`
                + `<border><left/><right/><top/><bottom/><diagonal/></border>`
                + `<border><left style="thin"><color rgb="FFCBD5E1"/></left><right style="thin"><color rgb="FFCBD5E1"/></right><top style="thin"><color rgb="FFCBD5E1"/></top><bottom style="thin"><color rgb="FFCBD5E1"/></bottom><diagonal/></border>`
                + `</borders>`
                + `<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>`
                + `<cellXfs count="8">`
                + `<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>`
                + `<xf numFmtId="0" fontId="3" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment vertical="center"/></xf>`
                + `<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0" applyAlignment="1"><alignment vertical="center"/></xf>`
                + `<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>`
                + `<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>`
                + `<xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>`
                + `<xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>`
                + `<xf numFmtId="164" fontId="2" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>`
                + `</cellXfs>`
                + `</styleSheet>`;

            const contentTypesXml = `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>`
                + `<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">`
                + `<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>`
                + `<Default Extension="xml" ContentType="application/xml"/>`
                + `<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>`
                + `<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>`
                + `<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>`
                + `</Types>`;

            const relsXml = `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>`
                + `<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">`
                + `<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>`
                + `</Relationships>`;

            const workbookXml = `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>`
                + `<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">`
                + `<sheets><sheet name="Laporan Penjualan" sheetId="1" r:id="rId1"/></sheets>`
                + `</workbook>`;

            const workbookRelsXml = `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>`
                + `<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">`
                + `<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>`
                + `<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>`
                + `</Relationships>`;

            const blob = buildZipStore([
                { name: '[Content_Types].xml', content: contentTypesXml },
                { name: '_rels/.rels', content: relsXml },
                { name: 'xl/workbook.xml', content: workbookXml },
                { name: 'xl/_rels/workbook.xml.rels', content: workbookRelsXml },
                { name: 'xl/styles.xml', content: stylesXml },
                { name: 'xl/worksheets/sheet1.xml', content: sheetXml },
            ]);

            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            const suffix = activePeriod === 'hari' ? `${activePeriod}_${activeDate}` : activePeriod;
            a.href = url;
            a.download = `laporan_penjualan_${suffix}.xlsx`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        });
    }

    syncControlsUI();
});
</script>
@endpush
@endif
