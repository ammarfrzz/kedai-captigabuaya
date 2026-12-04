<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik Realtime
        $totalOrdersCount = Order::where('order_status', '!=', 'cancelled')->count();
        $todayOrdersCount = Order::where('order_status', '!=', 'cancelled')
            ->whereDate('created_at', today())
            ->count();
        $totalRevenue = (float) Order::where('payment_status', 'paid')->sum('total');
        $activeMenusCount = Menu::where('is_available', true)->count();

        // Data awal grafik: Minggu Ini (konsisten dengan tab default)
        $initialChart = $this->getChartData('minggu');
        $peakHour = $this->getPeakHour();
        $todayDate = Carbon::today()->format('Y-m-d');

        return view('admin.dashboard.index', compact(
            'totalOrdersCount',
            'todayOrdersCount',
            'totalRevenue',
            'activeMenusCount',
            'initialChart',
            'peakHour',
            'todayDate'
        ));
    }

    /**
     * API endpoint untuk chart data (JSON)
     */
    public function chartData(Request $request)
    {
        $validated = $request->validate([
            'period' => ['nullable', 'in:hari,5hari,minggu,bulan,tahun,maks'],
            'date'   => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
        ], [
            'period.in' => 'Periode grafik tidak valid.',
            'date.date_format' => 'Format tanggal harus YYYY-MM-DD.',
            'date.before_or_equal' => 'Tanggal tidak boleh melebihi hari ini.',
        ]);

        $period = $validated['period'] ?? 'minggu';
        $date = $validated['date'] ?? Carbon::today()->format('Y-m-d');

        return response()->json($this->getChartData($period, $date));
    }

    private function getChartData(string $period, ?string $date = null): array
    {
        $today = Carbon::today();
        $selectedDate = $date ? Carbon::createFromFormat('Y-m-d', $date)->startOfDay() : $today->copy();
        if ($selectedDate->gt($today)) {
            $selectedDate = $today->copy();
        }

        return match ($period) {
            'hari'  => $this->buildHourlyChart($selectedDate),
            '5hari' => $this->buildDailyChart(
                '5hari',
                $today->copy()->subDays(4)->startOfDay(),
                $today->copy()->endOfDay(),
                'Omset 5 Hari Terakhir',
                'Per hari (5 hari terakhir)',
                '5 hari terakhir'
            ),
            'bulan' => $this->buildDailyChart(
                'bulan',
                $today->copy()->startOfMonth(),
                $today->copy()->endOfDay(),
                'Omset Bulan Ini',
                'Per hari bulan ini',
                'Bulan ini'
            ),
            'tahun' => $this->buildMonthlyChart(
                'tahun',
                $today->copy()->startOfMonth()->subMonths(11),
                $today->copy()->endOfDay(),
                'Omset 1 Tahun Terakhir',
                'Per bulan (12 bulan terakhir)',
                '12 bulan terakhir'
            ),
            'maks'  => $this->buildMaxChart(),
            default => $this->buildDailyChart(
                'minggu',
                $today->copy()->startOfWeek(),
                $today->copy()->endOfDay(),
                'Omset Minggu Ini',
                'Per hari minggu ini',
                'Minggu ini'
            ),
        };
    }

    private function buildHourlyChart(Carbon $selectedDate): array
    {
        $start = $selectedDate->copy()->startOfDay();
        $end = $selectedDate->copy()->endOfDay();
        $periodLabel = $selectedDate->copy()->locale('id')->translatedFormat('D, d M Y');

        $hourExpr = $this->sqlHourExpr('created_at');
        $rows = Order::where('payment_status', 'paid')
            ->whereBetween('created_at', [$start, $end])
            ->select(
                DB::raw("{$hourExpr} as jam"),
                DB::raw('SUM(total) as omset'),
                DB::raw('COUNT(*) as jumlah')
            )
            ->groupBy('jam')
            ->get()
            ->keyBy(fn ($r) => (int) $r->jam);

        $labels = [];
        $fullLabels = [];
        $dates = [];
        $omset = [];
        $jumlah = [];

        for ($h = 0; $h < 24; $h++) {
            $nextH = ($h + 1) % 24;
            $startSlot = sprintf('%02d:00', $h);
            $endSlot = $h === 23 ? '24:00' : sprintf('%02d:00', $nextH);
            $labels[] = $startSlot;
            $fullLabels[] = "{$periodLabel} | {$startSlot} - {$endSlot} WIB";
            $dates[] = null;
            $omset[] = (float) ($rows[$h]->omset ?? 0);
            $jumlah[] = (int) ($rows[$h]->jumlah ?? 0);
        }

        $totalOmset = (float) array_sum($omset);
        $paidOrdersCount = (int) array_sum($jumlah);
        $ordersCount = Order::where('order_status', '!=', 'cancelled')
            ->whereBetween('created_at', [$start, $end])
            ->count();
        $avgPerOrder = $paidOrdersCount > 0 ? round($totalOmset / $paidOrdersCount) : 0;
        $peakHour = $this->getPeakHour($start, $end);

        // Perbandingan nyata dengan hari sebelumnya (hanya jika hari sebelumnya memiliki omset > 0)
        $prevStart = $selectedDate->copy()->subDay()->startOfDay();
        $prevEnd = $selectedDate->copy()->subDay()->endOfDay();
        $prevOmset = (float) Order::where('payment_status', 'paid')
            ->whereBetween('created_at', [$prevStart, $prevEnd])
            ->sum('total');

        $comparison = null;
        if ($prevOmset > 0 && $totalOmset > 0) {
            $diffPct = round((($totalOmset - $prevOmset) / $prevOmset) * 100, 1);
            $sign = $diffPct > 0 ? '+' : '';
            $comparison = "{$sign}" . str_replace('.', ',', (string) $diffPct) . '% dari hari sebelumnya';
        }

        return [
            'period'      => 'hari',
            'date'        => $selectedDate->format('Y-m-d'),
            'periodLabel' => $periodLabel,
            'labels'      => $labels,
            'fullLabels'  => $fullLabels,
            'dates'       => $dates,
            'omset'       => $omset,
            'jumlah'      => $jumlah,
            'summary'     => [
                'omset'       => $totalOmset,
                'orders'      => $ordersCount,
                'paidOrders'  => $paidOrdersCount,
                'avg'         => $avgPerOrder,
                'avgLabel'    => 'Rata-rata Per Pesanan',
                'avgNote'     => $paidOrdersCount > 0 ? 'Per transaksi lunas pada tanggal ini' : 'Belum ada transaksi lunas',
                'peakHour'    => $peakHour,
                'omsetTitle'  => "Omset {$periodLabel}",
                'omsetNote'   => $totalOmset > 0 ? 'Dari pesanan lunas' : 'Belum ada transaksi pada tanggal ini',
                'ordersNote'  => $ordersCount > 0 ? $periodLabel : 'Belum ada transaksi pada tanggal ini',
                'comparison'  => $comparison,
            ],
        ];
    }

    private function buildDailyChart(
        string $period,
        Carbon $start,
        Carbon $end,
        string $omsetTitle,
        string $avgNote,
        string $ordersNote
    ): array {
        $days = [];
        $cur = $start->copy()->startOfDay();
        $endDay = $end->copy()->startOfDay();
        while ($cur->lte($endDay)) {
            $days[] = $cur->format('Y-m-d');
            $cur->addDay();
        }

        $dateExpr = $this->sqlDateExpr('created_at');
        $rows = Order::where('payment_status', 'paid')
            ->whereBetween('created_at', [$start, $end])
            ->select(
                DB::raw("{$dateExpr} as tgl"),
                DB::raw('SUM(total) as omset'),
                DB::raw('COUNT(*) as jumlah')
            )
            ->groupBy('tgl')
            ->orderBy('tgl')
            ->get()
            ->keyBy('tgl');

        $labels = [];
        $fullLabels = [];
        $dates = [];
        $omset = [];
        $jumlah = [];

        foreach ($days as $day) {
            $dt = Carbon::parse($day)->locale('id');
            if ($period === 'bulan') {
                $labels[] = $dt->format('d');
            } elseif ($period === '5hari') {
                $labels[] = $dt->translatedFormat('D, d/m');
            } else {
                $labels[] = $dt->dayName;
            }
            $fullLabels[] = $dt->translatedFormat('D, d M Y');
            $dates[] = $day;
            $omset[] = (float) ($rows[$day]->omset ?? 0);
            $jumlah[] = (int) ($rows[$day]->jumlah ?? 0);
        }

        $totalOmset = (float) array_sum($omset);
        $paidOrdersCount = (int) array_sum($jumlah);
        $ordersCount = Order::where('order_status', '!=', 'cancelled')
            ->whereBetween('created_at', [$start, $end])
            ->count();
        $dayCount = max(1, count($days));
        $avgDaily = round($totalOmset / $dayCount);
        $peakHour = $this->getPeakHour($start, $end);
        $periodLabel = $start->copy()->locale('id')->translatedFormat('d M Y') . ' s.d. ' . $end->copy()->locale('id')->translatedFormat('d M Y');

        return [
            'period'      => $period,
            'date'        => Carbon::today()->format('Y-m-d'),
            'periodLabel' => $periodLabel,
            'labels'      => $labels,
            'fullLabels'  => $fullLabels,
            'dates'       => $dates,
            'omset'       => $omset,
            'jumlah'      => $jumlah,
            'summary'     => [
                'omset'       => $totalOmset,
                'orders'      => $ordersCount,
                'paidOrders'  => $paidOrdersCount,
                'avg'         => $avgDaily,
                'avgLabel'    => 'Rata-rata Harian',
                'avgNote'     => $avgNote,
                'peakHour'    => $peakHour,
                'omsetTitle'  => $omsetTitle,
                'omsetNote'   => $totalOmset > 0 ? 'Dari pesanan lunas' : 'Belum ada pemasukan pada periode ini',
                'ordersNote'  => $ordersCount > 0 ? $ordersNote : 'Belum ada pesanan pada periode ini',
                'comparison'  => null,
            ],
        ];
    }

    private function buildMonthlyChart(
        string $period,
        Carbon $start,
        Carbon $end,
        string $omsetTitle,
        string $avgNote,
        string $ordersNote
    ): array {
        $months = [];
        $cur = $start->copy()->startOfMonth();
        $endMonth = $end->copy()->startOfMonth();
        while ($cur->lte($endMonth)) {
            $months[] = $cur->format('Y-m');
            $cur->addMonth();
        }

        $monthExpr = $this->sqlMonthExpr('created_at');
        $rows = Order::where('payment_status', 'paid')
            ->whereBetween('created_at', [$start, $end])
            ->select(
                DB::raw("{$monthExpr} as bln"),
                DB::raw('SUM(total) as omset'),
                DB::raw('COUNT(*) as jumlah')
            )
            ->groupBy('bln')
            ->orderBy('bln')
            ->get()
            ->keyBy('bln');

        $labels = [];
        $fullLabels = [];
        $dates = [];
        $omset = [];
        $jumlah = [];

        foreach ($months as $ym) {
            $dt = Carbon::createFromFormat('Y-m', $ym)->startOfMonth()->locale('id');
            $labels[] = $dt->translatedFormat('M y');
            $fullLabels[] = $dt->translatedFormat('F Y');
            $dates[] = null;
            $omset[] = (float) ($rows[$ym]->omset ?? 0);
            $jumlah[] = (int) ($rows[$ym]->jumlah ?? 0);
        }

        $totalOmset = (float) array_sum($omset);
        $paidOrdersCount = (int) array_sum($jumlah);
        $ordersCount = Order::where('order_status', '!=', 'cancelled')
            ->whereBetween('created_at', [$start, $end])
            ->count();
        $monthCount = max(1, count($months));
        $avgMonthly = round($totalOmset / $monthCount);
        $peakHour = $this->getPeakHour($start, $end);
        $periodLabel = $start->copy()->locale('id')->translatedFormat('M Y') . ' s.d. ' . $end->copy()->locale('id')->translatedFormat('M Y');

        return [
            'period'      => $period,
            'date'        => Carbon::today()->format('Y-m-d'),
            'periodLabel' => $periodLabel,
            'labels'      => $labels,
            'fullLabels'  => $fullLabels,
            'dates'       => $dates,
            'omset'       => $omset,
            'jumlah'      => $jumlah,
            'summary'     => [
                'omset'       => $totalOmset,
                'orders'      => $ordersCount,
                'paidOrders'  => $paidOrdersCount,
                'avg'         => $avgMonthly,
                'avgLabel'    => 'Rata-rata Bulanan',
                'avgNote'     => $avgNote,
                'peakHour'    => $peakHour,
                'omsetTitle'  => $omsetTitle,
                'omsetNote'   => $totalOmset > 0 ? 'Dari pesanan lunas' : 'Belum ada pemasukan pada periode ini',
                'ordersNote'  => $ordersCount > 0 ? $ordersNote : 'Belum ada pesanan pada periode ini',
                'comparison'  => null,
            ],
        ];
    }

    private function buildMaxChart(): array
    {
        $firstOrderAt = Order::min('created_at');
        $start = $firstOrderAt
            ? Carbon::parse($firstOrderAt)->startOfMonth()
            : Carbon::today()->startOfMonth();
        $end = Carbon::today()->endOfDay();

        return $this->buildMonthlyChart(
            'maks',
            $start,
            $end,
            'Total Omset Keseluruhan',
            'Per bulan sepanjang data',
            'Sepanjang operasional'
        );
    }

    private function getPeakHour(?Carbon $start = null, ?Carbon $end = null): ?string
    {
        $hourExpr = $this->sqlHourExpr('created_at');
        $query = Order::where('order_status', '!=', 'cancelled')
            ->select(
                DB::raw("{$hourExpr} as jam"),
                DB::raw('COUNT(*) as total')
            );

        if ($start && $end) {
            $query->whereBetween('created_at', [$start, $end]);
        }

        $peak = $query->groupBy('jam')
            ->orderByDesc('total')
            ->first();

        if (!$peak) {
            return null;
        }

        $h = (int) $peak->jam;
        $endH = $h === 23 ? 24 : $h + 1;
        return sprintf('%02d:00 - %02d:00', $h, $endH);
    }

    private function sqlHourExpr(string $column): string
    {
        return DB::getDriverName() === 'sqlite'
            ? "CAST(strftime('%H', {$column}) AS INTEGER)"
            : "HOUR({$column})";
    }

    private function sqlDateExpr(string $column): string
    {
        return DB::getDriverName() === 'sqlite'
            ? "date({$column})"
            : "DATE({$column})";
    }

    private function sqlMonthExpr(string $column): string
    {
        return DB::getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', {$column})"
            : "DATE_FORMAT({$column}, '%Y-%m')";
    }
}
