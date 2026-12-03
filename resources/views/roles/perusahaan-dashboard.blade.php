@extends('partials.layout')

@php($activeTab = $initialTab ?? request()->query('tab', 'terminal'))
@php($activeTab = in_array($activeTab, ['terminal', 'riwayat'], true) ? $activeTab : 'terminal')

@section('title', 'Terminal Presensi Perusahaan')
@section('header_title', 'Terminal Presensi Perusahaan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/presensi.css') }}">
@endpush

@section('sidebar')
    <button type="button" id="nav-perusahaan-terminal"
        class="md-nav-link {{ $activeTab === 'terminal' ? 'active' : '' }}"
        onclick="switchPerusahaanTab('terminal')">
        <i class="fa fa-qrcode md-nav-icon" aria-hidden="true"></i>
        <span>Terminal Presensi</span>
    </button>
    <button type="button" id="nav-perusahaan-riwayat"
        class="md-nav-link {{ $activeTab === 'riwayat' ? 'active' : '' }}"
        onclick="switchPerusahaanTab('riwayat')">
        <i class="fa fa-history md-nav-icon" aria-hidden="true"></i>
        <span>Riwayat QR &amp; Log</span>
    </button>
@endsection

@section('content')
    <div id="toast-container" class="prs-toast-container" aria-live="polite"></div>

    <div class="page-header prs-page-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('perusahaan.dashboard') }}">HRIS</a></li>
                <li class="breadcrumb-item active" id="perusahaan-breadcrumb" aria-current="page">
                    {{ $activeTab === 'riwayat' ? 'Riwayat QR & Log' : 'Terminal Presensi' }}
                </li>
            </ol>
        </nav>
        <div id="active-qr-indicator" class="prs-active-qr-pill d-none">
            <span class="prs-pulse-dot" aria-hidden="true"></span>
            <span id="active-qr-indicator-text">QR Aktif Tersedia untuk Di-scan</span>
        </div>
    </div>

    {{-- TAB 1: TERMINAL PRESENSI --}}
    <div id="perusahaan-tab-terminal" class="{{ $activeTab === 'terminal' ? '' : 'd-none' }}">
        <div class="prs-hero">
            <div class="prs-hero-main">
                <h2>Selamat datang, {{ auth()->user()->name }}</h2>
                <p>
                    Pilih jenis presensi di bawah ini untuk memulai pemindaian wajah biometrik dan menerbitkan kode QR
                    dinamis bagi pekerja.
                </p>
            </div>
            <div class="prs-hero-meta">
                <span class="prs-role-pill">AKUN {{ auth()->user()->roleLabel() }}</span>
                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
                <span class="prs-live-clock live-clock">--:--:-- WIB</span>
            </div>
        </div>

        <div class="prs-section-head">
            <div>
                <h3>Pilih Mode Presensi Kantor</h3>
                <p>Klik salah satu tombol untuk membuka <strong>Scanner Wajah</strong> dan menghasilkan <strong>QR Code</strong>.</p>
            </div>
            <span class="prs-chip">
                <i class="fa fa-id-badge" aria-hidden="true"></i>
                <span>Biometrik Wajah + QR Dinamis</span>
            </span>
        </div>

        <div class="row mb-2">
            <div class="col-12 col-sm-6 col-xl-3 mb-3">
                <button type="button" class="prs-mode-card mode-masuk" onclick="openFaceScannerModal('Masuk')">
                    <div>
                        <div class="prs-mode-top">
                            <span class="prs-mode-tag">Shift Reguler</span>
                            <span class="prs-mode-icon" aria-hidden="true"><i class="fa fa-sign-in"></i></span>
                        </div>
                        <h4 class="prs-mode-title">Masuk</h4>
                        <p class="prs-mode-desc">Presensi kedatangan kerja harian pegawai pada jam masuk kantor.</p>
                    </div>
                    <div class="prs-mode-cta">
                        <span>Buka Scanner Wajah</span>
                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
                    </div>
                </button>
            </div>

            <div class="col-12 col-sm-6 col-xl-3 mb-3">
                <button type="button" class="prs-mode-card mode-lembur" onclick="openFaceScannerModal('Lembur')">
                    <div>
                        <div class="prs-mode-top">
                            <span class="prs-mode-tag">Overtime Mulai</span>
                            <span class="prs-mode-icon" aria-hidden="true"><i class="fa fa-clock-o"></i></span>
                        </div>
                        <h4 class="prs-mode-title">Lembur</h4>
                        <p class="prs-mode-desc">Pencatatan mulai jam kerja lembur tambahan di luar jam reguler.</p>
                    </div>
                    <div class="prs-mode-cta">
                        <span>Buka Scanner Wajah</span>
                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
                    </div>
                </button>
            </div>

            <div class="col-12 col-sm-6 col-xl-3 mb-3">
                <button type="button" class="prs-mode-card mode-pulang" onclick="openFaceScannerModal('Pulang')">
                    <div>
                        <div class="prs-mode-top">
                            <span class="prs-mode-tag">Selesai Kerja</span>
                            <span class="prs-mode-icon" aria-hidden="true"><i class="fa fa-sign-out"></i></span>
                        </div>
                        <h4 class="prs-mode-title">Pulang</h4>
                        <p class="prs-mode-desc">Presensi kepulangan pegawai setelah menyelesaikan jam kerja reguler.</p>
                    </div>
                    <div class="prs-mode-cta">
                        <span>Buka Scanner Wajah</span>
                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
                    </div>
                </button>
            </div>

            <div class="col-12 col-sm-6 col-xl-3 mb-3">
                <button type="button" class="prs-mode-card mode-pulang-lembur" onclick="openFaceScannerModal('Pulang Lembur')">
                    <div>
                        <div class="prs-mode-top">
                            <span class="prs-mode-tag">Overtime Selesai</span>
                            <span class="prs-mode-icon" aria-hidden="true"><i class="fa fa-check-circle-o"></i></span>
                        </div>
                        <h4 class="prs-mode-title">Pulang Lembur</h4>
                        <p class="prs-mode-desc">Presensi selesai tugas lembur sebagai bukti perhitungan upah lembur.</p>
                    </div>
                    <div class="prs-mode-cta">
                        <span>Buka Scanner Wajah</span>
                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
                    </div>
                </button>
            </div>
        </div>

        <div class="page-card">
            <div class="prs-card-header">
                <div>
                    <h3>Log QR &amp; Aktivitas Presensi Hari Ini</h3>
                    <p>Daftar token QR yang diterbitkan terminal perusahaan &amp; status pemindaian pekerja.</p>
                </div>
                <span id="company-log-count" class="prs-badge prs-badge-info">2 Data</span>
            </div>
            <div class="table-wrap">
                <table class="table table-sm table-hover prs-table mb-0">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Karyawan</th>
                            <th>Jenis Presensi</th>
                            <th>Token QR</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="company-log-tbody"></tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- TAB 2: RIWAYAT QR & LOG --}}
    <div id="perusahaan-tab-riwayat" class="{{ $activeTab === 'riwayat' ? '' : 'd-none' }}">
        <div class="page-card">
            <div class="prs-card-header">
                <div>
                    <h3>Riwayat Lengkap Pemindaian Wajah &amp; QR</h3>
                    <p>Monitoring real-time seluruh sesi presensi kantor PT. Tanjung Mulia Informatika.</p>
                </div>
                <button type="button" class="prs-btn-navy" onclick="switchPerusahaanTab('terminal')">
                    <i class="fa fa-qrcode" aria-hidden="true"></i>
                    <span>Buat QR Presensi Baru</span>
                </button>
            </div>
            <div class="table-wrap">
                <table class="table table-sm table-hover prs-table mb-0">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>NIK &amp; Nama</th>
                            <th>Kategori</th>
                            <th>Metode Verifikasi</th>
                            <th>Status QR</th>
                        </tr>
                    </thead>
                    <tbody id="company-full-log-tbody"></tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('mobile_bottom_nav')
    <nav class="prs-bottom-nav" aria-label="Navigasi Terminal Perusahaan">
        <button type="button" id="bottom-nav-perusahaan-terminal"
            class="prs-bottom-nav__item {{ $activeTab === 'terminal' ? 'active' : '' }}"
            onclick="switchPerusahaanTab('terminal')">
            <span class="prs-bottom-nav__icon"><i class="fa fa-qrcode" aria-hidden="true"></i></span>
            <span class="prs-bottom-nav__label">Terminal</span>
        </button>
        <button type="button" id="bottom-nav-perusahaan-riwayat"
            class="prs-bottom-nav__item {{ $activeTab === 'riwayat' ? 'active' : '' }}"
            onclick="switchPerusahaanTab('riwayat')">
            <span class="prs-bottom-nav__icon"><i class="fa fa-history" aria-hidden="true"></i></span>
            <span class="prs-bottom-nav__label">Riwayat QR</span>
        </button>
    </nav>
