{{-- Badge status absensi bersama untuk ketiga peran (karyawan, admin, ketua ruangan). --}}
@if (($attendance->verification_status ?? 'valid') === 'ditolak')
    <span class="badge rounded-pill bg-dark px-3 py-2">
        Ditolak
    </span>
@elseif ($attendance->status === 'terlambat')
    <span class="badge rounded-pill bg-danger px-3 py-2">
        Terlambat
    </span>
@elseif ($attendance->check_out_time)
    <span class="badge rounded-pill badge-soft-success px-3 py-2">
        Selesai
    </span>
@elseif ($attendance->check_in_time)
    <span class="badge rounded-pill badge-soft-primary px-3 py-2">
        Sudah Check-in
    </span>
@else
    <span class="badge rounded-pill badge-soft-warning px-3 py-2">
        Belum Lengkap
    </span>
@endif
