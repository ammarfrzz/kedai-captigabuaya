@extends('admin.layouts.admin')

@section('title', 'Kelola Meja')

@push('styles')
<style>
    .tables-stat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .tables-board-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        box-shadow: var(--shadow-sm);
        padding: 22px;
    }

    .tables-board-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 16px;
    }

    .tables-board-hint {
        font-size: 13px;
        color: var(--text-2);
    }

    .tables-legend {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-1);
    }

    .tables-legend-item {
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .tables-legend-swatch {
        width: 20px;
        height: 20px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .tables-legend-swatch--available {
        background: #1D3B23;
        border: 1px solid #1D3B23;
    }

    .tables-legend-swatch--occupied {
        background: #D3D3D3;
        border: 1px solid #B8B8B8;
        color: #4A4A4A;
    }

    .tables-stage-bar {
        width: 100%;
        padding: 10px 14px;
        margin-bottom: 18px;
        border-radius: 10px;
        background: #EEF2EF;
        border-bottom: 3px solid #1D3B23;
        text-align: center;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.08em;
        color: #1D3B23;
        text-transform: uppercase;
    }

    .admin-table-grid {
        display: grid;
        grid-template-columns: repeat(10, minmax(0, 1fr));
        gap: 10px;
    }

    .admin-table-seat {
        position: relative;
        min-width: 44px;
        min-height: 58px;
        width: 100%;
        padding: 8px 4px;
        border-radius: 10px;
        border: 1.5px solid transparent;
        font-family: inherit;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 3px;
        transition: transform 0.14s ease, box-shadow 0.14s ease, background-color 0.14s ease, opacity 0.14s ease;
        user-select: none;
    }

    .admin-table-seat.is-available {
        background-color: #1D3B23;
        color: #FFFFFF;
        border-color: #162E1B;
    }

    .admin-table-seat.is-available:hover:not(:disabled) {
        background-color: #142B19;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(29, 59, 35, 0.28);
    }

    .admin-table-seat.is-occupied {
        background-color: #D3D3D3;
        color: #4A4A4A;
        border-color: #BDBDBD;
    }

    .admin-table-seat.is-occupied:hover:not(:disabled) {
        background-color: #C4C4C4;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
    }

    .admin-table-seat:focus-visible {
        outline: 3px solid #D97706;
        outline-offset: 2px;
        z-index: 2;
    }

    .admin-table-seat.is-busy {
        opacity: 0.65;
        cursor: wait;
    }

    .admin-table-delete-btn {
        position: absolute;
        top: 5px;
        right: 5px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: none;
        background: rgba(255, 255, 255, 0.16);
        color: #FFFFFF;
        font-size: 11px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background-color 0.15s ease, transform 0.15s ease;
        z-index: 3;
    }

    .admin-table-seat.is-occupied .admin-table-delete-btn {
        background: rgba(0, 0, 0, 0.1);
        color: #4A4A4A;
    }

    .admin-table-delete-btn:hover {
        background: #DC2626 !important;
        color: #FFFFFF !important;
        transform: scale(1.08);
    }

    .admin-table-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(2px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        z-index: 10000;
    }

    .admin-table-modal-card {
        background: var(--surface, #FFFFFF);
        border: 1px solid var(--border, #E2E8F0);
        border-radius: 16px;
        width: 100%;
        max-width: 400px;
        padding: 22px;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.22);
    }
    }

    .admin-table-seat__num {
        font-size: 15px;
        font-weight: 800;
        line-height: 1.1;
        font-variant-numeric: tabular-nums;
    }

    .admin-table-seat__status {
        font-size: 10.5px;
        font-weight: 700;
        line-height: 1;
        letter-spacing: 0.01em;
    }

    /* Loading skeleton */
    .admin-table-skeleton {
        min-height: 58px;
        border-radius: 10px;
        background: linear-gradient(90deg, #E2E8F0 25%, #F1F5F9 50%, #E2E8F0 75%);
        background-size: 200% 100%;
        animation: adminTableShimmer 1.25s infinite linear;
    }

    @keyframes adminTableShimmer {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }

    @media (prefers-reduced-motion: reduce) {
        .admin-table-seat,
        .admin-table-skeleton {
            animation: none;
            transition: none;
        }
    }

    /* Error & Empty State */
    .admin-table-state {
        border: 1.5px dashed var(--border);
        border-radius: 12px;
        padding: 36px 20px;
        text-align: center;
        color: var(--text-2);
        background: #FAFBF9;
    }

    .admin-table-state--error {
        border-color: #FCA5A5;
        background: #FEF2F2;
        color: #991B1B;
    }

    .admin-table-state h3 {
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .admin-table-state p {
        font-size: 13px;
        margin-bottom: 16px;
        line-height: 1.5;
    }

    /* Inline Error Banner for Toggle Failure */
    .admin-table-inline-error {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #991B1B;
        padding: 12px 16px;
        border-radius: 10px;
        margin-bottom: 16px;
        font-size: 13px;
        font-weight: 600;
    }

    /* Toast */
    .admin-table-toast {
        position: fixed;
        right: 24px;
        bottom: 24px;
        z-index: 9999;
        display: none;
        align-items: center;
        gap: 10px;
        padding: 12px 18px;
        border-radius: 10px;
        background: #1D3B23;
        color: #FFFFFF;
        font-size: 13.5px;
        font-weight: 700;
        box-shadow: 0 10px 28px rgba(15, 31, 19, 0.25);
        max-width: calc(100vw - 32px);
    }

    .admin-table-toast.is-error {
        background: #991B1B;
    }

    @media (max-width: 900px) {
        .tables-stat-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }
    }

    @media (max-width: 767px) {
        .tables-board-card {
            padding: 14px 12px;
        }

        .admin-table-grid {
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 6px;
        }

        .admin-table-seat {
            min-width: 44px;
            min-height: 48px;
            padding: 6px 2px;
        }

        .admin-table-seat__num {
            font-size: 14px;
        }

        .admin-table-seat__status {
            font-size: 10px;
        }

        .page-header-right {
            width: 100%;
            flex-wrap: wrap;
        }

        .page-header-right .btn {
            flex: 1 1 auto;
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <h1>Kelola Meja</h1>
        <p>Pantau, tambah, hapus, dan ubah status keterisian meja pelanggan Kedai Cap Tiga Buaya.</p>
    </div>
    <div class="page-header-right">
        <button type="button" class="btn btn-primary" id="btnOpenAddTableModal" aria-label="Tambah meja baru">
            <i class="fa-solid fa-plus" aria-hidden="true"></i>
            <span>Tambah Meja</span>
        </button>
        <button type="button" class="btn btn-outline" id="btnRefreshAdminTables" aria-label="Perbarui status meja">
            <i class="fa-solid fa-rotate" aria-hidden="true"></i>
            <span>Perbarui</span>
        </button>
        <button type="button" class="btn btn-danger" id="btnResetAllTables" {{ $totalTables === 0 ? 'disabled' : '' }}>
            <i class="fa-solid fa-broom" aria-hidden="true"></i>
            <span>Kosongkan Semua Meja</span>
        </button>
    </div>
</div>

@if (session('success'))
    <div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a; padding: 12px 16px; border-radius: 8px; font-size: 13.5px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div style="background-color: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 12px 16px; border-radius: 8px; font-size: 13.5px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
        <span>{{ session('error') }}</span>
    </div>
@endif

{{-- Ringkasan Meja --}}
<div class="tables-stat-grid">
    <div class="stat-card">
        <div>
            <div class="stat-label">Meja Tersedia</div>
            <div class="stat-value" style="color: #1D3B23;">
                <span id="statAvailableCount">{{ $availableCount }}</span> / <span class="stat-total-ref">{{ $totalTables }}</span>
            </div>
            <div class="stat-note">Siap ditempati pelanggan</div>
        </div>
        <div class="stat-icon" style="background: #ECFDF5; color: #1D3B23;">
            <i class="fa-solid fa-chair" aria-hidden="true"></i>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Meja Terisi</div>
            <div class="stat-value" style="color: #4A4A4A;">
                <span id="statOccupiedCount">{{ $occupiedCount }}</span> / <span class="stat-total-ref">{{ $totalTables }}</span>
            </div>
            <div class="stat-note">Sedang digunakan pelanggan</div>
        </div>
        <div class="stat-icon" style="background: #E5E7EB; color: #4A4A4A;">
            <i class="fa-solid fa-users" aria-hidden="true"></i>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Kapasitas Kedai</div>
            <div class="stat-value">
                <span id="statTotalCount">{{ $totalTables }}</span> Meja
            </div>
            <div class="stat-note">Total meja aktif untuk pelanggan</div>
        </div>
        <div class="stat-icon" style="background: #F1F5F9; color: #1E293B;">
            <i class="fa-solid fa-table-cells" aria-hidden="true"></i>
        </div>
    </div>
</div>

{{-- Inline Error Banner untuk Aksi Toggle / Reset --}}
<div class="admin-table-inline-error" id="adminTableInlineError" style="display: none;" role="alert">
    <span id="adminTableInlineErrorText">Terjadi kesalahan saat memperbarui status meja.</span>
    <button type="button" class="btn btn-sm btn-primary" id="btnInlineRetryTables">Coba Lagi</button>
</div>

{{-- Denah Meja --}}
<div class="tables-board-card">
    <div class="tables-board-top">
        <p class="tables-board-hint">Klik 1x pada meja untuk mengubah status (Tersedia atau Terisi), atau klik ikon &times; untuk menghapus meja.</p>
        <div class="tables-legend" aria-label="Legenda status meja">
            <span class="tables-legend-item">
                <span class="tables-legend-swatch tables-legend-swatch--available" aria-hidden="true"></span>
                <span>Tersedia</span>
            </span>
            <span class="tables-legend-item">
                <span class="tables-legend-swatch tables-legend-swatch--occupied" aria-hidden="true">
                    <i class="fa-solid fa-minus" style="font-size: 10px;" aria-hidden="true"></i>
                </span>
                <span>Terisi</span>
            </span>
        </div>
    </div>

    {{-- Loading State (50 kotak skeleton) --}}
    <div class="admin-table-grid" id="adminTableGridLoading" style="display: none;" aria-busy="true" aria-label="Memuat daftar meja">
        @for ($i = 1; $i <= 50; $i++)
            <div class="admin-table-skeleton" aria-hidden="true"></div>
        @endfor
    </div>

    {{-- Error State --}}
    <div class="admin-table-state admin-table-state--error" id="adminTableGridError" style="display: none;" role="alert">
        <h3>Gagal Memuat Data Meja</h3>
        <p id="adminTableErrorText">Terjadi kendala saat mengambil status meja terbaru dari server.</p>
        <button type="button" class="btn btn-primary" id="btnAdminRetryTables">Coba Lagi</button>
    </div>

    {{-- Empty State --}}
    <div class="admin-table-state" id="adminTableGridEmpty" style="{{ $tables->isEmpty() ? '' : 'display: none;' }}">
        <h3>Data Meja Belum Tersedia</h3>
        <p>Belum ada data meja di database. Jalankan seeder <code>php artisan db:seed --class=TableSeeder</code> untuk mengisi 50 meja awal.</p>
        <button type="button" class="btn btn-outline" id="btnAdminEmptyRetry">Muat Ulang</button>
    </div>

    {{-- Grid 50 Meja --}}
    <div class="admin-table-grid" id="adminTableGrid" role="group" aria-label="Denah 50 meja kedai" style="{{ $tables->isEmpty() ? 'display: none;' : '' }}">
        @foreach ($tables as $tbl)
            @php
                $isAvailable = $tbl->status === 'available';
                $formattedNo = str_pad((string) $tbl->table_number, 2, '0', STR_PAD_LEFT);
            @endphp
            <button
                type="button"
                class="admin-table-seat {{ $isAvailable ? 'is-available' : 'is-occupied' }}"
                data-table-number="{{ $tbl->table_number }}"
                data-status="{{ $tbl->status }}"
                aria-pressed="{{ $isAvailable ? 'false' : 'true' }}"
                aria-label="Meja {{ $tbl->table_number }}, {{ $isAvailable ? 'Tersedia. Klik untuk tandai terisi' : 'Terisi. Klik untuk tandai tersedia' }}"
            >
                <span class="admin-table-seat__num">{{ $formattedNo }}</span>
                <span class="admin-table-seat__status">{{ $isAvailable ? 'Tersedia' : 'Terisi' }}</span>
            </button>
        @endforeach
    </div>
</div>

{{-- Toast Umpan Balik Instan --}}
<div id="adminTableToast" class="admin-table-toast" role="status" aria-live="polite">
    <i class="fa-solid fa-circle-check" id="adminTableToastIcon" aria-hidden="true"></i>
    <span id="adminTableToastText">Status meja diperbarui.</span>
</div>

{{-- Modal Tambah Meja Baru --}}
<div id="modalAddTable" class="admin-table-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="modalAddTableTitle">
    <div class="admin-table-modal-card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
            <h3 id="modalAddTableTitle" style="font-size:16px; font-weight:700; color:var(--text-1); margin:0;">Tambah Meja Baru</h3>
            <button type="button" id="btnCloseAddTableModal" aria-label="Tutup modal" style="background:none; border:none; font-size:18px; color:var(--text-3); cursor:pointer; padding:4px 8px;">&times;</button>
        </div>
        <form id="formAddTable">
            <div style="margin-bottom:14px;">
                <label for="inputNewTableNumber" style="display:block; font-size:13px; font-weight:600; color:var(--text-1); margin-bottom:6px;">Nomor Meja</label>
                <input type="number" id="inputNewTableNumber" name="table_number" min="1" max="999" required
                    style="width:100%; padding:10px 12px; border:1px solid var(--border); border-radius:8px; font-size:14px; font-family:inherit; background:var(--surface); color:var(--text-1);"
                    placeholder="Contoh: 51">
                <p id="addTableErrorMsg" style="display:none; color:#DC2626; font-size:12px; margin-top:6px; font-weight:600;"></p>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn btn-outline" id="btnCancelAddTable">Batal</button>
                <button type="submit" class="btn btn-primary" id="btnSubmitAddTable">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    <span>Simpan Meja</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const csrfToken = '{{ csrf_token() }}';
    const statusUrl = "{{ route('admin.tables.status') }}";
    const storeUrl = "{{ route('admin.tables.store') }}";
    const resetUrl = "{{ route('admin.tables.reset') }}";
    const toggleUrlTemplate = "{{ route('admin.tables.toggle', ['tableNumber' => '__NUM__']) }}";
    const destroyUrlTemplate = "{{ route('admin.tables.destroy', ['tableNumber' => '__NUM__']) }}";

    const gridEl = document.getElementById('adminTableGrid');
    const loadingEl = document.getElementById('adminTableGridLoading');
    const errorEl = document.getElementById('adminTableGridError');
    const errorTextEl = document.getElementById('adminTableErrorText');
    const emptyEl = document.getElementById('adminTableGridEmpty');
    const inlineErrorEl = document.getElementById('adminTableInlineError');
    const inlineErrorTextEl = document.getElementById('adminTableInlineErrorText');

    const statAvailableEl = document.getElementById('statAvailableCount');
    const statOccupiedEl = document.getElementById('statOccupiedCount');
    const statTotalEl = document.getElementById('statTotalCount');
    const statTotalRefs = document.querySelectorAll('.stat-total-ref');

    const btnRefresh = document.getElementById('btnRefreshAdminTables');
    const btnResetAll = document.getElementById('btnResetAllTables');
    const btnRetry = document.getElementById('btnAdminRetryTables');
    const btnEmptyRetry = document.getElementById('btnAdminEmptyRetry');
    const btnInlineRetry = document.getElementById('btnInlineRetryTables');

    const toastEl = document.getElementById('adminTableToast');
    const toastTextEl = document.getElementById('adminTableToastText');
    const toastIconEl = document.getElementById('adminTableToastIcon');
    let toastTimer = null;

    let tablesState = @json($tables->map(fn($t) => ['table_number' => (int) $t->table_number, 'status' => $t->status])->values());
    let pendingNumbers = new Set();

    function padNo(num) {
        return String(num).padStart(2, '0');
    }

    function showToast(message, isError = false) {
        if (!toastEl || !toastTextEl) return;
        if (toastTimer) clearTimeout(toastTimer);

        toastTextEl.textContent = message;
        toastEl.classList.toggle('is-error', isError);
        if (toastIconEl) {
            toastIconEl.className = isError ? 'fa-solid fa-triangle-exclamation' : 'fa-solid fa-circle-check';
        }
        toastEl.style.display = 'flex';
        toastTimer = setTimeout(() => {
            toastEl.style.display = 'none';
        }, 3000);
    }

    function showInlineError(message) {
        if (!inlineErrorEl || !inlineErrorTextEl) return;
        inlineErrorTextEl.textContent = message;
        inlineErrorEl.style.display = 'flex';
    }

    function hideInlineError() {
        if (inlineErrorEl) inlineErrorEl.style.display = 'none';
    }

    function setBoardState(stateName, errorMsg = '') {
        if (gridEl) gridEl.style.display = stateName === 'ready' ? 'grid' : 'none';
        if (loadingEl) loadingEl.style.display = stateName === 'loading' ? 'grid' : 'none';
        if (errorEl) errorEl.style.display = stateName === 'error' ? 'block' : 'none';
        if (emptyEl) emptyEl.style.display = stateName === 'empty' ? 'block' : 'none';
        if (stateName === 'error' && errorTextEl && errorMsg) {
            errorTextEl.textContent = errorMsg;
        }
    }

    function updateCounters(available, occupied, total) {
        if (statAvailableEl) statAvailableEl.textContent = String(available);
        if (statOccupiedEl) statOccupiedEl.textContent = String(occupied);
        if (statTotalEl) statTotalEl.textContent = String(total);
        statTotalRefs.forEach(el => { el.textContent = String(total); });
        if (btnResetAll) btnResetAll.disabled = total === 0;
    }

    function recalculateCountersFromState() {
        const total = tablesState.length;
        const available = tablesState.filter(t => t.status === 'available').length;
        const occupied = total - available;
        updateCounters(available, occupied, total);
    }

    function renderGrid(tables) {
        tablesState = Array.isArray(tables) ? tables : [];
        recalculateCountersFromState();

        if (!gridEl) return;

        if (tablesState.length === 0) {
            setBoardState('empty');
            return;
        }

        const fragment = document.createDocumentFragment();
        tablesState.forEach(tbl => {
            const num = Number(tbl.table_number);
            const isAvailable = tbl.status === 'available';

            const card = document.createElement('div');
            card.setAttribute('role', 'button');
            card.setAttribute('tabindex', '0');
            card.className = 'admin-table-seat ' + (isAvailable ? 'is-available' : 'is-occupied');
            card.dataset.tableNumber = String(num);
            card.dataset.status = tbl.status;
            card.setAttribute('aria-pressed', isAvailable ? 'false' : 'true');
            card.setAttribute(
                'aria-label',
                isAvailable
                    ? `Meja ${num}, Tersedia. Klik untuk tandai terisi`
                    : `Meja ${num}, Terisi. Klik untuk tandai tersedia`
            );

            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.className = 'admin-table-delete-btn';
            delBtn.title = `Hapus Meja ${num}`;
            delBtn.setAttribute('aria-label', `Hapus Meja ${num}`);
            delBtn.innerHTML = '<i class="fa-solid fa-xmark" aria-hidden="true"></i>';
            delBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                confirmDeleteTable(num, tbl.status);
            });

            const numSpan = document.createElement('span');
            numSpan.className = 'admin-table-seat__num';
            numSpan.textContent = padNo(num);

            const statusSpan = document.createElement('span');
            statusSpan.className = 'admin-table-seat__status';
            statusSpan.textContent = isAvailable ? 'Tersedia' : 'Terisi';

            card.appendChild(delBtn);
            card.appendChild(numSpan);
            card.appendChild(statusSpan);

            card.addEventListener('click', () => handleToggleTable(num, card));
            card.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    handleToggleTable(num, card);
                }
            });
            fragment.appendChild(card);
        });

        gridEl.innerHTML = '';
        gridEl.appendChild(fragment);
        setBoardState('ready');
    }

    async function fetchAdminTables() {
        hideInlineError();
        if (btnRefresh) btnRefresh.disabled = true;
        setBoardState('loading');

        try {
            const res = await fetch(statusUrl, {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) {
                throw new Error(`Gagal memuat status meja (HTTP ${res.status}).`);
            }
            const data = await res.json();
            if (!data.success || !Array.isArray(data.tables)) {
                throw new Error(data.message || 'Respons data meja tidak valid.');
            }
            renderGrid(data.tables);
        } catch (err) {
            console.error('Admin fetch tables error:', err);
            setBoardState('error', err.message || 'Gagal mengambil data meja. Periksa koneksi Anda lalu coba lagi.');
        } finally {
            if (btnRefresh) btnRefresh.disabled = false;
        }
    }

    async function handleToggleTable(tableNumber, btnEl) {
        if (pendingNumbers.has(tableNumber)) return;
        pendingNumbers.add(tableNumber);
        hideInlineError();

        if (btnEl) {
            btnEl.classList.add('is-busy');
            btnEl.disabled = true;
        }

        const url = toggleUrlTemplate.replace('__NUM__', String(tableNumber));

        try {
            const res = await fetch(url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            const data = await res.json().catch(() => ({}));
            if (!res.ok || !data.success || !data.table) {
                throw new Error(data.message || `Gagal mengubah status Meja ${tableNumber}.`);
            }

            const targetIdx = tablesState.findIndex(t => Number(t.table_number) === Number(tableNumber));
            if (targetIdx !== -1) {
                tablesState[targetIdx].status = data.table.status;
            }

            renderGrid(tablesState);
            updateCounters(data.available_count, data.occupied_count, data.total);
            showToast(data.message || `Status Meja ${tableNumber} diperbarui.`);
        } catch (err) {
            console.error('Toggle table error:', err);
            showInlineError(err.message || `Gagal mengubah status Meja ${tableNumber}.`);
            showToast(err.message || 'Gagal mengubah status meja.', true);
            if (btnEl) {
                btnEl.classList.remove('is-busy');
                btnEl.disabled = false;
            }
        } finally {
            pendingNumbers.delete(tableNumber);
        }
    }

    async function executeResetAllTables() {
        hideInlineError();
        if (btnResetAll) btnResetAll.disabled = true;

        try {
            const res = await fetch(resetUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            const data = await res.json().catch(() => ({}));
            if (!res.ok || !data.success) {
                throw new Error(data.message || 'Gagal mengosongkan semua meja.');
            }

            renderGrid(data.tables || tablesState.map(t => ({ ...t, status: 'available' })));
            updateCounters(data.available_count, data.occupied_count, data.total);
            showToast(data.message || 'Semua meja berhasil dikosongkan.');
        } catch (err) {
            console.error('Reset all tables error:', err);
            showInlineError(err.message || 'Gagal mengosongkan semua meja.');
            showToast(err.message || 'Gagal mengosongkan semua meja.', true);
        } finally {
            if (btnResetAll) btnResetAll.disabled = tablesState.length === 0;
        }
    }

    // ── Tambah & Hapus Meja ──
    const modalAddTable = document.getElementById('modalAddTable');
    const btnOpenAddTable = document.getElementById('btnOpenAddTableModal');
    const btnCloseAddTable = document.getElementById('btnCloseAddTableModal');
    const btnCancelAddTable = document.getElementById('btnCancelAddTable');
    const formAddTable = document.getElementById('formAddTable');
    const inputNewTableNumber = document.getElementById('inputNewTableNumber');
    const addTableErrorMsg = document.getElementById('addTableErrorMsg');
    const btnSubmitAddTable = document.getElementById('btnSubmitAddTable');

    function openAddTableModal() {
        if (!modalAddTable) return;
        const maxNum = tablesState.reduce((max, t) => Math.max(max, Number(t.table_number)), 0);
        if (inputNewTableNumber) inputNewTableNumber.value = String(maxNum + 1);
        if (addTableErrorMsg) {
            addTableErrorMsg.style.display = 'none';
            addTableErrorMsg.textContent = '';
        }
        modalAddTable.style.display = 'flex';
        if (inputNewTableNumber) inputNewTableNumber.focus();
    }

    function closeAddTableModal() {
        if (modalAddTable) modalAddTable.style.display = 'none';
    }

    if (btnOpenAddTable) btnOpenAddTable.addEventListener('click', openAddTableModal);
    if (btnCloseAddTable) btnCloseAddTable.addEventListener('click', closeAddTableModal);
    if (btnCancelAddTable) btnCancelAddTable.addEventListener('click', closeAddTableModal);
    if (modalAddTable) {
        modalAddTable.addEventListener('click', (e) => {
            if (e.target === modalAddTable) closeAddTableModal();
        });
    }

    if (formAddTable) {
        formAddTable.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!inputNewTableNumber) return;
            const tableNum = parseInt(inputNewTableNumber.value, 10);
            if (addTableErrorMsg) addTableErrorMsg.style.display = 'none';
            if (btnSubmitAddTable) btnSubmitAddTable.disabled = true;

            try {
                const res = await fetch(storeUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ table_number: tableNum })
                });
                const data = await res.json().catch(() => ({}));
                if (!res.ok || !data.success) {
                    const errMsg = (data.errors && data.errors.table_number && data.errors.table_number[0])
                        || data.message
                        || 'Gagal menambahkan meja baru.';
                    if (addTableErrorMsg) {
                        addTableErrorMsg.textContent = errMsg;
                        addTableErrorMsg.style.display = 'block';
                    }
                    return;
                }

                renderGrid(data.tables || tablesState);
                closeAddTableModal();
                showToast(data.message || `Meja ${tableNum} berhasil ditambahkan.`);
            } catch (err) {
                console.error('Add table error:', err);
                if (addTableErrorMsg) {
                    addTableErrorMsg.textContent = 'Terjadi kesalahan jaringan saat menambah meja.';
                    addTableErrorMsg.style.display = 'block';
                }
            } finally {
                if (btnSubmitAddTable) btnSubmitAddTable.disabled = false;
            }
        });
    }

    async function executeDeleteTable(tableNumber) {
        if (pendingNumbers.has(tableNumber)) return;
        pendingNumbers.add(tableNumber);
        hideInlineError();

        try {
            const url = destroyUrlTemplate.replace('__NUM__', String(tableNumber));
            const res = await fetch(url, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok || !data.success) {
                throw new Error(data.message || `Gagal menghapus Meja ${tableNumber}.`);
            }

            renderGrid(data.tables || tablesState.filter(t => Number(t.table_number) !== Number(tableNumber)));
            showToast(data.message || `Meja ${tableNumber} berhasil dihapus.`);
        } catch (err) {
            console.error('Delete table error:', err);
            showInlineError(err.message || `Gagal menghapus Meja ${tableNumber}.`);
            showToast(err.message || 'Gagal menghapus meja.', true);
        } finally {
            pendingNumbers.delete(tableNumber);
        }
    }

    function confirmDeleteTable(tableNumber, status) {
        if (status !== 'available') {
            showToast(`Meja ${tableNumber} sedang terisi. Kosongkan meja terlebih dahulu sebelum menghapus.`, true);
            return;
        }

        if (window.showAdminConfirm) {
            window.showAdminConfirm({
                title: `Hapus Meja ${padNo(tableNumber)}?`,
                message: `Meja ${tableNumber} akan dihapus dari daftar meja admin dan halaman pemesanan pelanggan.`,
                type: 'danger',
                confirmText: 'Ya, Hapus Meja',
                cancelText: 'Batal',
                onConfirm: () => executeDeleteTable(tableNumber)
            });
        } else if (confirm(`Hapus Meja ${tableNumber} dari daftar meja?`)) {
            executeDeleteTable(tableNumber);
        }
    }

    if (btnResetAll) {
        btnResetAll.addEventListener('click', () => {
            if (window.showAdminConfirm) {
                window.showAdminConfirm({
                    title: 'Kosongkan Semua Meja?',
                    message: `Seluruh ${tablesState.length} meja akan diubah menjadi status Tersedia. Pastikan tidak ada pelanggan yang masih menempati meja.`,
                    type: 'warning',
                    confirmText: 'Ya, Kosongkan Semua',
                    cancelText: 'Batal',
                    onConfirm: executeResetAllTables
                });
            } else if (confirm('Kosongkan semua meja menjadi status Tersedia?')) {
                executeResetAllTables();
            }
        });
    }

    if (btnRefresh) btnRefresh.addEventListener('click', fetchAdminTables);
    if (btnRetry) btnRetry.addEventListener('click', fetchAdminTables);
    if (btnEmptyRetry) btnEmptyRetry.addEventListener('click', fetchAdminTables);
    if (btnInlineRetry) btnInlineRetry.addEventListener('click', fetchAdminTables);

    renderGrid(tablesState);
});
</script>
@endpush

@endsection
