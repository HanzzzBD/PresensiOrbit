<?php

namespace Tests\Feature;

use App\Models\Location;
use App\Models\Presensi;
use App\Models\PresensiStatus;
use App\Models\siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PresensiControllerTest extends TestCase
{
    use RefreshDatabase;

    protected siswa $siswa;
    protected string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->siswa = siswa::factory()->create([
            'password' => 'password',
        ]);

        $this->token = $this->siswa->createApiToken('tests', ['siswa'], now()->addDay());

        PresensiStatus::query()->firstOrFail()->update(['status' => true]);
        Location::factory()->create([
            'latitude' => -6.200000,
            'longitude' => 106.816666,
            'radius_meter' => 100,
        ]);
    }

    public function test_student_can_login_through_api(): void
    {
        $response = $this->postJson('/api/siswa/login', [
            'email' => $this->siswa->email,
            'password' => 'password',
            'device_name' => 'phpunit',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'token',
                    'token_type',
                    'user' => ['email', 'nama_lengkap'],
                ],
            ]);
    }

    public function test_student_registration_is_disabled_on_public_api(): void
    {
        $response = $this->postJson('/api/siswa/register', [
            'email' => 'baru@example.com',
            'nama_lengkap' => 'Siswa Baru',
            'kelas' => 'XI RPL',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertStatus(403)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Pendaftaran siswa hanya bisa dilakukan oleh admin.');
    }

    public function test_authenticated_student_can_get_presensi_status(): void
    {
        $response = $this->withHeaders($this->authHeaders())
            ->getJson('/api/siswa/presensi/status');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.is_open', true)
            ->assertJsonPath('data.location.radius_meter', 100);
    }

    public function test_authenticated_student_can_submit_presensi(): void
    {
        $response = $this->withHeaders($this->authHeaders())
            ->postJson('/api/siswa/presensi', [
                'latitude' => -6.200000,
                'longitude' => 106.816666,
            ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.attendance.status', 'hadir');

        $this->assertTrue(
            Presensi::query()
                ->where('email', $this->siswa->email)
                ->whereDate('date', now()->toDateString())
                ->where('status', 'hadir')
                ->exists()
        );
    }

    public function test_submit_presensi_requires_token(): void
    {
        $response = $this->postJson('/api/siswa/presensi', [
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);

        $response->assertStatus(401)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Unauthenticated.');
    }

    public function test_submit_presensi_rejects_duplicate_attendance(): void
    {
        Presensi::query()->create([
            'email' => $this->siswa->email,
            'date' => now()->toDateString(),
            'kelas' => $this->siswa->kelas,
            'time' => now()->toTimeString(),
            'latitude' => -6.200000,
            'longitude' => 106.816666,
            'status' => 'hadir',
        ]);

        $response = $this->withHeaders($this->authHeaders())
            ->postJson('/api/siswa/presensi', [
                'latitude' => -6.200000,
                'longitude' => 106.816666,
            ]);

        $response->assertStatus(409)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Anda sudah melakukan presensi hari ini.');
    }

    private function authHeaders(): array
    {
        return [
            'Authorization' => 'Bearer '.$this->token,
        ];
    }
}
