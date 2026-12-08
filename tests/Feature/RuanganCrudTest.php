<?php

namespace Tests\Feature;

use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RuanganCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_siswa_cannot_access_ruangan_page(): void
    {
        $siswa = User::factory()->create(['role' => 'Siswa']);

        $this->actingAs($siswa)
            ->get(route('ruangan.index'))
            ->assertStatus(403);
    }

    public function test_pembina_and_admin_can_view_search_and_sort_ruangan(): void
    {
        $pembina = User::factory()->create(['role' => 'Pembina']);
        Ruangan::create(['nama_ruangan' => 'Studio Musik', 'kode_ruangan' => 'MUS-01', 'lokasi' => 'Gedung Seni']);
        Ruangan::create(['nama_ruangan' => 'Aula Utama', 'kode_ruangan' => 'AUL-01', 'lokasi' => 'Lantai 1']);

        $this->actingAs($pembina)
            ->get(route('ruangan.index', ['sort' => 'asc']))
            ->assertStatus(200)
            ->assertSeeInOrder(['Aula Utama', 'Studio Musik']);

        $this->actingAs($pembina)
            ->get(route('ruangan.index', ['sort' => 'desc']))
            ->assertStatus(200)
            ->assertSeeInOrder(['Studio Musik', 'Aula Utama']);

        $this->actingAs($pembina)
            ->get(route('ruangan.index', ['search' => 'MUS-01']))
            ->assertStatus(200)
            ->assertSee('Studio Musik')
            ->assertDontSee('Aula Utama');
    }

    public function test_pembina_can_create_update_and_delete_ruangan(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);

        $this->actingAs($admin)
            ->post(route('ruangan.store'), [
                'nama_ruangan' => 'Lab Robotik',
                'kode_ruangan' => 'ROB-01',
                'lokasi' => 'Gedung Kejuruan Lantai 3',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('ruangan', [
            'nama_ruangan' => 'Lab Robotik',
            'kode_ruangan' => 'ROB-01',
        ]);

        $ruangan = Ruangan::where('nama_ruangan', 'Lab Robotik')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('ruangan.update', $ruangan->id), [
                'nama_ruangan' => 'Lab Robotik & IoT',
                'kode_ruangan' => 'ROB-02',
                'lokasi' => 'Gedung Kejuruan Lantai 4',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('ruangan', [
            'id' => $ruangan->id,
            'nama_ruangan' => 'Lab Robotik & IoT',
            'kode_ruangan' => 'ROB-02',
        ]);

        $this->actingAs($admin)
            ->delete(route('ruangan.destroy', $ruangan->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('ruangan', ['id' => $ruangan->id]);
    }

    public function test_ruangan_requires_unique_nama_ruangan(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        Ruangan::create(['nama_ruangan' => 'GOR Sekolah', 'kode_ruangan' => 'GOR-01']);

        $this->actingAs($admin)
            ->post(route('ruangan.store'), [
                'nama_ruangan' => 'GOR Sekolah',
                'kode_ruangan' => 'GOR-02',
            ])
            ->assertSessionHasErrors('nama_ruangan');
    }
}
