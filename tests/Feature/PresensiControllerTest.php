<?php

namespace Tests\Feature;

use App\Models\Presensi;
use App\Models\PresensiStatus;
use App\Models\Location;
use App\Models\siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PresensiControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Create a test siswa user
        $this->siswa = siswa::factory()->create();

        // Create default PresensiStatus as open
        PresensiStatus::factory()->create(['status' => true]);

        // Create a Location with radius 100 meters
        Location::factory()->create([
            'latitude' => -6.200000,
            'longitude' => 106.816666,
            'radius_meter' => 100,
        ]);
    }

    public function test_submit_presensi_success()
    {
        $this->actingAs($this->siswa, 'siswa');

        $response = $this->postJson('/submit-presensi', [
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('presensi', [
            'email' => $this->siswa->email,
            'date' => now()->toDateString(),
        ]);
    }

    public function test_submit_presensi_already_attended()
    {
        $this->actingAs($this->siswa, 'siswa');

        // Create existing attendance for today
        Presensi::create([
            'email' => $this->siswa->email,
            'date' => now()->toDateString(),
            'kelas' => $this->siswa->kelas,
            'time' => now()->toTimeString(),
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);

        $response = $this->postJson('/submit-presensi', [
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);

        $response->assertStatus(200)
            ->assertJson(['success' => false, 'message' => 'Anda sudah melakukan presensi hari ini']);
    }

    public function test_submit_presensi_outside_radius()
    {
        $this->actingAs($this->siswa, 'siswa');

        $response = $this->postJson('/submit-presensi', [
            'latitude' => -6.300000, // outside radius
            'longitude' => 106.900000,
        ]);

        $response->assertStatus(200)
            ->assertJson(['success' => false, 'message' => 'Anda berada di luar area presensi']);
    }

    public function test_submit_presensi_closed()
    {
        $this->actingAs($this->siswa, 'siswa');

        // Close attendance
        PresensiStatus::first()->update(['status' => false]);

        $response = $this->postJson('/submit-presensi', [
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);

        $response->assertStatus(200)
            ->assertJson(['success' => false, 'message' => 'Presensi belum dibuka oleh admin']);
    }

    public function test_submit_presensi_validation_error()
    {
        $this->actingAs($this->siswa, 'siswa');

        $response = $this->postJson('/submit-presensi', [
            'latitude' => 'invalid',
            'longitude' => 'invalid',
        ]);

        $response->assertStatus(422);
    }
}