@endsection

@push('modals')
    {{-- MODAL: FACE SCANNER -> DYNAMIC QR GENERATOR --}}
    <div class="modal fade prs-modal" id="face-qr-modal" tabindex="-1" role="dialog" aria-labelledby="modal-step-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header prs-modal-header">
                    <div>
                        <h5 class="modal-title" id="modal-step-title">Pemindai Wajah Biometrik</h5>
                        <small style="color: rgba(255,255,255,0.85);">
                            Mode Presensi: <strong id="modal-attendance-type" style="color: #ffcc16;">MASUK</strong>
                        </small>
                    </div>
                </div>

                {{-- STEP 1: FACE SCANNER --}}
                <div id="modal-step-1-face" class="modal-body p-4">
                    <div class="form-group">
                        <label for="modal-employee-select" class="prs-detail-label">
                            Identifikasi Pegawai (Simulasi / Kamera)
                        </label>
                        <select id="modal-employee-select" class="form-control form-control-sm" style="height: 40px; font-weight: 600;">
                            <option value="EMP-0001|Budi Santoso|Teknologi Informasi">EMP-0001 — Budi Santoso (Teknologi Informasi)</option>
                            <option value="EMP-0002|Siti Aminah|Human Resource">EMP-0002 — Siti Aminah (Human Resource)</option>
                            <option value="EMP-0003|Andi Pratama|Keuangan">EMP-0003 — Andi Pratama (Keuangan)</option>
                        </select>
                    </div>

                    <div class="prs-camera-box">
                        <video id="company-webcam-video" autoplay playsinline muted class="d-none"></video>
                        <div class="prs-face-oval" aria-hidden="true">
                            <i class="fa fa-user"></i>
                        </div>
                        <div class="prs-scan-laser" aria-hidden="true"></div>
                        <div class="prs-camera-caption">
                            <strong id="face-scan-status-text">Siap Memindai Wajah...</strong>
                            <small>Posisikan wajah di dalam bingkai oval</small>
                        </div>
                    </div>

                    <div id="face-progress-wrapper" class="d-none mb-3">
                        <div class="d-flex justify-content-between mb-1" style="font-size: 12px; font-weight: 700; color: #073780;">
                            <span>Mencocokkan titik biometrik wajah...</span>
                            <span id="face-progress-pct">0%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div id="face-progress-bar" class="progress-bar bg-success" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-sm-row" style="gap: 10px;">
                        <button type="button" id="btn-start-face-scan" class="prs-btn-navy flex-fill" onclick="startFaceVerification()">
                            <i class="fa fa-user-circle" aria-hidden="true"></i>
                            <span>Mulai Scan Wajah</span>
                        </button>
                        <button type="button" id="btn-company-camera" class="prs-btn-outline" onclick="toggleCompanyCamera()">
                            <i class="fa fa-camera" aria-hidden="true"></i>
                            <span>Aktifkan Kamera</span>
                        </button>
                    </div>
                </div>

                {{-- STEP 2: DYNAMIC QR RESULT --}}
                <div id="modal-step-2-qr" class="modal-body p-4 text-center d-none">
                    <div class="mb-3">
                        <span class="prs-badge prs-badge-success" style="font-size: 12px; padding: 6px 14px;">
                            <i class="fa fa-check-circle" aria-hidden="true"></i>
                            <span>Wajah Terverifikasi! Silakan Scan QR di Bawah</span>
                        </span>
                    </div>

                    <div class="prs-verified-card mb-3">
                        <div>
                            <small class="d-block text-muted" style="font-size: 11px;">Pegawai Terverifikasi</small>
                            <strong id="qr-verified-employee" style="color: #12356a; font-size: 14px;">Budi Santoso (EMP-0001)</strong>
                        </div>
                        <span id="qr-mode-pill" class="prs-badge prs-badge-success">MASUK</span>
                    </div>

                    <div class="prs-qr-frame">
                        <div id="qrcode-container" class="prs-qr-box"></div>
                    </div>

                    <div class="mb-3">
                        <p class="mb-1" style="font-size: 12px; color: #78818b;">
                            Token Sesi: <strong id="qr-token-display" class="prs-token">TMI-QR-20261201-8841</strong>
                        </p>
                        <p class="mb-0" style="font-size: 12px; color: #8a6400; font-weight: 700;">
                            Berlaku selama <span id="qr-countdown">60</span> detik untuk di-scan oleh pekerja
                        </p>
                    </div>

                    <div class="d-flex flex-column" style="gap: 8px;">
                        <button type="button" class="prs-btn-gold w-100 justify-content-center" onclick="copyActiveQrToken()">
                            <i class="fa fa-copy" aria-hidden="true"></i>
                            <span>Salin Token QR (Siap Di-scan Akun Pekerja)</span>
                        </button>
                        <button type="button" class="prs-btn-outline w-100" data-dismiss="modal">
                            Selesai &amp; Kembali ke Terminal
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endpush

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js" defer></script>
    <script src="{{ asset('js/presensi-static.js') }}"></script>
    <script>
        (function() {
            const store = window.HrisPresensi;
            const appState = store.loadState();
            let activeModalMode = 'Masuk';
            let qrCountdownInterval = null;
            let faceProgressInterval = null;
            let companyStream = null;

            document.addEventListener('DOMContentLoaded', function() {
                store.startLiveClocks();
                renderCompanyLogs();
                syncActiveQrIndicator();

                $('#face-qr-modal').on('hidden.bs.modal', function() {
                    stopCompanyCamera();
                    if (qrCountdownInterval) {
                        clearInterval(qrCountdownInterval);
                        qrCountdownInterval = null;
                    }
                    if (faceProgressInterval) {
                        clearInterval(faceProgressInterval);
                        faceProgressInterval = null;
                    }
                });
            });

            window.switchPerusahaanTab = function(tab) {
                const isTerminal = tab === 'terminal';
                document.getElementById('perusahaan-tab-terminal').classList.toggle('d-none', !isTerminal);
                document.getElementById('perusahaan-tab-riwayat').classList.toggle('d-none', isTerminal);

                document.getElementById('nav-perusahaan-terminal').classList.toggle('active', isTerminal);
                document.getElementById('nav-perusahaan-riwayat').classList.toggle('active', !isTerminal);

                const bottomTerminal = document.getElementById('bottom-nav-perusahaan-terminal');
                const bottomRiwayat = document.getElementById('bottom-nav-perusahaan-riwayat');
                if (bottomTerminal) {
                    bottomTerminal.classList.toggle('active', isTerminal);
                }
                if (bottomRiwayat) {
                    bottomRiwayat.classList.toggle('active', !isTerminal);
                }

                document.getElementById('perusahaan-breadcrumb').textContent =
                    isTerminal ? 'Terminal Presensi' : 'Riwayat QR & Log';

                if (typeof window.closeMobileSidebar === 'function') {
                    window.closeMobileSidebar();
                }
            };

            function syncActiveQrIndicator() {
                const indicator = document.getElementById('active-qr-indicator');
                const indicatorText = document.getElementById('active-qr-indicator-text');
                if (appState.activeQR && !appState.activeQR.scanned) {
                    indicator.classList.remove('d-none');
                    indicatorText.textContent = `QR ${appState.activeQR.type} Aktif (${appState.activeQR.token})`;
                } else {
                    indicator.classList.add('d-none');
                }
            }

            window.openFaceScannerModal = function(mode) {
                activeModalMode = mode;
                document.getElementById('modal-attendance-type').textContent = mode.toUpperCase();
                document.getElementById('modal-step-title').textContent = 'Pemindai Wajah Biometrik';
                document.getElementById('modal-step-1-face').classList.remove('d-none');
                document.getElementById('modal-step-2-qr').classList.add('d-none');
                document.getElementById('face-progress-wrapper').classList.add('d-none');
                document.getElementById('face-progress-bar').style.width = '0%';
                document.getElementById('face-progress-pct').textContent = '0%';
                document.getElementById('face-scan-status-text').textContent = 'Siap Memindai Wajah...';
                document.getElementById('btn-start-face-scan').disabled = false;
                $('#face-qr-modal').modal('show');
            };

            window.toggleCompanyCamera = async function() {
                const video = document.getElementById('company-webcam-video');
                const btn = document.getElementById('btn-company-camera');
                if (companyStream) {
                    stopCompanyCamera();
                    return;
                }
                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    store.showToast('Browser tidak mendukung akses kamera. Gunakan mode simulasi biometrik.', 'warning');
                    return;
                }
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
                    companyStream = stream;
                    video.srcObject = stream;
                    video.classList.remove('d-none');
                    btn.innerHTML = '<i class="fa fa-video-camera" aria-hidden="true"></i><span>Matikan Kamera</span>';
                    store.showToast('Kamera biometrik aktif.', 'info');
                } catch (err) {
                    store.showToast('Kamera perangkat tidak tersedia/diizinkan. Menggunakan mode simulasi biometrik.', 'warning');
                }
            };

            function stopCompanyCamera() {
                const video = document.getElementById('company-webcam-video');
                const btn = document.getElementById('btn-company-camera');
                if (companyStream) {
                    companyStream.getTracks().forEach((t) => t.stop());
                    companyStream = null;
                }
                if (video) {
                    video.srcObject = null;
                    video.classList.add('d-none');
                }
                if (btn) {
                    btn.innerHTML = '<i class="fa fa-camera" aria-hidden="true"></i><span>Aktifkan Kamera</span>';
                }
            }

            window.startFaceVerification = function() {
                const btn = document.getElementById('btn-start-face-scan');
                const wrapper = document.getElementById('face-progress-wrapper');
                const bar = document.getElementById('face-progress-bar');
                const pctText = document.getElementById('face-progress-pct');
                const statusText = document.getElementById('face-scan-status-text');

                btn.disabled = true;
                wrapper.classList.remove('d-none');
                statusText.textContent = 'Menganalisis Kontur Wajah...';

                let progress = 0;
                if (faceProgressInterval) {
                    clearInterval(faceProgressInterval);
                }
                faceProgressInterval = setInterval(function() {
                    progress += 10;
                    bar.style.width = `${progress}%`;
                    bar.setAttribute('aria-valuenow', String(progress));
                    pctText.textContent = `${progress}%`;

                    if (progress === 50) {
                        statusText.textContent = 'Memverifikasi Database Biometrik HRIS...';
                    }

                    if (progress >= 100) {
                        clearInterval(faceProgressInterval);
                        faceProgressInterval = null;
                        completeFaceScanAndGenerateQR();
                    }
                }, 130);
            };

            function completeFaceScanAndGenerateQR() {
                const selectVal = document.getElementById('modal-employee-select').value;
                const [nik, name] = selectVal.split('|');
                const mode = activeModalMode;
                const timeInfo = store.formatDateTimeNow();
                const randomCode = Math.floor(1000 + Math.random() * 9000);
                const token = `TMI-QR-${timeInfo.dateStamp}-${randomCode}`;

                appState.activeQR = {
                    token,
                    type: mode,
                    employeeNik: nik,
                    employeeName: name,
                    createdAt: timeInfo.timeOnly,
                    scanned: false,
                };

                appState.attendanceLogs.unshift({
                    time: timeInfo.fullTime,
                    nik,
                    name,
                    type: mode,
                    token,
                    status: 'QR Aktif (Menunggu Scan)',
                });

                store.saveState(appState);
                renderCompanyLogs();
                syncActiveQrIndicator();

                document.getElementById('modal-step-title').textContent = 'QR Code Presensi Siap Di-scan';
                document.getElementById('modal-step-1-face').classList.add('d-none');
                document.getElementById('modal-step-2-qr').classList.remove('d-none');
                document.getElementById('qr-verified-employee').textContent = `${name} (${nik})`;
                document.getElementById('qr-token-display').textContent = token;

                const pill = document.getElementById('qr-mode-pill');
                const meta = store.getModeMeta(mode);
                pill.textContent = mode.toUpperCase();
                pill.className = `prs-badge ${meta.badgeClass}`;

                const qrContainer = document.getElementById('qrcode-container');
                const qrPayload = JSON.stringify({
                    company: 'PT. Tanjung Mulia Informatika',
                    token,
                    type: mode,
                    nik,
                    name,
                });
                store.renderQrCode(qrContainer, qrPayload);

                let secondsLeft = 60;
                const countdownEl = document.getElementById('qr-countdown');
                countdownEl.textContent = String(secondsLeft);
                if (qrCountdownInterval) {
                    clearInterval(qrCountdownInterval);
                }
                qrCountdownInterval = setInterval(function() {
                    secondsLeft -= 1;
                    if (secondsLeft <= 0) {
                        clearInterval(qrCountdownInterval);
                        qrCountdownInterval = null;
                        countdownEl.textContent = '0';
                    } else {
                        countdownEl.textContent = String(secondsLeft);
                    }
                }, 1000);

                store.showToast(`Wajah ${name} terverifikasi! QR Presensi ${mode} diterbitkan.`, 'success');
            }

            window.copyActiveQrToken = function() {
                const token = appState.activeQR ? appState.activeQR.token : '';
                if (!token) {
                    return;
                }
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(token).then(function() {
                        store.showToast(`Token ${token} disalin. Silakan scan melalui akun Pekerja/Karyawan.`, 'info');
                    }).catch(function() {
                        store.showToast(`Token QR aktif: ${token}`, 'info');
                    });
                } else {
                    store.showToast(`Token QR aktif: ${token}`, 'info');
                }
            };

            function renderCompanyLogs() {
                const latestState = store.loadState();
                appState.attendanceLogs = latestState.attendanceLogs;
                appState.activeQR = latestState.activeQR;

                const companyTbody = document.getElementById('company-log-tbody');
                const companyFullTbody = document.getElementById('company-full-log-tbody');
                document.getElementById('company-log-count').textContent = `${appState.attendanceLogs.length} Data`;

                companyTbody.innerHTML = appState.attendanceLogs.map(function(row) {
                    const meta = store.getModeMeta(row.type);
                    const statusBadge = row.status.includes('Menunggu') ? 'prs-badge-warning' : 'prs-badge-success';
                    return `
                        <tr>
                            <td class="text-nowrap font-weight-bold">${store.escapeHtml(row.time)}</td>
                            <td>
                                <strong style="color:#12356a;">${store.escapeHtml(row.name)}</strong>
                                <div class="text-muted" style="font-size:11px;">${store.escapeHtml(row.nik)}</div>
                            </td>
                            <td>
                                <span class="prs-badge ${meta.badgeClass}">${store.escapeHtml(row.type)}</span>
                            </td>
                            <td class="prs-token">${store.escapeHtml(row.token)}</td>
                            <td>
                                <span class="prs-badge ${statusBadge}">${store.escapeHtml(row.status)}</span>
                            </td>
                        </tr>`;
                }).join('');

                companyFullTbody.innerHTML = appState.attendanceLogs.map(function(row) {
                    const meta = store.getModeMeta(row.type);
                    const statusBadge = row.status.includes('Menunggu') ? 'prs-badge-warning' : 'prs-badge-success';
                    return `
                        <tr>
                            <td class="text-nowrap font-weight-bold">${store.escapeHtml(row.time)}</td>
                            <td>
                                <strong style="color:#12356a;">${store.escapeHtml(row.name)}</strong>
                                <span class="text-muted ml-1" style="font-size:12px;">(${store.escapeHtml(row.nik)})</span>
                            </td>
                            <td>
                                <span class="prs-badge ${meta.badgeClass}">${store.escapeHtml(row.type)}</span>
                            </td>
                            <td>Face Recognition + QR</td>
                            <td>
                                <span class="prs-badge ${statusBadge}">${store.escapeHtml(row.status)}</span>
                            </td>
                        </tr>`;
                }).join('');
            }
        })();
    </script>
@endpush
