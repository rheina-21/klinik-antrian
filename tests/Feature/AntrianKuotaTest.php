<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Poli;
use App\Models\Dokter;
use App\Models\Antrian;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AntrianKuotaTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $dokter;

    protected function setUp(): void
    {
        parent::setUp();

        // Buat user biasa
        $this->user = User::factory()->create([
            'email' => 'testuser@example.com',
            'password' => bcrypt('password'),
            'role' => 'user'
        ]);

        // Buat poli dan dokter
        $poli = Poli::create(['name' => 'Poli Umum']);
        $this->dokter = Dokter::create([
            'name' => 'Dr. Test',
            'poli_id' => $poli->id,
            'schedule_day' => 'Senin',
            'start_time' => '08:00',
            'end_time' => '12:00'
        ]);
    }

    public function test_user_bisa_daftar_antrian(): void
    {
        $this->actingAs($this->user);

        $response = $this->post('/antrians', [
            'dokter_id' => $this->dokter->id,
            'tanggal_kunjungan' => now()->addDays(1)->format('Y-m-d'),
            'keluhan' => 'Keluhan test minimal 10 karakter'
        ]);

        $response->assertRedirect(route('antrians.index'));
        $this->assertDatabaseCount('antrians', 1);
    }

    public function test_user_tidak_bisa_daftar_dua_kali_ke_dokter_yang_sama(): void
    {
        $this->actingAs($this->user);

        // Daftar pertama kali
        $this->post('/antrians', [
            'dokter_id' => $this->dokter->id,
            'tanggal_kunjungan' => now()->addDays(1)->format('Y-m-d'),
            'keluhan' => 'Keluhan pertama minimal 10 karakter'
        ]);

        // Coba daftar kedua kali ke dokter yang sama di tanggal yang sama
        $response = $this->post('/antrians', [
            'dokter_id' => $this->dokter->id,
            'tanggal_kunjungan' => now()->addDays(1)->format('Y-m-d'),
            'keluhan' => 'Keluhan kedua minimal 10 karakter'
        ]);

        $response->assertSessionHasErrors(['dokter_id']);
        $this->assertDatabaseCount('antrians', 1);
    }

    public function test_tidak_bisa_daftar_jika_kuota_20_penuh(): void
    {
        $this->actingAs($this->user);

        // Buat 20 antrian untuk dokter di tanggal yang sama (dengan user berbeda)
        for ($i = 1; $i <= 20; $i++) {
            $user = User::factory()->create(['role' => 'user']);
            
            Antrian::create([
                'user_id' => $user->id,
                'dokter_id' => $this->dokter->id,
                'tanggal_kunjungan' => now()->addDays(1)->format('Y-m-d'),
                'keluhan' => 'Keluhan pasien ' . $i . ' minimal 10 karakter panjang',
                'nomor_antrian' => $i,
                'status' => 'WAITING'
            ]);
        }

        // Coba daftar yang ke-21
        $response = $this->post('/antrians', [
            'dokter_id' => $this->dokter->id,
            'tanggal_kunjungan' => now()->addDays(1)->format('Y-m-d'),
            'keluhan' => 'Keluhan ke 21 minimal 10 karakter'
        ]);

        $response->assertSessionHasErrors(['dokter_id']);
        $this->assertDatabaseCount('antrians', 20);
    }

    public function test_nomor_antrian_otomatis_bertambah(): void
    {
        $this->actingAs($this->user);

        // Buat 5 antrian terlebih dahulu
        for ($i = 1; $i <= 5; $i++) {
            $user = User::factory()->create(['role' => 'user']);
            
            Antrian::create([
                'user_id' => $user->id,
                'dokter_id' => $this->dokter->id,
                'tanggal_kunjungan' => now()->addDays(1)->format('Y-m-d'),
                'keluhan' => 'Keluhan pasien ' . $i,
                'nomor_antrian' => $i,
                'status' => 'WAITING'
            ]);
        }

        // User sekarang mendaftar
        $this->post('/antrians', [
            'dokter_id' => $this->dokter->id,
            'tanggal_kunjungan' => now()->addDays(1)->format('Y-m-d'),
            'keluhan' => 'Keluhan saya minimal 10 karakter panjang'
        ]);

        // Harusnya mendapat nomor antrian 6
        $this->assertDatabaseHas('antrians', [
            'user_id' => $this->user->id,
            'nomor_antrian' => 6
        ]);
    }
}
