<?php

namespace Tests\Feature;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KunjunganTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_gets_a_simple_home_and_user_navigation_on_all_pages(): void
    {
        $user = User::factory()->create([
            'name' => 'Budi Santoso',
            'role' => 'user',
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Halo, Budi Santoso!')
            ->assertSee('Catat Kunjungan')
            ->assertSee('user-navigation')
            ->assertDontSee('chartKunjunganHarian')
            ->assertDontSee('<aside class="sidebar"', false);

        foreach (['kunjungan.index', 'kunjungan.create', 'siswa.index', 'obat.index'] as $route) {
            $this->actingAs($user)
                ->get(route($route))
                ->assertOk()
                ->assertSee('user-navigation')
                ->assertDontSee('<aside class="sidebar"', false);
        }
    }

    public function test_visit_form_accepts_a_typed_registered_student_name(): void
    {
        $user = User::factory()->create();
        $siswa = Siswa::create([
            'nama' => 'Budi Santoso',
            'kelas' => 'XI PPLG 1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '081234567890',
        ]);
        $obat = Obat::create([
            'nama_obat' => 'Paracetamol',
            'kategori' => 'Obat Demam',
            'jumlah_stok' => 10,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-12-31',
        ]);

        $this->actingAs($user)
            ->get(route('kunjungan.create'))
            ->assertOk()
            ->assertSee('name="siswa_nama"', false)
            ->assertSee('<datalist id="daftar-siswa">', false)
            ->assertSee('Budi Santoso');

        $this->actingAs($user)
            ->post(route('kunjungan.store'), [
                'siswa_nama' => 'Budi Santoso',
                'obat_id' => $obat->id,
                'tanggal_kunjungan' => '2026-11-30',
                'keluhan' => 'Demam',
                'jumlah_obat' => 2,
            ])
            ->assertRedirect(route('kunjungan.index'));

        $this->assertDatabaseHas('kunjungan', [
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
        ]);
        $this->assertSame(8, $obat->fresh()->jumlah_stok);
    }

    public function test_visit_rejects_an_unregistered_or_ambiguous_student_name(): void
    {
        $user = User::factory()->create();
        $obat = Obat::create([
            'nama_obat' => 'Paracetamol',
            'kategori' => 'Obat Demam',
            'jumlah_stok' => 10,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-12-31',
        ]);
        Siswa::create([
            'nama' => 'Budi Santoso',
            'kelas' => 'XI PPLG 1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '081234567890',
        ]);

        $payload = [
            'siswa_nama' => 'Nama Tidak Terdaftar',
            'obat_id' => $obat->id,
            'tanggal_kunjungan' => '2026-11-30',
            'keluhan' => 'Demam',
            'jumlah_obat' => 2,
        ];

        $this->actingAs($user)
            ->from(route('kunjungan.create'))
            ->post(route('kunjungan.store'), $payload)
            ->assertRedirect(route('kunjungan.create'))
            ->assertSessionHasErrors('siswa_nama');

        Siswa::create([
            'nama' => 'Budi Santoso',
            'kelas' => 'XI PPLG 2',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '081234567891',
        ]);
        $payload['siswa_nama'] = 'Budi Santoso';

        $this->actingAs($user)
            ->from(route('kunjungan.create'))
            ->post(route('kunjungan.store'), $payload)
            ->assertRedirect(route('kunjungan.create'))
            ->assertSessionHasErrors('siswa_nama');

        $this->assertSame(10, $obat->fresh()->jumlah_stok);
        $this->assertSame(0, Kunjungan::count());
    }

    public function test_deleted_obat_remains_visible_in_kunjungan_history(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $siswa = Siswa::create([
            'nama' => 'Ahmad Fauzan',
            'kelas' => 'XI PPLG 1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '081234567801',
        ]);
        $obat = Obat::create([
            'nama_obat' => 'Paracetamol',
            'kategori' => 'Obat Demam',
            'jumlah_stok' => 20,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-12-31',
        ]);
        $kunjungan = Kunjungan::create([
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'tanggal_kunjungan' => '2026-11-30',
            'keluhan' => 'Demam tinggi',
            'jumlah_obat' => 2,
        ]);

        $this->actingAs($admin)
            ->delete(route('obat.destroy', $obat))
            ->assertRedirect(route('obat.index'));

        $this->assertSoftDeleted('obat', ['id' => $obat->id]);

        $this->actingAs($admin)
            ->get(route('obat.index'))
            ->assertOk()
            ->assertDontSee('Paracetamol');

        $this->actingAs($admin)
            ->get(route('kunjungan.index'))
            ->assertOk()
            ->assertSee('Paracetamol');

        $this->actingAs($admin)
            ->get(route('kunjungan.show', $kunjungan))
            ->assertOk()
            ->assertSee('Paracetamol');
    }
}
