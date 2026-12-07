<?php

return [
    'disk' => env('ATTENDANCE_FILESYSTEM_DISK', 'attendance'),

    'retention_days' => max(1, (int) env('ATTENDANCE_PHOTO_RETENTION_DAYS', 1)),
];
