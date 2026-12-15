<?php

namespace Tests\Feature;

use App\Http\Controllers\DashboardController;
use App\Models\ActivityLog;
use App\Models\CalculationRun;
use App\Models\Criterion;
use App\Models\MonthlySalesRecap;
use App\Models\Product;
use App\Models\ProductAssessment;
use App\Models\SimulationScenario;
use App\Models\User;
use App\Services\AhpService;
use App\Services\SalesRecapSyncService;
use App\Services\SawService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SpkJimertoTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_role_selection_requires_login_and_displays_welcome_message(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->assertNotNull($admin);

        $response = $this->get('/login?role=admin');
        $response->assertOk()
            ->assertSee('Masuk sebagai Admin')
            ->assertSee('camilan-jimerto-logo.png')
            ->assertSee('js/camilan-palette.js');
        $this->assertGuest();

        $this->get('/quick-login/admin')->assertNotFound();
        $this->assertGuest();

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'jimerto098',
            'role' => 'admin',
        ])->assertRedirect(route('dashboard'))
            ->assertSessionHas('success', 'Selamat datang, ' . $admin->name . '!');

        $this->assertAuthenticatedAs($admin);
    }

    public function test_owner_dashboard_profile_appears_before_greeting_and_uses_account_name(): void
    {
        $owner = User::where('role', 'pemilik_umkm')->first();

        $this->post('/login', [
            'email' => $owner->email,
            'password' => 'jimerto098',
            'role' => 'pemilik_umkm',
        ])->assertRedirect(route('dashboard'))
            ->assertSessionHas('success', 'Selamat datang, ' . $owner->name . '!');

        $this->get(route('dashboard'))
            ->assertSeeInOrder(['Periode:', $owner->name, 'Selamat datang, ' . $owner->name])
            ->assertSee('Selamat datang, ' . $owner->name)
            ->assertSee($owner->name)
            ->assertSee('Pemilik UMKM')
            ->assertSee('href="#rankingChart"', false)
            ->assertSee(route('ahp.index', ['run_id' => CalculationRun::where('is_active_dashboard', true)->value('id')]), false)
            ->assertSee(route('sales-recaps.transactions'), false);
    }

    public function test_selected_role_must_match_the_authenticated_account(): void
    {
        $admin = User::where('role', 'admin')->first();

        $this->from('/login?role=pemilik_umkm')->post('/login', [
            'email' => $admin->email,
            'password' => 'jimerto098',
            'role' => 'pemilik_umkm',
        ])->assertRedirect('/login?role=pemilik_umkm')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_role_switch_logs_out_and_opens_login_for_the_selected_role(): void
    {
        $admin = User::where('role', 'admin')->first();

        $this->actingAs($admin)
            ->post(route('role.switch', 'pemilik_umkm'))
            ->assertRedirect(route('login', ['role' => 'pemilik_umkm']))
            ->assertSessionHas('info');

        $this->assertGuest();
        $this->get(route('login', ['role' => 'pemilik_umkm']))
            ->assertOk()
            ->assertSee('Masuk sebagai Pemilik UMKM');
    }

    public function test_history_page_shows_persisted_csv_import_activity(): void
    {
        $admin = User::where('role', 'admin')->first();
        ActivityLog::record('csv_import', 'Berhasil mengimpor 12 baris.', ['imported_rows' => 12]);

        $this->actingAs($admin)
            ->get(route('history.index', ['type' => 'imports']))
            ->assertOk()
            ->assertSee('Berhasil mengimpor 12 baris.')
            ->assertSee('12');
    }

    public function test_simulation_scenarios_can_be_saved_and_applied_to_ahp(): void
    {
        $admin = User::where('role', 'admin')->first();
        $run = CalculationRun::where('is_active_dashboard', true)->firstOrFail();
        $weights = [];
        foreach (Criterion::orderBy('id')->pluck('id')->values() as $index => $criterionId) {
            $weights[$criterionId] = [30, 25, 20, 15, 10][$index];
        }
        $title = 'Uji skenario ' . uniqid();

        $this->actingAs($admin)
            ->post(route('simulations.scenarios.store'), [
                'run_id' => $run->id,
                'title' => $title,
                'weights' => $weights,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $scenario = SimulationScenario::where('title', $title)->firstOrFail();
        $this->post(route('simulations.scenarios.apply', $scenario->id))
            ->assertRedirect(route('ahp.index', ['run_id' => $run->id]));

        $this->assertDatabaseHas('activity_logs', [
            'event_type' => 'simulation_applied',
            'user_id' => $admin->id,
        ]);
    }

    public function test_dashboard_accessible_and_renders_kpis(): void
    {
        $admin = User::where('role', 'admin')->first();
        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Camilan Jimerto');
        $response->assertSee('js/camilan-palette.js');
        $response->assertSee(route('products.index'), false);
        $response->assertSee(route('ahp.index', ['run_id' => CalculationRun::where('is_active_dashboard', true)->value('id')]), false);
        $response->assertSee(route('sales-recaps.transactions'), false);
        $response->assertSee('Produk Dinilai');
        $response->assertSee('Prioritas Utama');
        $response->assertSee('Transaksi Penjualan');
        $response->assertSee('Faktor dominan');
        $response->assertSee($admin->name);
        $response->assertSee('Tempe Bergizi'); // Rank #1 product
        $response->assertSee('Tingkat Permintaan');
        $response->assertSee('Ganti role');
        $response->assertSee('Kelengkapan Data');
        $response->assertSee('Tren Penjualan Bulanan');
        $response->assertSee('Aktivitas Terbaru');
        $response->assertSee('Impor terakhir:');
        $response->assertDontSee('Produk Aktif');
        $response->assertDontSee('Penilaian Lengkap');
        $response->assertDontSee('Transaksi Periode');
    }

    public function test_homepage_opens_system_dashboard_and_requires_authentication(): void
    {
        $this->get('/')->assertRedirect('/login');

        $route = Route::getRoutes()->match(Request::create('/'));
        $this->assertSame(DashboardController::class . '@index', $route->getActionName());
    }

    public function test_ahp_consistency_and_weights_calculation(): void
    {
        $criteria = Criterion::orderBy('id')->get();
        $ahpService = app(AhpService::class);

        // Pairwise comparisons from the workbook's "perhitungan AHP" sheet.
        $pairwiseMap = [
            "{$criteria[0]->id}_{$criteria[1]->id}" => 0.5,
            "{$criteria[0]->id}_{$criteria[2]->id}" => 4.0,
            "{$criteria[0]->id}_{$criteria[3]->id}" => 3.0,
            "{$criteria[0]->id}_{$criteria[4]->id}" => 5.0,
            "{$criteria[1]->id}_{$criteria[2]->id}" => 2.0,
            "{$criteria[1]->id}_{$criteria[3]->id}" => 2.0,
            "{$criteria[1]->id}_{$criteria[4]->id}" => 3.0,
            "{$criteria[2]->id}_{$criteria[3]->id}" => 0.5,
            "{$criteria[2]->id}_{$criteria[4]->id}" => 2.0,
            "{$criteria[3]->id}_{$criteria[4]->id}" => 3.0,
        ];

        $result = $ahpService->calculate($pairwiseMap, $criteria);
        $this->assertTrue($result['is_consistent']);
        $this->assertLessThanOrEqual(0.10, $result['consistency_ratio']);
        $expectedWeights = [0.33160152956, 0.31981409892, 0.11276818317, 0.16714596172, 0.06867022663];
        foreach ($criteria as $index => $criterion) {
            $this->assertEqualsWithDelta($expectedWeights[$index], $result['weights'][$criterion->id], 0.000000001);
        }
        $this->assertEqualsWithDelta(0.05897782137, $result['consistency_ratio'], 0.000001);
    }

    public function test_drilldown_api_returns_detailed_breakdown(): void
    {
        $admin = User::where('role', 'admin')->first();
        $tempe = Product::where('code', 'A13')->first();

        $response = $this->actingAs($admin)->getJson("/api/drilldown/{$tempe->id}");

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'product' => ['id', 'code', 'name'],
            'ranking' => ['rank', 'final_score', 'priority_tier', 'narrative'],
            'breakdown',
            'radar_labels',
            'radar_values',
            'monthly_sales',
            'evaluation_period',
        ]);
        $this->assertEquals(1, $response->json('ranking.rank'));
    }

    public function test_saw_calculation_matches_workbook_rankings_and_scores(): void
    {
        $run = CalculationRun::where('is_active_dashboard', true)->firstOrFail();
        $criteria = Criterion::orderBy('id')->get();
        $pairwiseMap = [
            "{$criteria[0]->id}_{$criteria[1]->id}" => 0.5,
            "{$criteria[0]->id}_{$criteria[2]->id}" => 4.0,
            "{$criteria[0]->id}_{$criteria[3]->id}" => 3.0,
            "{$criteria[0]->id}_{$criteria[4]->id}" => 5.0,
            "{$criteria[1]->id}_{$criteria[2]->id}" => 2.0,
            "{$criteria[1]->id}_{$criteria[3]->id}" => 2.0,
            "{$criteria[1]->id}_{$criteria[4]->id}" => 3.0,
            "{$criteria[2]->id}_{$criteria[3]->id}" => 0.5,
            "{$criteria[2]->id}_{$criteria[4]->id}" => 2.0,
            "{$criteria[3]->id}_{$criteria[4]->id}" => 3.0,
        ];
        app(AhpService::class)->saveCalculation($run, $pairwiseMap, $criteria);

        $result = app(SawService::class)->calculate($run);
        $this->assertSame([
            'A13', 'A19', 'A11', 'A24', 'A28', 'A17', 'A23', 'A5', 'A16', 'A20',
            'A12', 'A18', 'A30', 'A1', 'A8', 'A15', 'A22', 'A14', 'A2', 'A4',
            'A29', 'A6', 'A7', 'A21', 'A26', 'A9', 'A25', 'A10', 'A27', 'A3',
        ], array_column($result['rankings'], 'product_code'));
        $topFive = \array_slice($result['rankings'], 0, 5);

        $this->assertEqualsWithDelta(0.855045, $topFive[0]['final_score'], 0.0000001);
        $this->assertEqualsWithDelta(0.783499, $topFive[1]['final_score'], 0.0000001);
        $this->assertEqualsWithDelta(0.748994, $topFive[2]['final_score'], 0.0000001);
    }

    public function test_dynamic_sales_recap_sync_updates_c1_and_saw(): void
    {
        $run = CalculationRun::where('is_active_dashboard', true)->first();
        $rengginang = Product::where('code', 'A4')->first();

        // Increment sales
        $recap = MonthlySalesRecap::where('product_id', $rengginang->id)->where('year', 2026)->where('month', 10)->first();
        $initialUnits = $recap->total_units_sold;
        $recap->update(['total_units_sold' => $initialUnits + 50]);

        $syncService = app(SalesRecapSyncService::class);
        $syncResult = $syncService->syncRecapToAssessments($run);

        $this->assertGreaterThan(0, $syncResult['total_units_aggregated']);
        $this->assertSame(30, $syncResult['saw_results_count']);
        $expectedUnits = MonthlySalesRecap::where('product_id', $rengginang->id)
            ->whereBetween('year', [2026, 2026])
            ->whereIn('month', [9, 10])
            ->sum('total_units_sold');
        $c1Id = Criterion::where('code', 'C1')->value('id');
        $assessment = ProductAssessment::where('calculation_run_id', $run->id)
            ->where('product_id', $rengginang->id)
            ->where('criterion_id', $c1Id)
            ->firstOrFail();
        $this->assertEquals((float) $expectedUnits, (float) $assessment->raw_value);
    }

    public function test_what_if_sensitivity_simulation_endpoint(): void
    {
        $admin = User::where('role', 'admin')->first();
        $run = CalculationRun::where('is_active_dashboard', true)->first();

        $response = $this->actingAs($admin)->postJson('/api/simulate', [
            'run_id' => $run->id,
            'weights' => [
                '1' => 10,
                '2' => 10,
                '3' => 10,
                '4' => 10,
                '5' => 60,
            ],
        ]);

        $response->assertStatus(200);
        $response->assertJsonPath('status', 'success');
        $this->assertCount(30, $response->json('rankings'));
    }

    public function test_rbac_admin_routes_forbidden_for_pemilik_umkm(): void
    {
        $owner = User::where('role', 'pemilik_umkm')->first();

        // Owner trying to access admin-only monthly recap input
        $response = $this->actingAs($owner)->get('/sales-recaps');
        $response->assertStatus(403);

        // Owner can access AHP questionnaire
        $responseAhp = $this->actingAs($owner)->get('/ahp');
        $responseAhp->assertStatus(200);
        $responseAhp->assertSee('Matriks Perbandingan Berpasangan');
        $responseAhp->assertSee('Konsistensi Penilaian');
        $responseAhp->assertSee('Bobot Hasil');
        $responseAhp->assertSee('camilan-jimerto-logo.png');
        $responseAhp->assertSee('Keluar dari akun');
        $responseAhp->assertSee($owner->name);
        $responseAhp->assertSee('Ganti role');
    }
}

