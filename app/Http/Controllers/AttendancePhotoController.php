<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AttendancePhotoController extends Controller
{
    public function show(Request $request, Attendance $attendance, string $type)
    {
        $user = $request->user();

        $attendance->loadMissing('user');

        $canView = $user->role === 'admin'
            || ($user->role === 'employee' && $attendance->user_id === $user->id)
            || (
                $user->role === 'leader'
                && $attendance->user
                && $attendance->user->role === 'employee'
                && $attendance->user->division_id === $user->division_id
            );

        abort_unless($canView, 403, 'Anda tidak memiliki akses untuk melihat foto absensi ini.');

        $photoPath = match ($type) {
            'check-in' => $attendance->check_in_photo,
            'check-out' => $attendance->check_out_photo,
            default => null,
        };

        abort_if(!$photoPath, 404, 'Foto absensi tidak tersedia.');

        $disk = Storage::disk(config('attendance.disk'));

        abort_unless($disk->exists($photoPath), 404, 'File foto absensi tidak ditemukan.');

        return $disk->response($photoPath, null, [
            'Cache-Control' => 'private, no-store, max-age=0',
            'Content-Disposition' => 'inline',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
