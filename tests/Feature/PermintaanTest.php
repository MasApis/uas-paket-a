<?php

namespace Tests\Feature;

use App\Models\Permintaan;
use App\Models\Ruang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermintaanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function pengguna(string $name): User
    {
        return User::where('name', $name)->firstOrFail();
    }

    public function test_pemohon_membuat_permintaan_dan_hanya_melihat_miliknya(): void
    {
        $pemohon1 = $this->pengguna('pemohon_1');
        $ruang = Ruang::where('kode', 'RG02')->firstOrFail();

        $response = $this->actingAs($pemohon1)->post('/permintaan', [
            'ruang_id' => $ruang->id,
            'catatan' => 'Rapat kelompok riset',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('permintaans', [
            'kode' => 'RS03',
            'user_id' => $pemohon1->id,
            'ruang_id' => $ruang->id,
            'catatan' => 'Rapat kelompok riset',
            'status' => Permintaan::STATUS_MENUNGGU,
        ]);

        $halaman = $this->actingAs($pemohon1)->get('/permintaan');
        $halaman->assertOk();
        $halaman->assertSee('Rapat kelompok riset');
        $halaman->assertSee('Ruang Seminar');
        $halaman->assertSee('RS01');
        $halaman->assertSee('RS03');
        $halaman->assertDontSee('RS02');
        $halaman->assertDontSee('Seminar proposal');
    }

    public function test_pemilik_dan_status_awal_ditetapkan_server(): void
    {
        $pemohon1 = $this->pengguna('pemohon_1');
        $pemohon2 = $this->pengguna('pemohon_2');
        $ruang = Ruang::where('kode', 'RG02')->firstOrFail();

        $this->actingAs($pemohon1)->post('/permintaan', [
            'ruang_id' => $ruang->id,
            'catatan' => 'Rapat kelompok riset',
            'user_id' => $pemohon2->id,
            'status' => Permintaan::STATUS_DISETUJUI,
        ])->assertRedirect();

        $this->assertDatabaseHas('permintaans', [
            'kode' => 'RS03',
            'user_id' => $pemohon1->id,
            'status' => Permintaan::STATUS_MENUNGGU,
        ]);
        $this->assertDatabaseMissing('permintaans', [
            'kode' => 'RS03',
            'user_id' => $pemohon2->id,
        ]);
    }

    public function test_admin_memutuskan_permintaan_dan_catatan_tersimpan(): void
    {
        $admin = $this->pengguna('admin');
        $rs01 = Permintaan::where('kode', 'RS01')->firstOrFail();
        $rs02 = Permintaan::where('kode', 'RS02')->firstOrFail();

        $this->actingAs($admin)->post("/permintaan/{$rs01->id}/putuskan", [
            'status' => Permintaan::STATUS_DISETUJUI,
            'catatan_admin' => 'Disetujui untuk praktikum',
        ])->assertRedirect();

        $this->actingAs($admin)->post("/permintaan/{$rs02->id}/putuskan", [
            'status' => Permintaan::STATUS_DITOLAK,
            'catatan_admin' => 'Bentrok jadwal seminar',
        ])->assertRedirect();

        $this->assertDatabaseHas('permintaans', [
            'id' => $rs01->id,
            'status' => Permintaan::STATUS_DISETUJUI,
            'catatan_admin' => 'Disetujui untuk praktikum',
        ]);
        $this->assertDatabaseHas('permintaans', [
            'id' => $rs02->id,
            'status' => Permintaan::STATUS_DITOLAK,
            'catatan_admin' => 'Bentrok jadwal seminar',
        ]);

        $dasbor = $this->actingAs($admin)->get('/permintaan');
        $dasbor->assertSee('pemohon_1');
        $dasbor->assertSee('pemohon_2');
        $dasbor->assertSee('Disetujui untuk praktikum');
        $dasbor->assertSee('Bentrok jadwal seminar');

        $pemohon1 = $this->pengguna('pemohon_1');
        $this->actingAs($pemohon1)->get("/permintaan/{$rs01->id}")
            ->assertOk()
            ->assertSee('Disetujui untuk praktikum');
    }

    public function test_pemohon_tidak_bisa_membuka_detail_permintaan_orang_lain(): void
    {
        $pemohon1 = $this->pengguna('pemohon_1');
        $rs02 = Permintaan::where('kode', 'RS02')->firstOrFail();

        $this->actingAs($pemohon1)->get("/permintaan/{$rs02->id}")
            ->assertForbidden()
            ->assertDontSee('Seminar proposal');
    }

    public function test_pemohon_tidak_bisa_mengirim_aksi_persetujuan(): void
    {
        $pemohon1 = $this->pengguna('pemohon_1');
        $rs01 = Permintaan::where('kode', 'RS01')->firstOrFail();

        $this->actingAs($pemohon1)->post("/permintaan/{$rs01->id}/putuskan", [
            'status' => Permintaan::STATUS_DISETUJUI,
            'catatan_admin' => 'Percobaan persetujuan',
        ])->assertForbidden();

        $this->assertDatabaseHas('permintaans', [
            'id' => $rs01->id,
            'status' => Permintaan::STATUS_MENUNGGU,
            'catatan_admin' => null,
        ]);
    }

    public function test_validasi_ruang_dan_catatan_menolak_input_tidak_valid(): void
    {
        $pemohon1 = $this->pengguna('pemohon_1');

        $this->actingAs($pemohon1)->post('/permintaan', [
            'ruang_id' => 99999,
            'catatan' => '',
        ])->assertSessionHasErrors(['ruang_id', 'catatan']);

        $ruang = Ruang::where('kode', 'RG02')->firstOrFail();
        $this->actingAs($pemohon1)->post('/permintaan', [
            'ruang_id' => $ruang->id,
            'catatan' => str_repeat('a', 201),
        ])->assertSessionHasErrors('catatan');

        $this->assertDatabaseCount('permintaans', 2);
    }

    public function test_pembatalan_milik_sendiri_dan_status_final_tidak_bisa_diproses_ulang(): void
    {
        $pemohon1 = $this->pengguna('pemohon_1');
        $pemohon2 = $this->pengguna('pemohon_2');
        $admin = $this->pengguna('admin');
        $ruang = Ruang::where('kode', 'RG02')->firstOrFail();

        $this->actingAs($pemohon1)->post('/permintaan', [
            'ruang_id' => $ruang->id,
            'catatan' => 'Rapat kelompok riset',
        ]);
        $baru = Permintaan::where('kode', 'RS03')->firstOrFail();

        $rs02 = Permintaan::where('kode', 'RS02')->firstOrFail();
        $this->actingAs($pemohon1)->delete("/permintaan/{$rs02->id}")->assertForbidden();
        $this->assertDatabaseHas('permintaans', ['id' => $rs02->id]);

        $this->actingAs($pemohon1)->delete("/permintaan/{$baru->id}")->assertRedirect('/permintaan');
        $this->assertDatabaseMissing('permintaans', ['id' => $baru->id]);

        $rs01 = Permintaan::where('kode', 'RS01')->firstOrFail();
        $this->actingAs($admin)->post("/permintaan/{$rs01->id}/putuskan", [
            'status' => Permintaan::STATUS_DISETUJUI,
            'catatan_admin' => 'Disetujui untuk praktikum',
        ])->assertRedirect();

        $this->actingAs($admin)->post("/permintaan/{$rs01->id}/putuskan", [
            'status' => Permintaan::STATUS_DITOLAK,
            'catatan_admin' => 'Coba putuskan ulang',
        ])->assertForbidden();

        $this->actingAs($pemohon1)->delete("/permintaan/{$rs01->id}")->assertForbidden();

        $this->assertDatabaseHas('permintaans', [
            'id' => $rs01->id,
            'status' => Permintaan::STATUS_DISETUJUI,
            'catatan_admin' => 'Disetujui untuk praktikum',
        ]);
    }

    public function test_catatan_berisi_tag_html_ditampilkan_sebagai_teks_aman(): void
    {
        $pemohon1 = $this->pengguna('pemohon_1');
        $ruang = Ruang::where('kode', 'RG01')->firstOrFail();
        $catatan = '<script>alert("xss")</script>';

        $this->actingAs($pemohon1)->post('/permintaan', [
            'ruang_id' => $ruang->id,
            'catatan' => $catatan,
        ]);
        $baru = Permintaan::where('kode', 'RS03')->firstOrFail();

        $halaman = $this->actingAs($pemohon1)->get("/permintaan/{$baru->id}");
        $halaman->assertOk();
        $halaman->assertSee(e($catatan), false);
        $halaman->assertDontSee($catatan, false);
    }

    public function test_form_memuat_token_csrf_dan_halaman_terlindungi(): void
    {
        $this->get('/permintaan')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('name="_token"', false);

        $pemohon1 = $this->pengguna('pemohon_1');
        $this->actingAs($pemohon1)->get('/permintaan/create')
            ->assertOk()
            ->assertSee('name="_token"', false);
    }
}
