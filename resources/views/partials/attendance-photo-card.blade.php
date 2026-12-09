{{--
    Kartu foto absensi yang dipakai bersama oleh halaman detail absensi
    karyawan, admin, dan ketua ruangan.

    Parameter:
    - $attendance (App\Models\Attendance)
    - $type       'check-in' | 'check-out'
    - $title      Judul kartu, mis. "Foto Check-in"
    - $photo      Nama kolom foto, mis. "check_in_photo"
    - $latitude   Nilai latitude
    - $longitude  Nilai longitude
    - $locationLabel  Label tombol, mis. "Lihat Lokasi Check-in"
--}}
@php
    $photoAvailable = !empty($attendance->{$photo});
    $hasCoordinate = !is_null($latitude) && !is_null($longitude) && $latitude !== '' && $longitude !== '';
    $photoUrl = $photoAvailable
        ? route('attendance-photos.show', ['attendance' => $attendance, 'type' => $type])
        : null;
    $mapsUrl = $hasCoordinate
        ? 'https://www.google.com/maps?q=' . $latitude . ',' . $longitude
        : null;
    $coordinateText = ($hasCoordinate)
        ? $latitude . ', ' . $longitude
        : '-';
@endphp

@once
    <style>
        .attendance-detail-card {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .attendance-detail-card .card-body {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .attendance-photo-frame {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            max-width: 220px;
            margin: 0 auto;
            aspect-ratio: 3 / 4;
            max-height: 320px;
            overflow: hidden;
            border: 1px solid var(--border, #e5e7eb);
            border-radius: 18px;
            background: var(--surface-soft, #f8fafc);
        }

        .attendance-photo-link {
            display: block;
            width: 100%;
            color: inherit;
            text-decoration: none;
            cursor: zoom-in;
        }

        .attendance-photo-link:focus-visible {
            outline: 3px solid rgba(249, 115, 22, 0.45);
            outline-offset: 3px;
            border-radius: 20px;
        }

        .attendance-photo-img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 30%;
        }

        .attendance-photo-placeholder {
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 16px;
            text-align: center;
            color: var(--muted, #64748b);
        }

        .attendance-photo-placeholder i {
            font-size: 34px;
            line-height: 1;
            opacity: 0.7;
        }

        .attendance-photo-placeholder span {
            font-size: 13px;
            font-weight: 600;
        }

        .attendance-photo-frame.photo-missing .attendance-photo-img {
            display: none;
        }

        .attendance-photo-frame.photo-missing .attendance-photo-placeholder,
        .attendance-photo-frame.is-empty .attendance-photo-placeholder {
            display: flex;
        }

        .attendance-photo-frame.is-empty .attendance-photo-placeholder {
            width: 100%;
            height: 100%;
        }

        .attendance-coordinate {
            font-weight: 600;
            line-height: 1.45;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .attendance-location-action {
            margin-top: auto;
            padding-top: 4px;
        }

        .attendance-location-action .btn {
            width: 100%;
        }

        .attendance-photo-zoom .modal-body {
            max-height: 80vh;
            overflow: auto;
        }

        .attendance-photo-zoom img {
            width: 100%;
            max-height: 72vh;
            object-fit: contain;
            background: #f8fafc;
        }

        @media (max-width: 767.98px) {
            .attendance-photo-frame {
                max-width: 200px;
                max-height: none;
                border-radius: 16px;
            }

            .attendance-location-action .btn {
                width: 100%;
            }
        }
    </style>
@endonce

<div class="card table-card attendance-detail-card">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-3">{{ $title }}</h5>

        @if ($photoAvailable)
            <a href="{{ $photoUrl }}"
               class="attendance-photo-link"
               data-bs-toggle="modal"
               data-bs-target="#attendancePhotoZoomModal"
               data-photo-url="{{ $photoUrl }}"
               data-photo-title="{{ $title }} - {{ $attendance->user->name ?? 'Karyawan' }}"
               aria-label="Perbesar {{ strtolower($title) }} {{ $attendance->user->name ?? 'karyawan' }}">
                <div class="attendance-photo-frame">
                    <img src="{{ $photoUrl }}"
                         alt="{{ $title }}"
                         class="attendance-photo-img"
                         onerror="this.closest('.attendance-photo-frame').classList.add('photo-missing');">
                    <div class="attendance-photo-placeholder">
                        <i class="bi bi-camera"></i>
                        <span>Foto tidak tersedia</span>
                    </div>
                </div>
            </a>
        @else
            <div class="attendance-photo-frame is-empty">
                <div class="attendance-photo-placeholder">
                    <i class="bi bi-camera"></i>
                    <span>Foto tidak tersedia</span>
                </div>
            </div>
        @endif

        <div class="mt-3">
            <small class="text-muted d-block">Koordinat {{ str_replace('Foto ', '', $title) }}</small>
            <div class="attendance-coordinate">{{ $coordinateText }}</div>
        </div>

        <div class="attendance-location-action mt-3">
            @if ($mapsUrl)
                <a href="{{ $mapsUrl }}"
                   target="_blank"
                   rel="noopener"
                   class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-geo-alt me-1"></i>
                    {{ $locationLabel }}
                </a>
            @else
                <button type="button" class="btn btn-light rounded-pill px-4" disabled>
                    Lokasi Tidak Tersedia
                </button>
            @endif
        </div>
    </div>
</div>

@once
    <div class="modal fade attendance-photo-zoom" id="attendancePhotoZoomModal" tabindex="-1"
         aria-labelledby="attendancePhotoZoomLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="attendancePhotoZoomLabel">Foto Absensi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body pt-0 text-center">
                    <img src="" id="attendancePhotoZoomImage" class="img-fluid rounded-4" alt="Foto Absensi">
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const zoomModal = document.getElementById('attendancePhotoZoomModal');
            if (!zoomModal) return;

            const zoomImage = document.getElementById('attendancePhotoZoomImage');
            const zoomLabel = document.getElementById('attendancePhotoZoomLabel');

            zoomModal.addEventListener('show.bs.modal', function (event) {
                const trigger = event.relatedTarget;
                if (!trigger) return;

                zoomImage.src = trigger.getAttribute('data-photo-url') || '';
                zoomLabel.textContent = trigger.getAttribute('data-photo-title') || 'Foto Absensi';
            });

            zoomModal.addEventListener('hidden.bs.modal', function () {
                zoomImage.src = '';
                zoomLabel.textContent = 'Foto Absensi';
            });
        })();
    </script>
@endonce
