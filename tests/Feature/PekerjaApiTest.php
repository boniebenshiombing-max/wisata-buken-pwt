<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PekerjaApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $admin = User::factory()->create([
        'role' => User::ROLE_ADMIN,
        'is_active' => true,
        ]);
        Sanctum::actingAs($admin);
    }

    public function test_admin_dapat_melihat_daftar_pekerja(): void
    {
        User::factory()->create([
            'role' => User::ROLE_PEKERJA,
        ]);

        $response = $this->getJson('/api/v1/admin/pekerja');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'nama',
                        'email',
                        'role',
                        'status',
                    ],
                ],
            ]);
    }

    public function test_admin_dapat_menambahkan_pekerja(): void
    {
        $response = $this->postJson('/api/v1/admin/pekerja', [
            'name' => 'Andi Pratama',
            'email' => 'andi@test.com',
            'phone' => '081234567890',
            'address' => 'Banyumas',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.nama', 'Andi Pratama');

        $this->assertDatabaseHas('users', [
            'email' => 'andi@test.com',
            'role' => User::ROLE_PEKERJA,
        ]);
    }
    public function test_admin_dapat_melihat_detail_pekerja(): void
{
    $pekerja = User::factory()->create([
        'role' => User::ROLE_PEKERJA,
        'is_active' => true,
    ]);

    $response = $this->getJson('/api/v1/admin/pekerja/' . $pekerja->id);

    $response->assertOk()
        ->assertJsonPath('data.nama', $pekerja->name)
        ->assertJsonPath('data.role', User::ROLE_PEKERJA);
    }
    public function test_admin_dapat_mengubah_data_pekerja(): void
{
    $pekerja = User::factory()->create([
        'role' => User::ROLE_PEKERJA,
        'is_active' => true,
    ]);

    $response = $this->putJson('/api/v1/admin/pekerja/' . $pekerja->id, [
        'name' => 'Andi Pratama Update',
        'phone' => '081299999999',
        'address' => 'Purwokerto',
    ]);

    $response->assertOk()
        ->assertJsonPath('data.nama', 'Andi Pratama Update');

    $this->assertDatabaseHas('users', [
        'id' => $pekerja->id,
        'name' => 'Andi Pratama Update',
        'phone' => '081299999999',
    ]);
}
public function test_admin_dapat_menghapus_pekerja(): void
{
    $pekerja = User::factory()->create([
        'role' => User::ROLE_PEKERJA,
        'is_active' => true,
    ]);

    $response = $this->deleteJson('/api/v1/admin/pekerja/' . $pekerja->id);

    $response->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Akun pekerja berhasil dihapus.',
        ]);

    $this->assertDatabaseMissing('users', [
        'id' => $pekerja->id,
    ]);
}
public function test_pengguna_tanpa_token_tidak_dapat_mengakses_daftar_pekerja(): void
{
    auth()->forgetGuards();

    $response = $this->getJson('/api/v1/admin/pekerja');

    $response->assertUnauthorized();
}
}
