<?php

namespace Tests\Feature;

use App\Models\CalculationRun;
use App\Models\MonthlySalesRecap;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CsvImportTest extends TestCase
{
    public function test_can_download_csv_template()
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->get(route('sales-recaps.template', ['year' => 2026, 'month' => 10]));

        $response->assertStatus(200);
        $response->assertHeader('content-disposition', 'attachment; filename=template_rekap_penjualan_jimerto_2026_10.csv');
        
        $content = $response->streamedContent();
        $this->assertStringContainsString('kode_produk,nama_produk,tahun,bulan,total_unit_terjual', $content);
        $this->assertStringContainsString('A1,Rambak', $content);
        $this->assertStringContainsString('A30,Keciput', $content);
    }

    public function test_can_import_csv_and_sync_dashboard()
    {
        $admin = User::where('role', 'admin')->first();
        $activeRun = CalculationRun::where('is_active_dashboard', true)->first();

        // Sample CSV content
        $csvContent = "kode_produk,nama_produk,tahun,bulan,total_unit_terjual,total_omzet_rupiah,catatan\n" .
            "A1,Rambak,2026,10,250,5000000,Import testing A1\n" .
            "A2,Blinjo,2026,10,180,4500000,Import testing A2\n";

        $file = UploadedFile::fake()->createWithContent('rekap_test.csv', $csvContent);

        $response = $this->actingAs($admin)->post(route('sales-recaps.import'), [
            'csv_file' => $file,
            'sync_dashboard' => 1,
            'target_year' => 2026,
            'target_month' => 10,
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('monthly_sales_recaps', [
            'year' => 2026,
            'month' => 10,
            'total_units_sold' => 250,
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'event_type' => 'csv_import',
            'description' => 'Berhasil mengimpor 2 baris rekap penjualan.',
            'user_id' => $admin->id,
        ]);
    }

    public function test_can_import_csv_with_manual_column_mapping()
    {
        $admin = User::where('role', 'admin')->first();
        $product = Product::where('code', 'A3')->first();
        $csvContent = "\"ID, kode, produk, unik, satu, dua, tiga\";Periode Tahun;Periode Bulan;Volume;Omzet;Keterangan\n" .
            "A3;2025;11;345;1200000;Pemetaan manual\n";

        $file = UploadedFile::fake()->createWithContent('rekap_mapping.csv', $csvContent);

        $response = $this->actingAs($admin)->post(route('sales-recaps.import'), [
            'csv_file' => $file,
            'target_year' => 2026,
            'target_month' => 10,
            'column_map' => [
                'code' => 0,
                'name' => '',
                'year' => 1,
                'month' => 2,
                'units' => 3,
                'revenue' => 4,
                'notes' => 5,
            ],
        ]);

        $response->assertRedirect(route('sales-recaps.index', ['year' => 2026, 'month' => 10]));
        $this->assertDatabaseHas('monthly_sales_recaps', [
            'product_id' => $product->id,
            'year' => 2025,
            'month' => 11,
            'total_units_sold' => 345,
            'total_revenue' => 1200000,
            'notes' => 'Pemetaan manual',
        ]);
    }

    public function test_sales_recap_page_renders_csv_preview_and_mapping_wizard()
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->get(route('sales-recaps.index', ['import' => 1]));

        $response->assertOk()
            ->assertSee('Pemetaan kolom')
            ->assertSee('Pratinjau')
            ->assertSee('Langkah 3: Konfirmasi');
    }
}
