<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Pembayaran &amp; Checkout – Kedai Cap Tiga Buaya</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v={{ filemtime(public_path('favicon.ico')) }}">

    <!-- Typography: Plus Jakarta Sans & Playfair Display -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

    <!-- Styles -->
    @vite([
        'resources/css/app.css',
        'resources/css/components/payment.css',
        'resources/css/components/mobile.css',
    ])
</head>
<body class="payment-page">

    {{-- Top Header --}}
    <header class="payment-header">
        <div class="payment-header__container">
            <div class="payment-header__brand">
                <img
                    src="{{ asset('images/logo.png') }}?v={{ filemtime(public_path('images/logo.png')) }}"
                    alt="Logo Kedai Cap Tiga Buaya"
                    class="payment-header__logo"
                >
                <span class="payment-header__title">Kedai Cap Tiga Buaya</span>
            </div>

            <a href="{{ url('/#katalog') }}" class="payment-header__back-btn" id="paymentBackBtn" aria-label="Kembali pilih menu">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                <span>Kembali Pilih Menu</span>
            </a>
        </div>
    </header>

    {{-- Main Checkout Content --}}
    <main class="payment-main">
        <div class="payment-grid">

            {{-- ── LEFT COLUMN: Form Data & Metode Pembayaran ── --}}
            <div class="payment-left-col">

                {{-- 1. Data Pemesan --}}
                <div class="payment-card">
                    <div class="payment-card__header">
                        <div class="payment-card__icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </div>
                        <h2 class="payment-card__title">1. Data Pemesan</h2>
                    </div>

                    {{-- Informasi Pemesanan Di Tempat --}}
                    <div class="payment-note" style="background: #F8FAFC; border: 1px solid #E2E8F0; border-left: 3px solid #234E2F; border-radius: 8px; padding: 10px 14px; margin-bottom: 1.25rem;">
                        <span class="payment-note__title" style="display: block; font-size: 0.82rem; font-weight: 700; color: #1E293B; margin-bottom: 2px;">
                            Pemesanan Khusus di Kedai
                        </span>
                        <p class="payment-note__text" style="margin: 0; font-size: 0.8rem; color: #64748B; line-height: 1.45;">
                            Pastikan Anda sudah berada di lokasi kedai dan menempati meja sebelum memproses pesanan.
                        </p>
                    </div>

                    <div class="payment-form-group">
                        <label for="custName" class="payment-label">Nama Pelanggan <span style="color: #BE1E2D;">*</span></label>
                        <input
                            type="text"
                            id="custName"
                            class="payment-input"
                            placeholder="Contoh: Dinda Kirana"
                            maxlength="50"
                            required
                        >
                    </div>

                    <div class="payment-form-group" id="tableGroup">
                        <input type="hidden" id="custTable" name="table_number" value="">

                        <div class="table-picker-header">
                            <span class="payment-label" id="tablePickerLabel">Pilih Meja <span style="color: #BE1E2D;">*</span></span>
                            <div class="table-picker-meta">
                                <span class="table-selected-pill" id="selectedTableBadge" aria-live="polite">
                                    Belum memilih meja
                                </span>
                                <button type="button" class="table-refresh-btn" id="btnRefreshTables" aria-label="Perbarui status meja">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="23 4 23 10 17 10"></polyline>
                                        <polyline points="1 20 1 14 7 14"></polyline>
                                        <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
                                    </svg>
                                    <span>Perbarui</span>
                                </button>
                            </div>
                        </div>

                        <div class="table-picker-panel" id="tablePickerPanel" role="region" aria-labelledby="tablePickerLabel">
                            <div class="table-legend" aria-label="Legenda status meja">
                                <span class="table-legend__item">
                                    <span class="table-legend__swatch table-legend__swatch--available" aria-hidden="true"></span>
                                    <span>Tersedia</span>
                                </span>
                                <span class="table-legend__item">
                                    <span class="table-legend__swatch table-legend__swatch--occupied" aria-hidden="true">
                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <line x1="5" y1="12" x2="19" y2="12"></line>
                                        </svg>
                                    </span>
                                    <span>Terisi</span>
                                </span>
                                <span class="table-legend__item">
                                    <span class="table-legend__swatch table-legend__swatch--selected" aria-hidden="true">
                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </span>
                                    <span>Dipilih</span>
                                </span>
                            </div>

                            {{-- Loading State (skeleton kotak) --}}
                            <div class="table-grid" id="tableGridLoading" style="display: none;" aria-busy="true" aria-label="Memuat denah meja">
                                @for ($i = 1; $i <= max(12, $tables->count()); $i++)
                                    <div class="table-seat-skeleton" aria-hidden="true"></div>
                                @endfor
                            </div>

                            {{-- Error State --}}
                            <div class="table-state-box table-state-box--error" id="tableGridError" style="display: none;" role="alert">
                                <p class="table-state-title">Gagal Memuat Denah Meja</p>
                                <p class="table-state-desc" id="tableGridErrorMessage">Terjadi gangguan saat mengambil status ketersediaan meja terbaru.</p>
                                <button type="button" class="table-retry-btn" id="btnRetryTables">Coba Lagi</button>
                            </div>

                            {{-- Empty State --}}
                            <div class="table-state-box" id="tableGridEmpty" style="display: none;">
                                <p class="table-state-title">Denah Meja Belum Tersedia</p>
                                <p class="table-state-desc">Data meja belum tersedia saat ini. Silakan hubungi kasir atau pilih tipe pesanan Bungkus (Takeaway).</p>
                                <button type="button" class="table-retry-btn" id="btnEmptyRetryTables">Muat Ulang</button>
                            </div>

                            {{-- Grid Meja --}}
                            <div class="table-grid" id="tableGrid" role="group" aria-label="Daftar meja Kedai Cap Tiga Buaya" style="{{ $tables->isEmpty() ? 'display: none;' : '' }}">
                                @foreach ($tables as $tbl)
                                    @php
                                        $isAvailable = $tbl->status === 'available';
                                        $formattedNo = str_pad((string) $tbl->table_number, 2, '0', STR_PAD_LEFT);
                                    @endphp
                                    <button
                                        type="button"
                                        class="table-seat {{ $isAvailable ? 'is-available' : 'is-occupied' }}"
                                        data-table-number="{{ $tbl->table_number }}"
                                        data-status="{{ $tbl->status }}"
                                        aria-label="Meja {{ $tbl->table_number }}, {{ $isAvailable ? 'Tersedia' : 'Terisi' }}"
                                        aria-pressed="false"
                                        @if (!$isAvailable) disabled @endif
                                    >
                                        <span class="table-seat__num">{{ $formattedNo }}</span>
                                        @if (!$isAvailable)
                                            <span class="table-seat__status-tag" aria-hidden="true">Terisi</span>
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <small style="display: block; margin-top: 8px; font-size: 0.78rem; color: #64748B;">
                            Klik salah satu meja berwarna hijau yang tersedia pada denah di atas.
                        </small>
                    </div>

                    <div class="payment-form-group">
                        <label for="custNotes" class="payment-label">Catatan Pesanan (Opsional)</label>
                        <textarea
                            id="custNotes"
                            class="payment-textarea"
                            rows="2"
                            placeholder="Misal: Kopi tubruk gulanya sedikit saja, sambal dipisah..."
                            maxlength="200"
                            style="resize: none;"
                        ></textarea>
                    </div>

                    <div class="payment-form-group">
                        <span class="payment-label">Tipe Pesanan <span style="color: #BE1E2D;">*</span></span>
                        <div class="payment-type-toggle" role="radiogroup" aria-label="Tipe Pesanan">
                            <button type="button" class="payment-type-btn active" data-type="dine-in" role="radio" aria-checked="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M18 2v20M14 2v4a2 2 0 0 0 2 2h4M6 2v7a3 3 0 0 0 3 3v10M6 2h6M6 6h6"></path>
                                </svg>
                                <span>Makan Sini (Dine-in)</span>
                            </button>
                            <button type="button" class="payment-type-btn" data-type="take-away" role="radio" aria-checked="false">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                    <line x1="3" y1="6" x2="21" y2="6"></line>
                                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                                </svg>
                                <span>Bungkus (Takeaway)</span>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- 2. Pilihan Metode Pembayaran --}}
                <div class="payment-card">
                    <div class="payment-card__header">
                        <div class="payment-card__icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                <line x1="2" y1="10" x2="22" y2="10"></line>
                            </svg>
                        </div>
                        <h2 class="payment-card__title">2. Metode Pembayaran</h2>
                    </div>

                    <div class="payment-methods" id="paymentMethodsGroup">

                        {{-- Metode 1: QRIS / Virtual Account --}}
                        <label class="payment-method-item" for="payQRIS">
                            <div class="payment-method-header">
                                <div class="payment-method-left">
                                    <input type="radio" name="paymentMethod" id="payQRIS" value="QRIS Dinamis" class="payment-radio">
                                    <div class="payment-method-text-wrap">
                                        <span class="payment-method-name">QRIS / Virtual Account</span>
                                        <span class="payment-method-subtext">Kartu Kredit/Debit, QRIS, BCA, Mandiri, BRI, GoPay, OVO</span>
                                    </div>
                                </div>
                            </div>
                            <div class="payment-method-desc">
                                Kode QR &amp; instruksi pembayaran akan langsung ditampilkan di halaman konfirmasi setelah klik tombol bayar
                            </div>
                        </label>

                        {{-- Metode 2: Tunai / Kasir --}}
                        <label class="payment-method-item" for="payCash">
                            <div class="payment-method-header">
                                <div class="payment-method-left">
                                    <input type="radio" name="paymentMethod" id="payCash" value="Tunai di Kasir" class="payment-radio">
                                    <div class="payment-method-text-wrap">
                                        <span class="payment-method-name">Bayar ke Kasir (Tunai / Debit)</span>
                                        <span class="payment-method-subtext">Uang tunai pas atau kartu debit di meja kasir</span>
                                    </div>
                                </div>
                            </div>
                            <div class="payment-method-desc">
                                Nomor antrean dan rincian pesanan akan disiapkan untuk ditunjukkan ke kasir saat mengambil struk fisik
                            </div>
                        </label>

                    </div>
                </div>

            </div>

            {{-- ── TOTAL & TOMBOL BAYAR (khusus mobile: tampil paling bawah,
                 setelah Metode Pembayaran). Versi desktop tetap di dalam
                 kartu Ringkasan Pesanan. ── --}}
            <div class="payment-checkout-mobile">
                <div class="payment-calc-rows">
                    <div class="payment-calc-row">
                        <span>Subtotal Menu</span>
                        <strong id="calcSubtotalMobile">Rp 0</strong>
                    </div>
                    <div class="payment-calc-row">
                        <span>Biaya Layanan</span>
                        <span style="color: #15803D; font-weight: 700;">Gratis</span>
                    </div>
                    <div class="payment-calc-row payment-calc-row--grand">
                        <span>Total Pembayaran</span>
                        <span class="payment-grand-total" id="calcGrandTotalMobile">Rp 0</span>
                    </div>
                </div>

                <button type="button" class="payment-btn-submit" id="btnConfirmPaymentMobile">
                    <span>Bayar & Konfirmasi</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>
                <p class="table-submit-hint" id="tableSubmitHintMobile" style="display: none;">Pilih nomor meja terlebih dahulu untuk melanjutkan.</p>
            </div>

            {{-- ── RIGHT COLUMN: Ringkasan Pesanan & Tombol Checkout ── --}}
            <aside class="payment-right-col">
                <div class="payment-summary-card">
                    <div class="payment-card__header">
                        <div class="payment-card__icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="9" cy="21" r="1"></circle>
                                <circle cx="20" cy="21" r="1"></circle>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                            </svg>
                        </div>
                        <h2 class="payment-card__title">Ringkasan Pesanan</h2>
                    </div>

                    {{-- Items List from LocalStorage --}}
                    <div class="payment-items-list" id="paymentItemsList">
                        {{-- Diisi secara dinamis via JS --}}
                    </div>

                    {{-- Kalkulasi Total --}}
                    <div class="payment-calc-rows">
                        <div class="payment-calc-row">
                            <span>Subtotal Menu</span>
                            <strong id="calcSubtotal">Rp 0</strong>
                        </div>
                        <div class="payment-calc-row">
                            <span>Biaya Layanan</span>
                            <span style="color: #15803D; font-weight: 700;">Gratis</span>
                        </div>
                        <div class="payment-calc-row payment-calc-row--grand">
                            <span>Total Pembayaran</span>
                            <span class="payment-grand-total" id="calcGrandTotal">Rp 0</span>
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <button type="button" class="payment-btn-submit" id="btnConfirmPayment">
                        <span>Bayar & Konfirmasi</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </button>
                    <p class="table-submit-hint" id="tableSubmitHintDesktop" style="display: none;">Pilih nomor meja terlebih dahulu untuk melanjutkan.</p>
                </div>
            </aside>

        </div>
    </main>

    {{-- =====================================================
         POPUP CUSTOM KONFIRMASI REVIEW PESANAN SEBELUM BAYAR
         ===================================================== --}}
    <div id="orderReviewModal" class="order-review-modal" style="display: none;" aria-hidden="true" role="dialog" aria-modal="true">
        <div class="order-review-card">
            {{-- Header --}}
            <div class="order-review-header">
                <div class="order-review-header-left">
                    <img
                        src="{{ asset('images/logo.png') }}?v={{ filemtime(public_path('images/logo.png')) }}"
                        alt="Logo Cap Tiga Buaya"
                        class="order-review-logo-img"
                    >
                    <div>
                        <h3 class="order-review-title">Periksa Kembali Pesanan</h3>
                        <p class="order-review-subtitle">Pastikan data &amp; pesanan sudah sesuai</p>
                    </div>
                </div>
                <button type="button" class="order-review-close-btn" id="btnReviewClose" aria-label="Tutup Popup">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="order-review-body">
                {{-- Data Pemesan --}}
                <div class="order-review-box">
                    <div class="order-review-row">
                        <span class="order-review-label">Nama Pelanggan</span>
                        <span class="order-review-val" id="rvCustomerName">-</span>
                    </div>
                    <div class="order-review-row">
                        <span class="order-review-label">Tipe Layanan</span>
                        <span class="order-review-val" id="rvOrderType">Makan Sini</span>
                    </div>
                    <div class="order-review-row">
                        <span class="order-review-label">Metode Pembayaran</span>
                        <span class="order-review-val" id="rvPaymentMethod">-</span>
                    </div>
                    <div class="order-review-row" id="rvNotesContainer" style="display: none;">
                        <span class="order-review-label">Catatan Tambahan</span>
                        <span class="order-review-val" id="rvNotes">-</span>
                    </div>
                </div>

                {{-- Daftar Menu Yang Dipesan --}}
                <div class="order-review-items-box">
                    <div class="order-review-items-header">
                        <span>Rincian Menu</span>
                        <span id="rvItemsCount" style="color: #64748B; font-weight: 600; font-size: 0.8rem;">0 Item</span>
                    </div>
                    <div class="order-review-items-list" id="rvItemsList">
                        {{-- Diisi secara dinamis via JS --}}
                    </div>
                </div>

                {{-- Total Pembayaran --}}
                <div class="order-review-total-bar">
                    <span class="order-review-total-label">Total Pembayaran</span>
                    <span class="order-review-total-amount" id="rvGrandTotal">Rp 0</span>
                </div>
            </div>

            {{-- Footer Action Buttons --}}
            <div class="order-review-footer">
                <button type="button" class="order-review-btn order-review-btn--cancel" id="btnReviewCancel">
                    Ubah Data
                </button>
                <button type="button" class="order-review-btn order-review-btn--proceed" id="btnReviewProceed">
                    <span>Lanjut Bayar</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Interactive Checkout JS Logic --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const CART_STORAGE_KEY = 'ctb_cart_items';
            const CART_TIME_KEY = 'ctb_cart_timestamp';
            const DEFAULT_MENU_FALLBACK_IMG = 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&q=80';
            const formatRupiah = (num) => 'Rp ' + Number(num).toLocaleString('id-ID');

            // Normalisasi URL gambar jika ada port usang (misal localhost:8000)
            const normalizeImg = (imgUrl) => {
                if (!imgUrl || typeof imgUrl !== 'string') return DEFAULT_MENU_FALLBACK_IMG;
                if (imgUrl.includes('localhost:8000/images/menus/')) {
                    const path = imgUrl.substring(imgUrl.indexOf('images/menus/'));
                    return window.location.origin + '/' + path;
                }
                return imgUrl;
            };

            // Ambil keranjang dari localStorage
            let cart = {};
            try {
                // Periksa TTL keranjang (24 jam)
                const savedTime = localStorage.getItem(CART_TIME_KEY);
                if (savedTime && (Date.now() - parseInt(savedTime, 10) > 24 * 60 * 60 * 1000)) {
                    localStorage.removeItem(CART_STORAGE_KEY);
                    localStorage.removeItem(CART_TIME_KEY);
                } else {
                    const stored = localStorage.getItem(CART_STORAGE_KEY);
                    if (stored) {
                        cart = JSON.parse(stored);
                        if (typeof cart === 'object' && cart !== null) {
                            Object.keys(cart).forEach(k => {
                                if (cart[k] && cart[k].img) {
                                    cart[k].img = normalizeImg(cart[k].img);
                                }
                            });
                        } else {
                            cart = {};
                        }
                    }
                }
            } catch (e) {
                cart = {};
            }

            const paymentItemsList = document.getElementById('paymentItemsList');
            const calcSubtotal = document.getElementById('calcSubtotal');
            const calcGrandTotal = document.getElementById('calcGrandTotal');
            const btnConfirmPayment = document.getElementById('btnConfirmPayment');
            const calcSubtotalMobile = document.getElementById('calcSubtotalMobile');
            const calcGrandTotalMobile = document.getElementById('calcGrandTotalMobile');
            const btnConfirmPaymentMobile = document.getElementById('btnConfirmPaymentMobile');
            const custNameInput = document.getElementById('custName');
            const custTableInput = document.getElementById('custTable');
            const tableGroup = document.getElementById('tableGroup');
            const tablePickerPanel = document.getElementById('tablePickerPanel');
            const tableGrid = document.getElementById('tableGrid');
            const tableGridLoading = document.getElementById('tableGridLoading');
            const tableGridError = document.getElementById('tableGridError');
            const tableGridErrorMessage = document.getElementById('tableGridErrorMessage');
            const tableGridEmpty = document.getElementById('tableGridEmpty');
            const selectedTableBadge = document.getElementById('selectedTableBadge');
            const btnRefreshTables = document.getElementById('btnRefreshTables');
            const btnRetryTables = document.getElementById('btnRetryTables');
            const btnEmptyRetryTables = document.getElementById('btnEmptyRetryTables');
            const tableSubmitHintDesktop = document.getElementById('tableSubmitHintDesktop');
            const tableSubmitHintMobile = document.getElementById('tableSubmitHintMobile');
            const custNotesInput = document.getElementById('custNotes');

            let tablesState = @json($tables->map(fn($t) => ['table_number' => (int) $t->table_number, 'status' => $t->status])->values());
            let selectedTableNumber = null;

            // Modal elements
            const receiptModal = document.getElementById('receiptModal');
            const rcptId = document.getElementById('rcptId');
            const rcptDate = document.getElementById('rcptDate');
            const rcptName = document.getElementById('rcptName');
            const rcptType = document.getElementById('rcptType');
            const rcptPayment = document.getElementById('rcptPayment');
            const rcptItems = document.getElementById('rcptItems');
            const rcptTotal = document.getElementById('rcptTotal');
            const btnReceiptFinish = document.getElementById('btnReceiptFinish');

            let orderType = 'dine-in';
            let selectedMethod = null;

            // Angka di HP dipindah ke bawah, jadi total disinkronkan ke dua tempat
            function syncTotals(text) {
                if (calcSubtotal) calcSubtotal.textContent = text;
                if (calcGrandTotal) calcGrandTotal.textContent = text;
                if (calcSubtotalMobile) calcSubtotalMobile.textContent = text;
                if (calcGrandTotalMobile) calcGrandTotalMobile.textContent = text;
            }

            function setPayDisabled(state) {
                if (btnConfirmPayment) btnConfirmPayment.disabled = state;
                if (btnConfirmPaymentMobile) btnConfirmPaymentMobile.disabled = state;
            }

            function updateSubmitButtonState() {
                const hasItems = Object.keys(cart).length > 0;
                const needsTable = orderType === 'dine-in' && !selectedTableNumber;
                setPayDisabled(!hasItems || needsTable);

                const showHint = hasItems && needsTable;
                if (tableSubmitHintDesktop) tableSubmitHintDesktop.style.display = showHint ? 'block' : 'none';
                if (tableSubmitHintMobile) tableSubmitHintMobile.style.display = showHint ? 'block' : 'none';
            }

            function padTableNo(num) {
                return String(num).padStart(2, '0');
            }

            function updateSelectedBadge() {
                if (!selectedTableBadge) return;
                if (selectedTableNumber) {
                    selectedTableBadge.classList.add('is-selected');
                    selectedTableBadge.innerHTML = `
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>Meja ${padTableNo(selectedTableNumber)} dipilih</span>
                    `;
                } else {
                    selectedTableBadge.classList.remove('is-selected');
                    selectedTableBadge.textContent = 'Belum memilih meja';
                }
            }

            function showTableViewState(stateName, errorMsg = '') {
                if (tableGrid) tableGrid.style.display = stateName === 'ready' ? 'grid' : 'none';
                if (tableGridLoading) tableGridLoading.style.display = stateName === 'loading' ? 'grid' : 'none';
                if (tableGridError) tableGridError.style.display = stateName === 'error' ? 'block' : 'none';
                if (tableGridEmpty) tableGridEmpty.style.display = stateName === 'empty' ? 'block' : 'none';
                if (stateName === 'error' && tableGridErrorMessage && errorMsg) {
                    tableGridErrorMessage.textContent = errorMsg;
                }
            }

            function renderTableGrid(tables) {
                tablesState = Array.isArray(tables) ? tables : [];
                if (!tableGrid) return;

                if (tablesState.length === 0) {
                    selectedTableNumber = null;
                    if (custTableInput) custTableInput.value = '';
                    updateSelectedBadge();
                    updateSubmitButtonState();
                    showTableViewState('empty');
                    return;
                }

                // Pastikan meja yang sebelumnya dipilih masih tersedia
                if (selectedTableNumber !== null) {
                    const currentTable = tablesState.find(t => Number(t.table_number) === selectedTableNumber);
                    if (!currentTable || currentTable.status !== 'available') {
                        selectedTableNumber = null;
                        if (custTableInput) custTableInput.value = '';
                    }
                }

                const fragment = document.createDocumentFragment();
                tablesState.forEach(tbl => {
                    const num = Number(tbl.table_number);
                    const isAvailable = tbl.status === 'available';
                    const isSelected = isAvailable && selectedTableNumber === num;

                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'table-seat ' + (isAvailable ? 'is-available' : 'is-occupied') + (isSelected ? ' is-selected' : '');
                    btn.dataset.tableNumber = String(num);
                    btn.dataset.status = tbl.status;
                    btn.setAttribute('aria-pressed', isSelected ? 'true' : 'false');

                    if (!isAvailable) {
                        btn.disabled = true;
                        btn.setAttribute('aria-label', `Meja ${num}, Terisi`);
                    } else if (isSelected) {
                        btn.setAttribute('aria-label', `Meja ${num}, Dipilih`);
                    } else {
                        btn.setAttribute('aria-label', `Meja ${num}, Tersedia`);
                    }

                    const numSpan = document.createElement('span');
                    numSpan.className = 'table-seat__num';
                    numSpan.textContent = padTableNo(num);
                    btn.appendChild(numSpan);

                    if (isSelected) {
                        const badge = document.createElement('span');
                        badge.className = 'table-seat__badge';
                        badge.setAttribute('aria-hidden', 'true');
                        badge.innerHTML = `<svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>`;
                        btn.appendChild(badge);
                    } else if (!isAvailable) {
                        const tag = document.createElement('span');
                        tag.className = 'table-seat__status-tag';
                        tag.setAttribute('aria-hidden', 'true');
                        tag.textContent = 'Terisi';
                        btn.appendChild(tag);
                    }

                    btn.addEventListener('click', () => {
                        if (!isAvailable) return;
                        selectedTableNumber = (selectedTableNumber === num) ? null : num;
                        if (custTableInput) custTableInput.value = selectedTableNumber ? String(selectedTableNumber) : '';
                        if (tablePickerPanel) tablePickerPanel.classList.remove('has-error');
                        renderTableGrid(tablesState);
                        updateSelectedBadge();
                        updateSubmitButtonState();
                    });

                    fragment.appendChild(btn);
                });

                tableGrid.innerHTML = '';
                tableGrid.appendChild(fragment);
                showTableViewState('ready');
                updateSelectedBadge();
                updateSubmitButtonState();
            }

            async function fetchTablesStatus() {
                if (btnRefreshTables) btnRefreshTables.disabled = true;
                showTableViewState('loading');

                try {
                    const res = await fetch("{{ route('tables.status') }}", {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!res.ok) {
                        throw new Error(`Gagal memuat data meja (HTTP ${res.status}).`);
                    }
                    const data = await res.json();
                    if (!data.success || !Array.isArray(data.tables)) {
                        throw new Error(data.message || 'Format data meja tidak valid.');
                    }
                    renderTableGrid(data.tables);
                } catch (err) {
                    console.error('Table status error:', err);
                    showTableViewState('error', err.message || 'Gagal mengambil status meja. Periksa koneksi Anda lalu coba lagi.');
                } finally {
                    if (btnRefreshTables) btnRefreshTables.disabled = false;
                }
            }

            if (btnRefreshTables) btnRefreshTables.addEventListener('click', fetchTablesStatus);
            if (btnRetryTables) btnRetryTables.addEventListener('click', fetchTablesStatus);
            if (btnEmptyRetryTables) btnEmptyRetryTables.addEventListener('click', fetchTablesStatus);

            // Bind initial server-rendered table state
            renderTableGrid(tablesState);

            // 1. Render items pesanan
            function renderItems() {
                const keys = Object.keys(cart);
                if (keys.length === 0) {
                    paymentItemsList.innerHTML = `
                        <div style="text-align: center; padding: 2rem 1rem; color: #6B7280;">
                            <p style="margin-bottom: 1rem;">Belum ada menu yang dipilih.</p>
                            <a href="{{ url('/#katalog') }}" class="payment-header__back-btn">Pilih Menu Sekarang</a>
                        </div>
                    `;
                    syncTotals('Rp 0');
                    updateSubmitButtonState();
                    return;
                }

                updateSubmitButtonState();
                let html = '';
                let subtotal = 0;

                keys.forEach(k => {
                    const item = cart[k];
                    const itemTotal = item.price * item.qty;
                    subtotal += itemTotal;

                    html += `
                        <div class="payment-summary-item">
                            <img src="${item.img}" alt="${item.name}" class="payment-summary-item__img" onerror="this.onerror=null; this.src='${DEFAULT_MENU_FALLBACK_IMG}';">
                            <div class="payment-summary-item__info">
                                <h4 class="payment-summary-item__name">${item.name}</h4>
                                <span class="payment-summary-item__qty">${item.qty} &times; ${formatRupiah(item.price)}</span>
                            </div>
                            <span class="payment-summary-item__total">${formatRupiah(itemTotal)}</span>
                        </div>
                    `;
                });

                paymentItemsList.innerHTML = html;
                syncTotals(formatRupiah(subtotal));
            }

            renderItems();

            // 2. Toggle Tipe Pesanan (Dine-in / Takeaway)
            const typeButtons = document.querySelectorAll('.payment-type-btn');
            typeButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    typeButtons.forEach(b => {
                        b.classList.remove('active');
                        b.setAttribute('aria-checked', 'false');
                    });
                    btn.classList.add('active');
                    btn.setAttribute('aria-checked', 'true');
                    orderType = btn.dataset.type;

                    if (orderType === 'takeaway' || orderType === 'take-away' || orderType === 'take_away') {
                        tableGroup.style.display = 'none';
                    } else {
                        tableGroup.style.display = 'block';
                    }
                    updateSubmitButtonState();
                });
            });

            // 3. Toggle Metode Pembayaran
            const methodLabels = document.querySelectorAll('.payment-method-item');

            methodLabels.forEach(label => {
                label.addEventListener('click', () => {
                    methodLabels.forEach(l => l.classList.remove('active'));
                    label.classList.add('active');
                    const radio = label.querySelector('input[type="radio"]');
                    radio.checked = true;
                    selectedMethod = radio.value;
                });
            });

            // Modal Review Elements
            const orderReviewModal = document.getElementById('orderReviewModal');
            const rvCustomerName = document.getElementById('rvCustomerName');
            const rvOrderType = document.getElementById('rvOrderType');
            const rvPaymentMethod = document.getElementById('rvPaymentMethod');
            const rvNotesContainer = document.getElementById('rvNotesContainer');
            const rvNotes = document.getElementById('rvNotes');
            const rvItemsCount = document.getElementById('rvItemsCount');
            const rvItemsList = document.getElementById('rvItemsList');
            const rvGrandTotal = document.getElementById('rvGrandTotal');
            const btnReviewClose = document.getElementById('btnReviewClose');
            const btnReviewCancel = document.getElementById('btnReviewCancel');
            const btnReviewProceed = document.getElementById('btnReviewProceed');

            let pendingCheckoutData = null;

            const closeReviewModal = () => {
                if (orderReviewModal) {
                    orderReviewModal.style.display = 'none';
                    orderReviewModal.setAttribute('aria-hidden', 'true');
                }
            };

            if (btnReviewClose) btnReviewClose.addEventListener('click', closeReviewModal);
            if (btnReviewCancel) btnReviewCancel.addEventListener('click', closeReviewModal);
            if (orderReviewModal) {
                orderReviewModal.addEventListener('click', (e) => {
                    if (e.target === orderReviewModal) closeReviewModal();
                });
            }

            // Eksekusi checkout sesungguhnya setelah konfirmasi di popup review
            const processActualCheckout = () => {
                if (!pendingCheckoutData) return;

                btnReviewProceed.disabled = true;
                btnReviewProceed.innerHTML = `
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="fa-spin" style="animation: spin 0.8s linear infinite;">
                        <circle cx="12" cy="12" r="10" stroke-opacity="0.25"></circle>
                        <path d="M12 2a10 10 0 0 1 10 10"></path>
                    </svg>
                    <span>Memproses Pesanan...</span>
                `;

                fetch("{{ route('pembayaran.checkout') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        customer_name: pendingCheckoutData.customerName,
                        order_type: pendingCheckoutData.orderType,
                        table_number: pendingCheckoutData.tableNo,
                        notes: pendingCheckoutData.notes,
                        payment_method: pendingCheckoutData.selectedMethod,
                        items: pendingCheckoutData.itemsPayload
                    })
                })
                .then(async res => {
                    let data;
                    try {
                        data = await res.json();
                    } catch (e) {
                        throw new Error(`Server returned status ${res.status}`);
                    }

                    if (!res.ok || !data.success) {
                        if (res.status === 422 && data.table_conflict) {
                            selectedTableNumber = null;
                            if (custTableInput) custTableInput.value = '';
                            if (Array.isArray(data.tables)) {
                                renderTableGrid(data.tables);
                            } else {
                                fetchTablesStatus();
                            }
                        }
                        const errorMsg = data.message || (data.errors ? Object.values(data.errors).flat().join('\n') : 'Terjadi kesalahan saat memproses pesanan.');
                        throw new Error(errorMsg);
                    }

                    return data;
                })
                .then(data => {
                    const transactionId = data.order.id;

                    const orderData = {
                        id: transactionId,
                        order_id: data.order.order_id,
                        snap_token: data.snap_token || data.order.snap_token,
                        client_key: data.client_key,
                        date: pendingCheckoutData.formattedDate,
                        customerName: pendingCheckoutData.customerName,
                        orderType: pendingCheckoutData.orderType,
                        orderTypeText: pendingCheckoutData.typeText,
                        tableNo: pendingCheckoutData.tableNo,
                        notes: pendingCheckoutData.notes,
                        paymentMethod: pendingCheckoutData.selectedMethod,
                        items: cart,
                        subtotal: pendingCheckoutData.totalAmount,
                        total: pendingCheckoutData.totalAmount,
                        createdAt: Date.now()
                    };

                    sessionStorage.setItem('ctb_current_order', JSON.stringify(orderData));
                    localStorage.removeItem('ctb_pending_payment');
                    localStorage.removeItem(CART_STORAGE_KEY);
                    localStorage.removeItem(CART_TIME_KEY);

                    window.location.href = "{{ route('pembayaran.confirmation') }}";
                })
                .catch(err => {
                    console.error('Checkout error:', err);
                    closeReviewModal();

                    if (window.showCustomAlert) {
                        window.showCustomAlert({
                            title: 'Pesanan Gagal Diproses',
                            message: err.message || 'Gagal mengirim pesanan. Silakan periksa koneksi internet Anda atau hubungi kasir.',
                            type: 'error'
                        });
                    } else {
                        alert(err.message || 'Gagal mengirim pesanan. Silakan periksa koneksi Anda.');
                    }

                    btnReviewProceed.disabled = false;
                    btnReviewProceed.innerHTML = `<span>Lanjut Bayar</span>`;
                });
            };

            if (btnReviewProceed) {
                btnReviewProceed.addEventListener('click', processActualCheckout);
            }

            // 4. Konfirmasi & Bayar Pesanan -> Tampilkan Popup Review Terlebih Dahulu
            btnConfirmPayment.addEventListener('click', () => {
                const customerName = custNameInput.value.trim();
                if (!customerName) {
                    custNameInput.focus();
                    custNameInput.style.borderColor = '#BE1E2D';
                    if (window.showCustomAlert) {
                        window.showCustomAlert({
                            title: 'Nama Pemesan Belum Diisi',
                            message: 'Silakan masukkan nama Anda terlebih dahulu sebelum melanjutkan pesanan.',
                            type: 'warning'
                        });
                    } else {
                        alert('Silakan masukkan nama pelanggan terlebih dahulu!');
                    }
                    setTimeout(() => {
                        custNameInput.style.borderColor = '';
                    }, 2000);
                    return;
                }

                if (orderType === 'dine-in') {
                    const tableNo = custTableInput.value.trim();
                    const tableNumVal = parseInt(tableNo, 10);
                    if (!tableNo || isNaN(tableNumVal) || tableNumVal < 1 || tableNumVal > 50) {
                        if (tablePickerPanel) {
                            tablePickerPanel.classList.add('has-error');
                            tablePickerPanel.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                        const firstAvailableBtn = tableGrid ? tableGrid.querySelector('.table-seat.is-available') : null;
                        if (firstAvailableBtn) firstAvailableBtn.focus();

                        if (window.showCustomAlert) {
                            window.showCustomAlert({
                                title: 'Meja Belum Dipilih',
                                message: 'Silakan pilih salah satu meja yang tersedia pada denah terlebih dahulu.',
                                type: 'warning'
                            });
                        } else {
                            alert('Silakan pilih nomor meja terlebih dahulu!');
                        }
                        setTimeout(() => {
                            if (tablePickerPanel) tablePickerPanel.classList.remove('has-error');
                        }, 2000);
                        return;
                    }

                    const selectedTableObj = tablesState.find(t => Number(t.table_number) === tableNumVal);
                    if (!selectedTableObj || selectedTableObj.status !== 'available') {
                        selectedTableNumber = null;
                        custTableInput.value = '';
                        renderTableGrid(tablesState);
                        if (window.showCustomAlert) {
                            window.showCustomAlert({
                                title: 'Meja Sudah Terisi',
                                message: `Meja nomor ${tableNumVal} sudah terisi. Silakan pilih meja lain yang masih tersedia.`,
                                type: 'warning'
                            });
                        } else {
                            alert(`Meja nomor ${tableNumVal} sudah terisi.`);
                        }
                        return;
                    }
                }

                // Validasi Metode Pembayaran Wajib Dipilih
                if (!selectedMethod) {
                    const methodsGroup = document.getElementById('paymentMethodsGroup');
                    if (methodsGroup) {
                        methodsGroup.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        methodLabels.forEach(l => {
                            l.style.borderColor = '#BE1E2D';
                        });
                        setTimeout(() => {
                            methodLabels.forEach(l => {
                                if (!l.classList.contains('active')) {
                                    l.style.borderColor = '';
                                }
                            });
                        }, 2000);
                    }
                    if (window.showCustomAlert) {
                        window.showCustomAlert({
                            title: 'Pilih Metode Pembayaran',
                            message: 'Silakan pilih salah satu metode pembayaran (QRIS Dinamis atau Kasir Tunai).',
                            type: 'warning'
                        });
                    } else {
                        alert('Silakan pilih salah satu Metode Pembayaran terlebih dahulu!');
                    }
                    return;
                }

                if (Object.keys(cart).length === 0) {
                    if (window.showCustomAlert) {
                        window.showCustomAlert({
                            title: 'Keranjang Masih Kosong',
                            message: 'Keranjang pesanan Anda kosong. Silakan pilih menu nikmat kami terlebih dahulu.',
                            type: 'warning'
                        });
                    } else {
                        alert('Keranjang belanja Anda kosong. Silakan pilih menu terlebih dahulu.');
                    }
                    return;
                }

                const tableNo = orderType === 'dine-in' ? parseInt(custTableInput.value.trim(), 10) : null;
                const notes = custNotesInput.value.trim();
                const typeText = orderType === 'dine-in' ? `Makan Sini (Meja ${tableNo})` : 'Bawa Pulang (Takeaway)';

                // Format waktu realtime saat ini
                const now = new Date();
                const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                const day = String(now.getDate()).padStart(2, '0');
                const month = months[now.getMonth()];
                const year = now.getFullYear();
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                const formattedDate = `${day} ${month} ${year}, ${hours}:${minutes} WIB`;

                // Format items array untuk backend & review
                let totalAmount = 0;
                let totalItemsQty = 0;
                let reviewItemsHtml = '';

                const itemsPayload = Object.keys(cart).map(k => {
                    const item = cart[k];
                    const itemTotal = item.price * item.qty;
                    totalAmount += itemTotal;
                    totalItemsQty += item.qty;

                    reviewItemsHtml += `
                        <div class="order-review-item-row">
                            <div class="order-review-item-main">
                                <span class="order-review-item-title">${item.name} &times; ${item.qty}</span>
                                ${item.notes ? `<span class="order-review-item-note">&ldquo;${item.notes}&rdquo;</span>` : ''}
                            </div>
                            <span class="order-review-item-price">${formatRupiah(itemTotal)}</span>
                        </div>
                    `;

                    return {
                        id: item.id,
                        name: item.name,
                        price: item.price,
                        qty: item.qty,
                        notes: item.notes || null
                    };
                });

                // Simpan payload ke variabel pending
                pendingCheckoutData = {
                    customerName: customerName,
                    orderType: orderType,
                    tableNo: tableNo,
                    notes: notes,
                    selectedMethod: selectedMethod,
                    typeText: typeText,
                    formattedDate: formattedDate,
                    totalAmount: totalAmount,
                    itemsPayload: itemsPayload
                };

                // Tampilkan data ke dalam Popup Review Pesanan
                if (rvCustomerName) rvCustomerName.textContent = customerName;
                if (rvOrderType) rvOrderType.textContent = typeText;
                
                // Format display nama metode pembayaran yang dipilih customer
                let displayPaymentMethod = selectedMethod;
                if (selectedMethod === 'QRIS Dinamis' || selectedMethod.toLowerCase().includes('qris')) {
                    displayPaymentMethod = 'QRIS / Virtual Account';
                } else if (selectedMethod === 'Tunai di Kasir' || selectedMethod.toLowerCase().includes('tunai') || selectedMethod.toLowerCase().includes('kasir')) {
                    displayPaymentMethod = 'Tunai / Debit di Kasir';
                }
                if (rvPaymentMethod) rvPaymentMethod.textContent = displayPaymentMethod;
                
                if (notes) {
                    if (rvNotesContainer) rvNotesContainer.style.display = 'flex';
                    if (rvNotes) rvNotes.textContent = `"${notes}"`;
                } else {
                    if (rvNotesContainer) rvNotesContainer.style.display = 'none';
                }

                if (rvItemsList) rvItemsList.innerHTML = reviewItemsHtml;
                if (rvItemsCount) rvItemsCount.textContent = `${totalItemsQty} Item Porsi`;
                if (rvGrandTotal) rvGrandTotal.textContent = formatRupiah(totalAmount);

                // Reset button konfirmasi modal
                if (btnReviewProceed) {
                    btnReviewProceed.disabled = false;
                    btnReviewProceed.innerHTML = `<span>Lanjut Bayar</span>`;
                }

                // Tampilkan Modal Review
                if (orderReviewModal) {
                    orderReviewModal.style.display = 'flex';
                    orderReviewModal.setAttribute('aria-hidden', 'false');
                }
            });

            // Tombol bayar versi mobile meneruskan klik ke tombol asli
            // supaya validasi & modal review tetap memakai alur yang sama.
            if (btnConfirmPaymentMobile) {
                btnConfirmPaymentMobile.addEventListener('click', () => btnConfirmPayment.click());
            }
        });
    </script>

    {{-- Custom Modals & Reminder Popup --}}
    @include('partials.custom-modals')
</body>
</html>
