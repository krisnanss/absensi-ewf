<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Division;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AttendancePhotoAccessTest extends TestCase
{
    use RefreshDatabase;

    private Attendance $attendance;
    private Division $employeeDivision;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake(config('attendance.disk'));

        $this->employeeDivision = Division::create([
            'division_name' => 'Ruang A',
        ]);

        $employee = User::factory()->create([
            'division_id' => $this->employeeDivision->id,
            'role' => 'employee',
        ]);

        $path = 'attendance/checkin/test-photo.jpg';
        Storage::disk(config('attendance.disk'))->put($path, 'fake-image-content');

        $this->attendance = Attendance::create([
            'user_id' => $employee->id,
            'attendance_date' => now()->toDateString(),
            'check_in_time' => '08:00:00',
            'check_in_photo' => $path,
            'status' => 'hadir',
        ]);
    }

    public function test_admin_can_view_attendance_photo(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get($this->photoUrl());

        $response->assertOk();
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('private', $response->headers->get('Cache-Control'));
    }

    public function test_leader_from_same_division_can_view_attendance_photo(): void
    {
        $leader = User::factory()->create([
            'division_id' => $this->employeeDivision->id,
            'role' => 'leader',
        ]);

        $this->actingAs($leader)->get($this->photoUrl())->assertOk();
    }

    public function test_leader_from_different_division_cannot_view_attendance_photo(): void
    {
        $otherDivision = Division::create(['division_name' => 'Ruang B']);
        $leader = User::factory()->create([
            'division_id' => $otherDivision->id,
            'role' => 'leader',
        ]);

        $this->actingAs($leader)->get($this->photoUrl())->assertForbidden();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get($this->photoUrl())->assertRedirect(route('login'));
    }

    public function test_employee_can_view_own_attendance_photo(): void
    {
        $owner = User::find($this->attendance->user_id);

        $this->actingAs($owner)->get($this->photoUrl())->assertOk();
    }

    public function test_employee_cannot_view_another_employees_attendance_photo(): void
    {
        $employee = User::factory()->create([
            'division_id' => $this->employeeDivision->id,
            'role' => 'employee',
        ]);

        $this->actingAs($employee)->get($this->photoUrl())->assertForbidden();
    }

    public function test_missing_photo_file_returns_not_found(): void
    {
        Storage::disk(config('attendance.disk'))->delete($this->attendance->check_in_photo);

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get($this->photoUrl())->assertNotFound();
    }

    private function photoUrl(): string
    {
        return route('attendance-photos.show', [
            'attendance' => $this->attendance,
            'type' => 'check-in',
        ]);
    }
}
