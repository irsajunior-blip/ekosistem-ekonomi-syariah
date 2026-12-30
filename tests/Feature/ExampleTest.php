<?php
namespace Tests\Feature;
use Tests\TestCase;
class ExampleTest extends TestCase
{
    public function test_beranda_bisa_diakses(): void
    {
        $this->get('/')->assertStatus(200);
    }
    public function test_kalkulator_zakat_menghitung(): void
    {
        $this->post('/kalkulator-zakat', [
            'jenis' => 'mal', 'harga_emas' => 1400000, 'harta' => 200000000, 'utang' => 0,
        ])->assertStatus(200)->assertSee('5.000.000');
    }
}
