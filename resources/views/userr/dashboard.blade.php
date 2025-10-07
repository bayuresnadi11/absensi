<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - Sistem Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Your existing CSS styles remain the same */
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar {
            background: #0d6efd;
        }

        .navbar-brand {
            font-weight: 600;
            color: #fff !important;
        }

        .logout-btn {
            background-color: #dc3545;
            color: #fff !important;
            border-radius: 5px;
        }

        .logout-btn:hover {
            background-color: #bb2d3b;
        }

        .card {
            border: 1px solid #dee2e6;
            border-radius: 10px;
        }

        .icon {
            font-size: 2rem;
        }

        .absen-btn {
            background: #198754;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 10px 25px;
            font-weight: 500;
        }

        .absen-btn:hover {
            background: #157347;
        }

        .checkout-btn {
            background: #fd7e14;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 10px 25px;
            font-weight: 500;
        }

        .checkout-btn:hover {
            background: #e8590c;
        }

        .absen-section {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 1.5rem;
        }

        .biometric-info {
            background-color: #f8f9fa;
            border-radius: 5px;
            padding: 10px;
            margin-top: 15px;
            font-size: 0.9rem;
        }

        footer {
            margin-top: 40px;
            text-align: center;
            color: #6c757d;
            padding: 20px 0;
            border-top: 1px solid #dee2e6;
        }

        .signature-container {
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            background: white;
            position: relative;
            overflow: hidden;
            height: 150px;
        }

        #signaturePad {
            width: 100%;
            height: 100%;
            display: block;
            cursor: crosshair;
            background: white;
        }

        .signature-placeholder {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #6c757d;
            font-style: italic;
            pointer-events: none;
        }

        .signature-thumbnail {
            transition: transform 0.2s ease;
            cursor: pointer;
        }

        .signature-thumbnail:hover {
            transform: scale(1.5);
            z-index: 1000;
            position: relative;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .table th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
        }

        .signature-required {
            color: #dc3545;
            font-weight: bold;
        }

        .signature-empty {
            border-color: #dc3545 !important;
            background-color: #fff5f5;
        }

        .btn:disabled {
            cursor: not-allowed;
            opacity: 0.6;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-calendar-check me-2"></i> Sistem Absensi
            </a>
            <div class="d-flex align-items-center ms-auto">
                <span class="text-white me-3">Halo, <b>{{ Auth::user()->name ?? 'User' }}</b></span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn logout-btn">
                        <i class="fas fa-sign-out-alt me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container py-4">

        <!-- Error jika user tidak memiliki data karyawan -->
        @if (!auth()->user()->karyawan)
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Data karyawan tidak ditemukan!</strong> Silakan hubungi administrator untuk melengkapi data
                Anda.
            </div>
        @endif

        <!-- Header -->
        <div class="text-center mb-4">
            <h2 class="fw-bold text-dark">Dashboard User</h2>
            <p class="text-muted">
                Anda login sebagai <span class="text-primary fw-semibold">User Biasa</span>
            </p>
        </div>

        <!-- Alert Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (isset($error))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> {{ $error }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Statistik Cards -->
        <div class="row g-3 mb-4">
            <!-- Total Kehadiran -->
            <div class="col-md-4">
                <div class="card text-center shadow-sm">
                    <div class="card-body py-3">
                        <div class="icon text-success mb-2">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h5 class="fw-bold">Total Kehadiran</h5>
                        <p class="fs-4 text-dark mb-0">{{ $totalKehadiran ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <!-- Status Hari Ini -->
            <div class="col-md-4">
                <div class="card text-center shadow-sm">
                    <div class="card-body py-3">
                        <div class="icon text-warning mb-2">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                        <h5 class="fw-bold">Status Hari Ini</h5>
                        @if (auth()->user()->karyawan && ($sudahAbsenHariIni ?? false))
                            <span class="badge bg-success fs-6">Sudah Absen</span>
                            @php
                                $absenHariIni = \App\Models\Absensi::where('karyawan_id', auth()->user()->karyawan->id)
                                    ->whereDate('tanggal', now()->toDateString())
                                    ->first();
                            @endphp
                            @if ($absenHariIni)
                                <small class="d-block mt-1 text-muted">Masuk:
                                    {{ $absenHariIni->jam_masuk ?? '-' }}</small>
                                @if ($absenHariIni->jam_pulang)
                                    <small class="d-block text-muted">Pulang: {{ $absenHariIni->jam_pulang }}</small>
                                @endif
                            @endif
                        @else
                            <span class="badge bg-danger fs-6">Belum Absen</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Total Karyawan -->
            <div class="col-md-4">
                <div class="card text-center shadow-sm">
                    <div class="card-body py-3">
                        <div class="icon text-info mb-2">
                            <i class="fas fa-users"></i>
                        </div>
                        <h5 class="fw-bold">Total Karyawan</h5>
                        <p class="fs-4 text-dark mb-0">{{ $totalKaryawan ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Absensi -->
        @if (auth()->user()->karyawan)
            <div class="absen-section">
                <h5 class="fw-bold mb-3">
                    <i class="fas fa-fingerprint me-2 text-primary"></i> Absensi Harian
                </h5>

                @if ($sudahAbsenHariIni ?? false)
                    @php
                        $absenHariIni = \App\Models\Absensi::where('karyawan_id', auth()->user()->karyawan->id)
                            ->whereDate('tanggal', now()->toDateString())
                            ->first();
                    @endphp

                    <div class="alert alert-success">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle me-2"></i>
                            <div>
                                <strong>Anda sudah absen masuk hari ini.</strong>
                                @if ($absenHariIni)
                                    <div class="mt-1">
                                        <small>Waktu: {{ $absenHariIni->jam_masuk }} | Status:
                                            {{ ucfirst($absenHariIni->status) }}</small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="text-center">
                        @if ($absenHariIni && !$absenHariIni->jam_pulang)
                            <button type="button" class="btn checkout-btn me-2" data-bs-toggle="modal"
                                data-bs-target="#checkoutModal">
                                <i class="fas fa-sign-out-alt me-2"></i>Absen Pulang
                            </button>
                        @elseif($absenHariIni && $absenHariIni->jam_pulang)
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i> Anda sudah absen pulang hari ini
                            </div>
                        @endif

                        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                            data-bs-target="#riwayatModal">
                            <i class="fas fa-history me-2"></i>Lihat Riwayat
                        </button>
                    </div>
                @else
                    <p class="text-muted mb-3">Klik tombol di bawah untuk melakukan absensi masuk.</p>

                    <div class="text-center">
                        <button type="button" class="btn absen-btn me-2" data-bs-toggle="modal"
                            data-bs-target="#absenModal">
                            <i class="fas fa-sign-in-alt me-2"></i> Absen Masuk
                        </button>

                        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                            data-bs-target="#riwayatModal">
                            <i class="fas fa-history me-2"></i>Lihat Riwayat
                        </button>
                    </div>

                    <div class="biometric-info">
                        <strong>Informasi:</strong> Sistem akan mencatat waktu absensi secara otomatis.
                        Jam masuk normal: 08:00 WIB | Batas terlambat: 08:15 WIB
                    </div>
                @endif
            </div>
        @else
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Tidak dapat mengakses fitur absensi karena data karyawan tidak ditemukan.
            </div>
        @endif

        <!-- Ringkasan -->
        <div class="card shadow-sm mt-4">
            <div class="card-body">
                <h5 class="fw-bold mb-3">
                    <i class="fas fa-info-circle me-2 text-secondary"></i> Informasi
                </h5>
                <p class="text-muted mb-3">
                    Pantau aktivitas absensi Anda dan lihat status kehadiran harian.
                </p>
                <div class="row">
                    <div class="col-md-6">
                        <ul class="list-group">
                            <li class="list-group-item">
                                <i class="fas fa-calendar me-2 text-primary"></i>
                                <strong>Tanggal:</strong> {{ now()->translatedFormat('l, d F Y') }}
                            </li>
                            <li class="list-group-item">
                                <i class="fas fa-clock me-2 text-primary"></i>
                                <strong>Waktu:</strong> <span id="currentTime">{{ now()->format('H:i:s') }}</span>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">Jam Kerja</h6>
                                <ul class="list-unstyled mb-0">
                                    <li><i class="fas fa-arrow-right text-success me-2"></i> Masuk: 08:00 WIB</li>
                                    <li><i class="fas fa-arrow-left text-info me-2"></i> Pulang: 17:00 WIB</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('userr.masuk')
        @include('userr.pulang')
        @include('userr.riwayat')

        <!-- Footer -->
        <footer>
            © {{ date('Y') }} Sistem Absensi — Tim Developer
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Update waktu real-time
        function updateTime() {
            const now = new Date();
            const timeElement = document.getElementById('currentTime');
            if (timeElement) {
                timeElement.textContent = now.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
            }
        }
        setInterval(updateTime, 1000);

        // Update waktu di modal
        function updateModalTime() {
            const now = new Date();
            const modalTime = document.getElementById('modalTime');
            const checkoutTime = document.getElementById('checkoutTime');

            if (modalTime) {
                modalTime.textContent = now.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit'
                });
            }
            if (checkoutTime) {
                checkoutTime.textContent = now.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit'
                });
            }
        }
        setInterval(updateModalTime, 60000);

        // Auto close alerts setelah 5 detik
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });

            // Initialize modal times
            updateModalTime();
        });

        // Signature Pad Functionality
        let isDrawing = false;
        let signatureCanvas = null;
        let signatureCtx = null;
        let hasSignature = false;

        // Initialize signature pad when modal is shown
        const absenModal = document.getElementById('absenModal');
        if (absenModal) {
            absenModal.addEventListener('shown.bs.modal', function() {
                const canvas = document.getElementById('signaturePad');
                if (!canvas) return;

                signatureCanvas = canvas;
                signatureCtx = canvas.getContext('2d');

                // Set canvas size properly
                const container = canvas.parentElement;
                canvas.width = container.offsetWidth;
                canvas.height = container.offsetHeight;

                // Clear canvas
                signatureCtx.fillStyle = '#ffffff';
                signatureCtx.fillRect(0, 0, canvas.width, canvas.height);

                // Set drawing style
                signatureCtx.lineWidth = 2;
                signatureCtx.lineCap = 'round';
                signatureCtx.lineJoin = 'round';
                signatureCtx.strokeStyle = '#000000';

                // Reset drawing state
                isDrawing = false;
                hasSignature = false;
                updateSubmitButton();

                // Add event listeners
                canvas.addEventListener('mousedown', startDrawing);
                canvas.addEventListener('mousemove', draw);
                canvas.addEventListener('mouseup', stopDrawing);
                canvas.addEventListener('mouseout', stopDrawing);

                // Touch events
                canvas.addEventListener('touchstart', handleTouch);
                canvas.addEventListener('touchmove', handleTouch);
                canvas.addEventListener('touchend', stopDrawing);
            });

            // Remove event listeners when modal is hidden to prevent duplicates
            absenModal.addEventListener('hidden.bs.modal', function() {
                const canvas = document.getElementById('signaturePad');
                if (canvas) {
                    canvas.removeEventListener('mousedown', startDrawing);
                    canvas.removeEventListener('mousemove', draw);
                    canvas.removeEventListener('mouseup', stopDrawing);
                    canvas.removeEventListener('mouseout', stopDrawing);
                    canvas.removeEventListener('touchstart', handleTouch);
                    canvas.removeEventListener('touchmove', handleTouch);
                    canvas.removeEventListener('touchend', stopDrawing);
                }
            });
        }

        function startDrawing(e) {
            isDrawing = true;
            const rect = signatureCanvas.getBoundingClientRect();

            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            signatureCtx.beginPath();
            signatureCtx.moveTo(x, y);

            hidePlaceholder();
            removeSignatureError();
        }

        function draw(e) {
            if (!isDrawing || !signatureCtx) return;

            const rect = signatureCanvas.getBoundingClientRect();

            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            signatureCtx.lineTo(x, y);
            signatureCtx.stroke();

            hasSignature = true;
            updateSubmitButton();
            saveSignature();
        }

        function handleTouch(e) {
            e.preventDefault();
            const touch = e.touches[0];
            const mouseEvent = new MouseEvent(e.type === 'touchstart' ? 'mousedown' : 'mousemove', {
                clientX: touch.clientX,
                clientY: touch.clientY
            });
            e.target.dispatchEvent(mouseEvent);
        }

        function stopDrawing() {
            isDrawing = false;
            if (signatureCtx) {
                signatureCtx.beginPath();
            }
        }

        function clearSignature() {
            if (signatureCtx && signatureCanvas) {
                signatureCtx.fillStyle = '#ffffff';
                signatureCtx.fillRect(0, 0, signatureCanvas.width, signatureCanvas.height);
                document.getElementById('tandaTangan').value = '';
                hasSignature = false;
                updateSubmitButton();
                showPlaceholder();
                removeSignatureError();
            }
        }

        function saveSignature() {
            if (signatureCanvas) {
                const dataURL = signatureCanvas.toDataURL();
                document.getElementById('tandaTangan').value = dataURL;
            }
        }

        function hidePlaceholder() {
            const placeholder = document.getElementById('signaturePlaceholder');
            if (placeholder) {
                placeholder.style.display = 'none';
            }
            const container = document.getElementById('signatureContainer');
            container.classList.remove('signature-empty');
        }

        function showPlaceholder() {
            const placeholder = document.getElementById('signaturePlaceholder');
            if (placeholder) {
                placeholder.style.display = 'block';
            }
        }

        function updateSubmitButton() {
            const submitBtn = document.getElementById('submitAbsenBtn');
            if (submitBtn) {
                submitBtn.disabled = !hasSignature;
            }
        }

        function showSignatureError() {
            const errorElement = document.getElementById('signatureError');
            const container = document.getElementById('signatureContainer');
            if (errorElement && container) {
                errorElement.classList.remove('d-none');
                container.classList.add('signature-empty');
            }
        }

        function removeSignatureError() {
            const errorElement = document.getElementById('signatureError');
            const container = document.getElementById('signatureContainer');
            if (errorElement && container) {
                errorElement.classList.add('d-none');
                container.classList.remove('signature-empty');
            }
        }

        // Form validation
        document.getElementById('absenForm').addEventListener('submit', function(e) {
            const tandaTangan = document.getElementById('tandaTangan').value;

            if (!tandaTangan || !hasSignature) {
                e.preventDefault();
                showSignatureError();

                // Scroll to signature area
                const signatureContainer = document.getElementById('signatureContainer');
                signatureContainer.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });

                // Shake effect
                signatureContainer.style.animation = 'shake 0.5s';
                setTimeout(() => {
                    signatureContainer.style.animation = '';
                }, 500);
            }
        });

        // Add shake animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                25% { transform: translateX(-5px); }
                75% { transform: translateX(5px); }
            }
        `;
        document.head.appendChild(style);

        // Zoom signature on click
        document.addEventListener('DOMContentLoaded', function() {
            const thumbnails = document.querySelectorAll('.signature-thumbnail');
            thumbnails.forEach(thumbnail => {
                thumbnail.addEventListener('click', function() {
                    const imgSrc = this.src;
                    const modal = `
                        <div class="modal fade" id="signatureModal" tabindex="-1">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h6 class="modal-title">Tanda Tangan</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <img src="${imgSrc}" alt="Tanda Tangan" style="max-width: 100%; border: 1px solid #ddd; border-radius: 4px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;

                    document.body.insertAdjacentHTML('beforeend', modal);
                    const signatureModal = new bootstrap.Modal(document.getElementById(
                        'signatureModal'));
                    signatureModal.show();

                    // Remove modal from DOM after hide
                    document.getElementById('signatureModal').addEventListener('hidden.bs.modal',
                        function() {
                            this.remove();
                        });
                });
            });
        });
    </script>
</body>

</html>
