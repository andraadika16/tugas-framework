<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Services\LinearRegressionService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LinearRegressionServiceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test mathematical accuracy of Linear Regression Least Squares formula.
     */
    public function test_linear_regression_calculation(): void
    {
        $this->seed(DatabaseSeeder::class);

        $product = Product::first();
        $service = new LinearRegressionService();

        $result = $service->predict($product, 8);

        // Pastikan struktur output lengkap
        $this->assertArrayHasKey('coefficients', $result);
        $this->assertArrayHasKey('metrics', $result);
        $this->assertArrayHasKey('future_prediction', $result);
        $this->assertArrayHasKey('decision', $result);

        // Pastikan formula terisi format Y = a + bX
        $this->assertStringContainsString('Ŷ =', $result['coefficients']['formula']);

        // Akurasi R2 di atas 0.70 (tren kuat)
        $this->assertGreaterThanOrEqual(0.70, $result['metrics']['r2']);

        // Nilai prediksi masa depan harus bilangan positif
        $this->assertGreaterThan(0, $result['future_prediction']['predicted_quantity']);
    }
}
