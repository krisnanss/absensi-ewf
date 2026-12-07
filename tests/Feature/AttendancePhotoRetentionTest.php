<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Division;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AttendancePhotoRetentionTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_deletes_expired_photos_using_configured_disk(): void
    {
        $diskName = config('attendance.disk');
        Storage::fake($diskName);

        $division = Division::create(['division_name' => 'Ruang Retensi']);
        $employee = User::factory()->create([
            'division_id' => $division->id,
            'role' => 'employee',
        ]);

        $oldPath = 'attendance/checkin/old.jpg';
        $recentPath = 'attendance/checkin/recent.jpg';

        Storage::disk($diskName)->put($oldPath, 'old');
        Storage::disk($diskName)->put($recentPath, 'recent');

        $old = Attendance::create([
            'user_id' => $employee->id,
            'attendance_date' => now()->subDays(config('attendance.retention_days') + 1)->toDateString(),
            'check_in_time' => '08:00:00',
            'check_in_photo' => $oldPath,
            'status' => 'hadir',
        ]);

        $recent = Attendance::create([
            'user_id' => $employee->id,
            'attendance_date' => now()->toDateString(),
            'check_in_time' => '08:00:00',
            'check_in_photo' => $recentPath,
            'status' => 'hadir',
        ]);

        $this->artisan('attendance:delete-daily-photos')->assertSuccessful();

        Storage::disk($diskName)->assertMissing($oldPath);
        Storage::disk($diskName)->assertExists($recentPath);

        $this->assertNull($old->fresh()->check_in_photo);
        $this->assertSame($recentPath, $recent->fresh()->check_in_photo);
    }
}
