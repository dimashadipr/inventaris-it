<?php

namespace Tests\Feature;

use App\Models\Perangkat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerangkatTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_utama_mengarah_ke_daftar_perangkat(): void
    {
        $this->get('/')->assertRedirect('/perangkat');
    }

    public function test_daftar_perangkat_tampil(): void
    {
        Perangkat::create([
            'kode' => 'IT-TS-001',
            'nama' => 'PC Uji',
            'kategori' => 'komputer',
            'kondisi' => 'baik',
        ]);

        $this->get('/perangkat')
            ->assertOk()
            ->assertSee('Daftar Perangkat')
            ->assertSee('PC Uji');
    }

    public function test_perangkat_bisa_dibuat(): void
    {
        $response = $this->post('/perangkat', [
            'kode' => 'IT-TS-002',
            'nama' => 'Laptop Uji',
            'kategori' => 'laptop',
            'kondisi' => 'baik',
            'harga' => 5000000,
        ]);

        $perangkat = Perangkat::where('kode', 'IT-TS-002')->firstOrFail();

        $response->assertRedirect(route('perangkat.show', $perangkat));
        $this->assertDatabaseHas('perangkats', ['kode' => 'IT-TS-002', 'nama' => 'Laptop Uji']);
    }

    public function test_kode_inventaris_harus_unik(): void
    {
        Perangkat::create([
            'kode' => 'IT-TS-003',
            'nama' => 'PC Lama',
            'kategori' => 'komputer',
            'kondisi' => 'baik',
        ]);

        $this->post('/perangkat', [
            'kode' => 'IT-TS-003',
            'nama' => 'PC Baru',
            'kategori' => 'komputer',
            'kondisi' => 'baik',
        ])->assertSessionHasErrors('kode');

        $this->assertSame(1, Perangkat::where('kode', 'IT-TS-003')->count());
    }

    public function test_perangkat_bisa_diubah(): void
    {
        $perangkat = Perangkat::create([
            'kode' => 'IT-TS-004',
            'nama' => 'Printer Uji',
            'kategori' => 'printer',
            'kondisi' => 'baik',
        ]);

        $this->put("/perangkat/{$perangkat->id}", [
            'kode' => 'IT-TS-004',
            'nama' => 'Printer Uji Revisi',
            'kategori' => 'printer',
            'kondisi' => 'rusak_ringan',
        ])->assertRedirect(route('perangkat.show', $perangkat));

        $this->assertDatabaseHas('perangkats', [
            'id' => $perangkat->id,
            'nama' => 'Printer Uji Revisi',
            'kondisi' => 'rusak_ringan',
        ]);
    }

    public function test_perangkat_bisa_dihapus(): void
    {
        $perangkat = Perangkat::create([
            'kode' => 'IT-TS-005',
            'nama' => 'Scanner Uji',
            'kategori' => 'printer',
            'kondisi' => 'baik',
        ]);

        $this->delete("/perangkat/{$perangkat->id}")
            ->assertRedirect(route('perangkat.index'));

        $this->assertDatabaseMissing('perangkats', ['id' => $perangkat->id]);
    }

    public function test_pencarian_dan_filter_kondisi(): void
    {
        Perangkat::create(['kode' => 'IT-TS-006', 'nama' => 'Router Uji', 'kategori' => 'jaringan', 'kondisi' => 'baik']);
        Perangkat::create(['kode' => 'IT-TS-007', 'nama' => 'Switch Uji', 'kategori' => 'jaringan', 'kondisi' => 'rusak_berat']);

        $this->get('/perangkat?q=Router')
            ->assertOk()
            ->assertSee('Router Uji')
            ->assertDontSee('Switch Uji');

        $this->get('/perangkat?kondisi=rusak_berat')
            ->assertOk()
            ->assertSee('Switch Uji')
            ->assertDontSee('Router Uji');
    }
}
