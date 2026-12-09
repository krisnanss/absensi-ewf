@extends('layouts.admin')

@section('title', 'Data Absensi')
@section('page-title', 'Data Absensi')

@section('content')
    <div class="mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h3 class="fw-bold mb-1">Data Absensi</h3>
            <p class="text-muted mb-0">
                Menampilkan seluruh data absensi karyawan dari semua divisi.
            </p>
        </div>
    </div>

    <div class="card compact-filter-card mb-4">
        <div class="card-body p-3 p-md-4">
            <div class="compact-filter-title">
                Filter Data Absensi
            </div>

            <form method="GET" action="/admin/attendances" class="compact-filter row g-2 align-items-center">
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <input type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama atau email..."
                        value="{{ request('search') }}">
                </div>

                <div class="col-xl-3 col-lg-4 col-md-6">
                    <select name="division_id" class="form-select">
                        <option value="">Semua Divisi</option>
                        @foreach ($divisions as $division)
                            <option value="{{ $division->id }}" {{ request('division_id') == $division->id ? 'selected' : '' }}>
                                {{ $division->division_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-xl-2 col-lg-4 col-md-6">
                    <div class="date-input-wrap">
                        
                        <input type="date"
                            name="date"
                            class="form-control"
                            value="{{ request('date') }}">
                    </div>
                </div>

                <div class="col-xl-2 col-lg-4 col-md-6">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="belum_checkout" {{ request('status') == 'belum_checkout' ? 'selected' : '' }}>Belum Check-out</option>
                        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                <div class="col-xl-2 col-lg-8 col-md-12">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-funnel me-1"></i> Filter
                        </button>

                        <a href="/admin/attendances" class="btn btn-light flex-fill">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card table-card">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold mb-1">Daftar Absensi Karyawan</h5>
                    <p class="text-muted mb-0 small">
                        Data check-in dan check-out yang tersimpan di sistem.
                    </p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID Karyawan</th>
                            <th>Nama Karyawan</th>
                            <th>Divisi</th>
                            <th>Tanggal</th>
                            <th>Check-in</th>
                            <th>Foto Masuk</th>
                            <th>Check-out</th>
                            <th>Foto Pulang</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($attendances as $attendance)
                            <tr class="{{ (($attendance->verification_status ?? 'valid') === 'ditolak') || $attendance->status === 'terlambat' ? 'table-danger' : '' }}">
                                <td class="fw-semibold">
                                    {{ $attendance->user->employee->id ?? '-' }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $attendance->user->name ?? '-' }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $attendance->user->email ?? '-' }}
                                    </small>
                                </td>

                                <td>
                                    {{ $attendance->user->division->division_name ?? '-' }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($attendance->attendance_date)->format('d M Y') }}
                                </td>

                                <td>
                                    {{ $attendance->check_in_time ? $attendance->check_in_time . ' WIB' : '-' }}
                                </td>

                                <td>
                                    @if ($attendance->check_in_photo)
                                        <span class="photo-thumb-wrap">
                                            <button type="button" class="btn p-0 border-0 bg-transparent"
                                                    data-bs-toggle="modal" data-bs-target="#attendancePhotoModal"
                                                    data-photo-url="{{ route('attendance-photos.show', ['attendance' => $attendance, 'type' => 'check-in']) }}"
                                                    data-photo-title="Foto Masuk - {{ $attendance->user->name ?? 'Karyawan' }}"
                                                    aria-label="Lihat foto masuk {{ $attendance->user->name ?? 'karyawan' }}">
                                                <img src="{{ route('attendance-photos.show', ['attendance' => $attendance, 'type' => 'check-in']) }}"
                                                     alt="Foto Masuk" class="rounded-3 border attendance-thumb"
                                                     onerror="this.closest('.photo-thumb-wrap').classList.add('photo-missing');">
                                            </button>
                                            <span class="text-muted small photo-missing-label">Tidak tersedia</span>
                                        </span>
                                    @else
                                        <span class="text-muted small">Tidak tersedia</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $attendance->check_out_time ? $attendance->check_out_time . ' WIB' : '-' }}
                                </td>

                                <td>
                                    @if ($attendance->check_out_photo)
                                        <span class="photo-thumb-wrap">
                                            <button type="button" class="btn p-0 border-0 bg-transparent"
                                                    data-bs-toggle="modal" data-bs-target="#attendancePhotoModal"
                                                    data-photo-url="{{ route('attendance-photos.show', ['attendance' => $attendance, 'type' => 'check-out']) }}"
                                                    data-photo-title="Foto Pulang - {{ $attendance->user->name ?? 'Karyawan' }}"
                                                    aria-label="Lihat foto pulang {{ $attendance->user->name ?? 'karyawan' }}">
                                                <img src="{{ route('attendance-photos.show', ['attendance' => $attendance, 'type' => 'check-out']) }}"
                                                     alt="Foto Pulang" class="rounded-3 border attendance-thumb"
                                                     onerror="this.closest('.photo-thumb-wrap').classList.add('photo-missing');">
                                            </button>
                                            <span class="text-muted small photo-missing-label">Tidak tersedia</span>
                                        </span>
                                    @elseif (!$attendance->check_out_time)
                                        <span class="text-muted small">Belum check-out</span>
                                    @else
                                        <span class="text-muted small">Tidak tersedia</span>
                                    @endif
                                </td>

                                <td>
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
                                </td>

                                <td class="text-end">
                                    <a href="/admin/attendances/{{ $attendance->id }}" class="btn btn-sm btn-primary rounded-pill px-3">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-5">
                                    Belum ada data absensi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $attendances->links() }}
            </div>
        </div>
    </div>

    <div class="modal fade" id="attendancePhotoModal" tabindex="-1" aria-labelledby="attendancePhotoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="attendancePhotoModalLabel">Foto Absensi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body pt-0 text-center">
                    <img src="" id="attendancePhotoModalImage" class="img-fluid rounded-4"
                         alt="Foto Absensi" style="max-height: 75vh; object-fit: contain;">
                </div>
            </div>
        </div>
    </div>

    <style>
        .attendance-thumb {
            display: block;
            width: 56px;
            height: auto;
            aspect-ratio: 3 / 4;
            object-fit: cover;
        }

        .photo-missing-label {
            display: none;
        }

        .photo-thumb-wrap.photo-missing button {
            display: none;
        }

        .photo-thumb-wrap.photo-missing .photo-missing-label {
            display: inline;
        }
    </style>

    <script>
        const attendancePhotoModal = document.getElementById('attendancePhotoModal');
        const attendancePhotoModalImage = document.getElementById('attendancePhotoModalImage');
        const attendancePhotoModalLabel = document.getElementById('attendancePhotoModalLabel');

        attendancePhotoModal.addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget;
            attendancePhotoModalImage.src = trigger.getAttribute('data-photo-url');
            attendancePhotoModalLabel.textContent = trigger.getAttribute('data-photo-title');
        });

        attendancePhotoModal.addEventListener('hidden.bs.modal', function () {
            attendancePhotoModalImage.src = '';
            attendancePhotoModalLabel.textContent = 'Foto Absensi';
        });
    </script>
@endsection
