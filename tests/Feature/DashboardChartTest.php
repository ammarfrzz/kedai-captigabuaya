<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardChartTest extends TestCase
{
    use RefreshDatabase;

    private function createOrder(array $overrides = []): Order
    {
        static $seq = 1;
        $seq++;

        $order = Order::create(array_merge([
            'order_number' => 'CTB-TEST-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT),
            'order_type' => 'dine_in',
            'customer_name' => 'Pelanggan Uji',
            'table_number' => '1',
            'subtotal' => 25000,
            'tax' => 0,
            'total' => 25000,
            'payment_method' => 'Tunai (Kasir)',
            'payment_status' => 'paid',
            'order_status' => 'completed',
        ], $overrides));

        if (isset($overrides['created_at'])) {
            $order->created_at = $overrides['created_at'];
            $order->updated_at = $overrides['created_at'];
            $order->save();
        }

        return $order;
    }

    public function test_dashboard_renders_all_period_tabs_daily_controls_and_straight_line_config(): void
    {
        $admin = User::factory()->create();
        $this->createOrder(['total' => 30000, 'created_at' => now()]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('Harian')
            ->assertSee('5 Hari')
            ->assertSee('Minggu Ini')
            ->assertSee('Bulan Ini')
            ->assertSee('1 Tahun')
            ->assertSee('Maks')
            ->assertSee('id="chartDateInput"', false)
            ->assertSee('id="btnPrevDay"', false)
            ->assertSee('id="btnNextDay"', false)
            ->assertSee('id="btnDownloadCsv"', false)
            ->assertSee('id="btnRetryChart"', false)
            ->assertSee('tension: 0', false);
    }

    public function test_daily_chart_data_for_specific_past_date_groups_24_hours_accurately(): void
    {
        $admin = User::factory()->create();
        $wednesday = Carbon::today()->previous(Carbon::WEDNESDAY);
        $prevDay = $wednesday->copy()->subDay();

        // Previous day paid order (for real comparison calculation)
        $this->createOrder([
            'total' => 50000,
            'payment_status' => 'paid',
            'created_at' => $prevDay->copy()->setTime(10, 15),
        ]);

        // Wednesday paid orders at 09:xx and 13:xx
        $this->createOrder([
            'total' => 25000,
            'payment_status' => 'paid',
            'order_status' => 'completed',
            'created_at' => $wednesday->copy()->setTime(9, 20),
        ]);
        $this->createOrder([
            'total' => 75000,
            'payment_status' => 'paid',
            'order_status' => 'processing',
            'created_at' => $wednesday->copy()->setTime(13, 10),
        ]);
        // Unpaid & cancelled orders should NOT count towards paid omset
        $this->createOrder([
            'total' => 40000,
            'payment_status' => 'unpaid',
            'order_status' => 'pending',
            'created_at' => $wednesday->copy()->setTime(13, 45),
        ]);
        $this->createOrder([
            'total' => 99000,
            'payment_status' => 'unpaid',
            'order_status' => 'cancelled',
            'created_at' => $wednesday->copy()->setTime(15, 0),
        ]);

        $response = $this->actingAs($admin)->getJson(route('admin.dashboard.chart', [
            'period' => 'hari',
            'date' => $wednesday->format('Y-m-d'),
        ]));

        $response->assertOk()
            ->assertJson([
                'period' => 'hari',
                'date' => $wednesday->format('Y-m-d'),
                'summary' => [
                    'omset' => 100000,
                    'orders' => 3,
                    'paidOrders' => 2,
                    'avg' => 50000,
                    'avgLabel' => 'Rata-rata Per Pesanan',
                    'peakHour' => '13:00 - 14:00',
                    'comparison' => '+100% dari hari sebelumnya',
                ],
            ])
            ->assertJsonCount(24, 'labels')
            ->assertJsonCount(24, 'fullLabels')
            ->assertJsonCount(24, 'omset')
            ->assertJsonCount(24, 'jumlah');

        $json = $response->json();
        $this->assertSame(25000, $json['omset'][9]);
        $this->assertSame(1, $json['jumlah'][9]);
        $this->assertSame(75000, $json['omset'][13]);
        $this->assertSame(1, $json['jumlah'][13]);
        $this->assertSame(0, $json['omset'][0]);
    }

    public function test_empty_date_returns_honest_zero_summary_without_fake_comparison(): void
    {
        $admin = User::factory()->create();
        $emptyDate = Carbon::today()->subDays(10)->format('Y-m-d');

        $response = $this->actingAs($admin)->getJson(route('admin.dashboard.chart', [
            'period' => 'hari',
            'date' => $emptyDate,
        ]));

        $response->assertOk()
            ->assertJson([
                'period' => 'hari',
                'date' => $emptyDate,
                'summary' => [
                    'omset' => 0,
                    'orders' => 0,
                    'avg' => 0,
                    'peakHour' => null,
                    'comparison' => null,
                ],
            ]);
    }

    public function test_multi_day_and_monthly_periods_return_expected_structures(): void
    {
        $admin = User::factory()->create();
        $this->createOrder([
            'total' => 45000,
            'payment_status' => 'paid',
            'created_at' => Carbon::today()->subMonths(14)->startOfMonth()->addDays(3),
        ]);
        $this->createOrder([
            'total' => 60000,
            'payment_status' => 'paid',
            'created_at' => Carbon::today()->setTime(11, 0),
        ]);

        $fiveDays = $this->actingAs($admin)->getJson(route('admin.dashboard.chart', ['period' => '5hari']));
        $fiveDays->assertOk()
            ->assertJson(['period' => '5hari'])
            ->assertJsonCount(5, 'labels')
            ->assertJsonCount(5, 'dates');
        $this->assertSame(Carbon::today()->format('Y-m-d'), $fiveDays->json('dates.4'));

        $week = $this->actingAs($admin)->getJson(route('admin.dashboard.chart', ['period' => 'minggu']));
        $week->assertOk()->assertJson(['period' => 'minggu']);
        $this->assertNotEmpty($week->json('dates'));

        $month = $this->actingAs($admin)->getJson(route('admin.dashboard.chart', ['period' => 'bulan']));
        $month->assertOk()->assertJson(['period' => 'bulan']);
        $this->assertSame(Carbon::today()->day, count($month->json('labels')));

        $year = $this->actingAs($admin)->getJson(route('admin.dashboard.chart', ['period' => 'tahun']));
        $year->assertOk()
            ->assertJson(['period' => 'tahun'])
            ->assertJsonCount(12, 'labels');

        $maks = $this->actingAs($admin)->getJson(route('admin.dashboard.chart', ['period' => 'maks']));
        $maks->assertOk()->assertJson(['period' => 'maks']);
        $this->assertGreaterThanOrEqual(15, count($maks->json('labels')));
    }

    public function test_chart_data_validates_period_and_future_date(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->getJson(route('admin.dashboard.chart', ['period' => 'invalid']))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['period']);

        $this->actingAs($admin)
            ->getJson(route('admin.dashboard.chart', [
                'period' => 'hari',
                'date' => Carbon::tomorrow()->format('Y-m-d'),
            ]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['date']);
    }
}
