<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\Promo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PromosiFasilitasTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role, string $email): User
    {
        return User::create([
            'name' => ucfirst($role).' Test',
            'email' => $email,
            'password' => Hash::make('password'),
            'role' => $role,
            'is_active' => true,
        ]);
    }

    public function test_halaman_publik_menampilkan_fasilitas_dan_promo_aktif(): void
    {
        $aktif = Facility::create([
            'name' => 'Kolam Uji Aktif',
            'description' => 'Kolam renang bersih untuk pengujian.',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $nonaktif = Facility::create([
            'name' => 'Area Rahasia',
            'description' => 'Tidak boleh tampil di publik.',
            'sort_order' => 2,
            'is_active' => false,
        ]);

        Promo::create([
            'title' => 'Promo Akhir Tahun',
            'description' => 'Potongan spesial rombongan keluarga.',
            'is_active' => true,
        ]);

        $this->get('/fasilitas')
            ->assertOk()
            ->assertSee('Kolam Uji Aktif')
            ->assertSee('Promo Akhir Tahun')
            ->assertDontSee('Area Rahasia');

        $this->get('/fasilitas/'.$aktif->slug)->assertOk()->assertSee('Kolam Uji Aktif');
        $this->get('/fasilitas/'.$nonaktif->slug)->assertNotFound();
    }

    public function test_proteksi_middleware_halaman_admin_promosi(): void
    {
        $this->get('/admin/promosi/fasilitas')->assertRedirect('/masuk');

        $pekerja = $this->createUser('pekerja', 'pekerja@test.local');
        $this->actingAs($pekerja)
            ->get('/admin/promosi/fasilitas')
            ->assertForbidden();

        $admin = $this->createUser('admin', 'admin@test.local');
        $this->actingAs($admin)
            ->get('/admin/promosi/fasilitas')
            ->assertOk();
        $this->actingAs($admin)
            ->get('/admin/promosi/promo')
            ->assertOk();
    }

    public function test_crud_dan_validasi_fasilitas_oleh_admin(): void
    {
        $admin = $this->createUser('admin', 'admin-crud@test.local');

        $this->actingAs($admin)
            ->post('/admin/promosi/fasilitas', ['name' => '', 'description' => ''])
            ->assertSessionHasErrors(['name', 'description']);

        $this->actingAs($admin)
            ->post('/admin/promosi/fasilitas', [
                'name' => 'Gazebo Uji',
                'description' => 'Area santai keluarga.',
                'icon' => 'Gazebo',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.promosi.fasilitas.index'));

        $facility = Facility::where('name', 'Gazebo Uji')->firstOrFail();

        $this->actingAs($admin)
            ->put('/admin/promosi/fasilitas/'.$facility->slug, [
                'name' => 'Gazebo Uji Revisi',
                'description' => 'Area santai sudah diperbarui.',
                'sort_order' => 2,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.promosi.fasilitas.index'));

        $this->assertDatabaseHas('facilities', ['id' => $facility->id, 'name' => 'Gazebo Uji Revisi']);

        $this->actingAs($admin)
            ->delete('/admin/promosi/fasilitas/'.$facility->slug)
            ->assertRedirect(route('admin.promosi.fasilitas.index'));

        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
    }

    public function test_api_publik_dan_admin_fasilitas_promo(): void
    {
        Facility::create([
            'name' => 'Taman Api',
            'description' => 'Taman untuk uji REST API.',
            'is_active' => true,
        ]);

        Promo::create([
            'title' => 'Promo Api',
            'description' => 'Promo untuk uji REST API.',
            'is_active' => true,
        ]);

        $this->getJson('/api/v1/fasilitas')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonFragment(['name' => 'Taman Api']);

        $this->getJson('/api/v1/promo')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonFragment(['title' => 'Promo Api']);

        $this->getJson('/api/v1/admin/fasilitas')->assertUnauthorized();

        $pekerja = $this->createUser('pekerja', 'pekerja-api@test.local');
        Sanctum::actingAs($pekerja);
        $this->getJson('/api/v1/admin/fasilitas')->assertForbidden();

        $admin = $this->createUser('admin', 'admin-api@test.local');
        Sanctum::actingAs($admin);
        $this->getJson('/api/v1/admin/fasilitas')->assertOk()->assertJsonPath('success', true);
        $this->getJson('/api/v1/admin/promo')->assertOk()->assertJsonPath('success', true);
    }
}