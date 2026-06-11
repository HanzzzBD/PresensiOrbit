<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Location;
use App\Models\PresensiStatus;
use App\Models\siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login_through_api(): void
    {
        $admin = Admin::factory()->create([
            'username' => 'admin-orbit',
            'password' => 'password',
        ]);

        $response = $this->postJson('/api/admin/login', [
            'username' => 'admin-orbit',
            'password' => 'password',
            'device_name' => 'phpunit',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.username', $admin->username);
    }

    public function test_admin_can_create_student_via_register_endpoint(): void
    {
        $admin = Admin::factory()->create();
        $token = $admin->createApiToken('tests', ['admin'], now()->addDay());

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/admin/register', [
                'email' => 'siswa.baru@example.com',
                'nama_lengkap' => 'Siswa Baru',
                'kelas' => 'XI RPL',
                'divisi' => 'RPL',
                'gender' => 'L',
                'password' => 'password',
                'password_confirmation' => 'password',
            ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.student.email', 'siswa.baru@example.com');

        $this->assertTrue(
            siswa::query()->where('email', 'siswa.baru@example.com')->exists()
        );
    }

    public function test_authenticated_admin_can_open_dashboard_api(): void
    {
        $admin = Admin::factory()->create();
        $token = $admin->createApiToken('tests', ['admin'], now()->addDay());

        PresensiStatus::factory()->create(['status' => false]);
        Location::factory()->create();

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/admin/dashboard');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'status' => ['is_open'],
                    'location' => ['name', 'radius_meter'],
                    'summary' => ['total_siswa', 'today_attendance'],
                ],
            ]);
    }
}
