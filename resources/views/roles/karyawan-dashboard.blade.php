@extends('partials.layout')

@php($activeTab = $initialTab ?? request()->query('tab', 'beranda'))
@php($activeTab = in_array($activeTab, ['beranda', 'scan', 'profil'], true) ? $activeTab : 'beranda')
@php($userName = auth()->user()->name)
@php($initials = collect(explode(' ', trim($userName)))->filter()->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))->take(2)->implode(''))
@php($initials = $initials !== '' ? $initials : 'KR')

@section('title', 'Beranda Pekerja')
@section('header_title', 'Portal Presensi Pekerja')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/presensi.css') }}">
@endpush

@section('sidebar')
    <button type="button" id="nav-pekerja-beranda"
        class="md-nav-link {{ $activeTab === 'beranda' ? 'active' : '' }}"
        onclick="switchPekerjaTab('beranda')">
        <i class="fa fa-tachometer md-nav-icon" aria-hidden="true"></i>
        <span>Beranda Pekerja</span>
    </button>
    <button type="button" id="nav-pekerja-scan"
        class="md-nav-link {{ $activeTab === 'scan' ? 'active' : '' }}"
        onclick="switchPekerjaTab('scan')">
        <i class="fa fa-qrcode md-nav-icon" aria-hidden="true"></i>
        <span>Scan QR Presensi</span>
        <span class="md-nav-badge">Aksi</span>
    </button>
    <button type="button" id="nav-pekerja-profil"
        class="md-nav-link {{ $activeTab === 'profil' ? 'active' : '' }}"
        onclick="switchPekerjaTab('profil')">
        <i class="fa fa-user-circle md-nav-icon" aria-hidden="true"></i>
        <span>Profil Saya</span>
    </button>
@endsection

@section('content')
    <div id="toast-container" class="prs-toast-container" aria-live="polite"></div>

    <div class="page-header prs-page-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('karyawan.dashboard') }}">HRIS</a></li>
                <li class="breadcrumb-item active" id="karyawan-breadcrumb" aria-current="page">
                    @if ($activeTab === 'scan')
                        Scan QR Presensi Perusahaan
                    @elseif ($activeTab === 'profil')
                        Profil Karyawan
                    @else
                        Beranda Pekerja
                    @endif
                </li>
            </ol>
        </nav>
        <div id="worker-active-qr-pill" class="prs-active-qr-pill d-none">
            <span class="prs-pulse-dot" aria-hidden="true"></span>
            <span id="worker-active-qr-pill-text">QR Perusahaan Siap Di-scan</span>
        </div>
    </div>

    {{-- TAB 1: BERANDA PEKERJA --}}
    <div id="pekerja-tab-beranda" class="{{ $activeTab === 'beranda' ? '' : 'd-none' }}">
        <div class="prs-hero">
            <div class="prs-hero-main">
                <div class="prs-hero-tags">
                    <span class="prs-role-pill">PEKERJA AKTIF</span>
                    <span class="prs-hero-nik">NIK: EMP-0001 • Teknologi Informasi</span>
                </div>
                <h2>Selamat datang, {{ $userName }}</h2>
                <p class="mb-3">
                    Pantau status kehadiran harian Anda dan lakukan pemindaian QR Code dari terminal perusahaan untuk
                    mencatat presensi.
                </p>
                <button type="button" class="prs-btn-gold" onclick="switchPekerjaTab('scan')">
                    <i class="fa fa-qrcode" aria-hidden="true"></i>
                    <span>Aksi: Scan QR Perusahaan</span>
                </button>
            </div>
            <div class="prs-hero-meta">
                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
                <span class="prs-live-clock live-clock">--:--:-- WIB</span>
                <span style="opacity: 0.85;">Shift Reguler: 08:00 - 17:00 WIB</span>
            </div>
        </div>

        <div class="row mb-2">
            <div class="col-12 col-sm-6 col-xl-3 mb-3">
                <div class="page-card prs-stat-card">
                    <div>
                        <div class="prs-stat-label">Status Hari Ini</div>
                        <div class="prs-stat-value" id="worker-metric-status">Belum Absen</div>
                        <div class="prs-stat-sub" id="worker-metric-substatus">Silakan scan QR kantor</div>
                    </div>
                    <span class="prs-stat-icon" aria-hidden="true"><i class="fa fa-user-circle"></i></span>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3 mb-3">
                <div class="page-card prs-stat-card accent-green">
                    <div>
                        <div class="prs-stat-label">Jam Masuk</div>
                        <div class="prs-stat-value" id="worker-metric-checkin">-- : --</div>
                        <div class="prs-stat-sub">Toleransi s/d 08:15 WIB</div>
                    </div>
                    <span class="prs-stat-icon" aria-hidden="true"><i class="fa fa-calendar-check-o"></i></span>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3 mb-3">
                <div class="page-card prs-stat-card accent-gold">
                    <div>
                        <div class="prs-stat-label">Status Lembur</div>
                        <div class="prs-stat-value" id="worker-metric-overtime">Tidak Ada</div>
                        <div class="prs-stat-sub">Tercatat via QR Lembur</div>
                    </div>
                    <span class="prs-stat-icon" aria-hidden="true"><i class="fa fa-clock-o"></i></span>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3 mb-3">
                <div class="page-card prs-stat-card accent-red">
                    <div>
                        <div class="prs-stat-label">Kehadiran Bulan Ini</div>
                        <div class="prs-stat-value" id="worker-metric-total">21 Hari</div>
                        <div class="prs-stat-sub">0 terlambat bulan ini</div>
                    </div>
                    <span class="prs-stat-icon" aria-hidden="true"><i class="fa fa-trophy"></i></span>
                </div>
            </div>
        </div>

        <div class="page-card">
            <div class="prs-card-header">
                <div>
                    <h3>Riwayat Presensi Pribadi</h3>
                    <p>Catatan masuk, lembur, pulang, dan pulang lembur milik {{ $userName }}.</p>
                </div>
                <button type="button" class="prs-btn-soft" onclick="switchPekerjaTab('scan')">
                    <i class="fa fa-plus" aria-hidden="true"></i>
                    <span>Scan QR Sekarang</span>
                </button>
            </div>
            <div class="table-wrap">
                <table class="table table-sm table-hover prs-table mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal &amp; Jam</th>
                            <th>Jenis Presensi</th>
                            <th>Lokasi</th>
                            <th>Token QR</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="worker-log-tbody"></tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- TAB 2: SCAN QR PRESENSI --}}
    <div id="pekerja-tab-scan" class="{{ $activeTab === 'scan' ? '' : 'd-none' }}">
        <div class="page-card prs-scanner-card">
            <div class="prs-scanner-header">
                <div>
                    <span class="prs-role-pill">AKSI PEKERJA</span>
                    <h3>Scanner QR Presensi Perusahaan</h3>
                    <p>Arahkan kamera ke layar QR Code pada terminal Perusahaan.</p>
                </div>
                <span class="prs-scanner-header-icon" aria-hidden="true">
                    <i class="fa fa-qrcode"></i>
                </span>
            </div>

            <div class="prs-scanner-body">
                <div id="worker-qr-ready-banner" class="prs-qr-alert">
                    <div class="prs-qr-alert-info">
                        <span class="prs-qr-alert-icon" aria-hidden="true">
                            <i class="fa fa-check-circle"></i>
                        </span>
                        <div>
                            <p class="prs-qr-alert-title">QR Code Terminal Perusahaan Terdeteksi!</p>
                            <p id="worker-qr-ready-detail" class="prs-qr-alert-desc">
                                Jenis: <strong>Masuk</strong> • Token: <code class="prs-token">TMI-QR-20261201-8841</code>
                            </p>
                        </div>
                    </div>
                    <button type="button" class="prs-btn-navy" style="background: #176b36; border-color: #176b36;"
                        onclick="simulateWorkerScanQR()">
                        Scan QR Ini Sekarang
                    </button>
                </div>

                <div class="prs-camera-box">
                    <video id="worker-webcam-video" autoplay playsinline muted class="d-none"></video>

                    <div class="prs-qr-viewfinder">
                        <span class="prs-corner prs-corner-tl" aria-hidden="true"></span>
                        <span class="prs-corner prs-corner-tr" aria-hidden="true"></span>
                        <span class="prs-corner prs-corner-bl" aria-hidden="true"></span>
                        <span class="prs-corner prs-corner-br" aria-hidden="true"></span>
                        <div class="prs-scan-laser" aria-hidden="true"></div>

                        <i class="fa fa-qrcode mb-2" style="font-size: 38px; color: #4ade80;" aria-hidden="true"></i>
                        <span style="font-size: 12px; font-weight: 600;">
                            Posisikan QR Code Perusahaan di dalam kotak
                        </span>
                    </div>

                    <div class="prs-camera-caption">
                        <small>Enkripsi SHA-256 • Validasi Lokasi Kantor Pusat</small>
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row" style="gap: 10px;">
                    <button type="button" class="prs-btn-navy flex-fill" onclick="simulateWorkerScanQR()">
                        <i class="fa fa-check-circle" style="color: #ffcc16;" aria-hidden="true"></i>
                        <span>Proses &amp; Validasi Scan QR</span>
                    </button>
                    <button type="button" id="btn-worker-camera" class="prs-btn-outline" onclick="toggleWorkerCamera()">
                        <i class="fa fa-camera" aria-hidden="true"></i>
                        <span>Kamera Asli</span>
                    </button>
                </div>

                <div id="worker-scan-receipt" class="prs-receipt d-none">
                    <div class="prs-receipt-head">
                        <div class="d-flex align-items-center" style="gap: 10px;">
                            <span class="prs-stat-icon" style="background: #e8f7ed; color: #176b36;" aria-hidden="true">
                                <i class="fa fa-check"></i>
                            </span>
                            <div>
                                <h4 class="mb-0" style="font-size: 14px; font-weight: 700; color: #12356a;">
                                    Presensi Berhasil Dicatat!
                                </h4>
                                <small class="text-muted">Data tersinkronisasi ke HRIS PT. Tanjung Mulia Informatika</small>
                            </div>
                        </div>
                        <span id="receipt-badge" class="prs-badge prs-badge-success">MASUK</span>
                    </div>

                    <div class="prs-receipt-grid">
                        <div>
                            <small>Nama Pekerja</small>
                            <strong>{{ $userName }} (EMP-0001)</strong>
                        </div>
                        <div>
                            <small>Waktu Tercatat</small>
                            <strong id="receipt-time">-</strong>
                        </div>
                        <div>
                            <small>Token QR Terverifikasi</small>
                            <strong id="receipt-token" class="prs-token">-</strong>
                        </div>
                        <div>
                            <small>Metode Autentikasi</small>
                            <strong>Face Scan + Dynamic QR</strong>
                        </div>
                    </div>

                    <button type="button" class="prs-btn-outline w-100" onclick="switchPekerjaTab('beranda')">
                        Kembali ke Beranda Pekerja
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- TAB 3: PROFIL SAYA --}}
    <div id="pekerja-tab-profil" class="{{ $activeTab === 'profil' ? '' : 'd-none' }}">
        <div class="page-card prs-profile-card">
            <div class="prs-profile-cover">
                <span class="prs-role-pill">KARYAWAN TETAP</span>
            </div>

            <div class="prs-profile-body">
                <div class="prs-profile-top">
                    <div class="prs-profile-identity">
                        <div class="prs-profile-avatar">{{ $initials }}</div>
                        <div>
                            <h3 class="prs-profile-name">{{ $userName }}</h3>
                            <p class="prs-profile-role">Software Developer • Divisi Teknologi Informasi</p>
                        </div>
                    </div>
                    <span class="prs-badge prs-badge-success" style="padding: 6px 12px; font-size: 12px;">
                        <i class="fa fa-check-circle" aria-hidden="true"></i>
                        <span>Wajah Biometrik Terdaftar</span>
                    </span>
                </div>

                <div class="row pt-3" style="border-top: 1px solid #eef1f5;">
                    <div class="col-12 col-md-6 mb-3">
                        <div class="prs-detail-box">
                            <span class="prs-detail-label">Nomor Induk Karyawan (NIK)</span>
                            <div class="prs-detail-value">EMP-0001</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <div class="prs-detail-box">
                            <span class="prs-detail-label">Email Perusahaan</span>
                            <div class="prs-detail-value">budi.santoso@tanjungmulia.co.id</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <div class="prs-detail-box">
                            <span class="prs-detail-label">Divisi &amp; Jabatan</span>
                            <div class="prs-detail-value">Teknologi Informasi — Software Developer</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <div class="prs-detail-box">
                            <span class="prs-detail-label">Jadwal Kerja Reguler</span>
                            <div class="prs-detail-value">Senin - Jumat (08:00 - 17:00 WIB)</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3 mb-md-0">
                        <div class="prs-detail-box">
                            <span class="prs-detail-label">Kantor Penempatan</span>
                            <div class="prs-detail-value">Kantor Pusat — PT. Tanjung Mulia Informatika</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="prs-detail-box">
                            <span class="prs-detail-label">Status Kepegawaian</span>
                            <div class="prs-detail-value" style="color: #176b36;">Aktif</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('mobile_bottom_nav')
    <nav class="prs-bottom-nav" aria-label="Navigasi Portal Pekerja">
        <button type="button" id="bottom-nav-pekerja-beranda"
            class="prs-bottom-nav__item {{ $activeTab === 'beranda' ? 'active' : '' }}"
            onclick="switchPekerjaTab('beranda')">
            <span class="prs-bottom-nav__icon"><i class="fa fa-tachometer" aria-hidden="true"></i></span>
            <span class="prs-bottom-nav__label">Beranda</span>
        </button>
        <button type="button" id="bottom-nav-pekerja-scan"
            class="prs-bottom-nav__item {{ $activeTab === 'scan' ? 'active' : '' }}"
            onclick="switchPekerjaTab('scan')">
            <span class="prs-bottom-nav__icon">
                <i class="fa fa-qrcode" aria-hidden="true"></i>
                <span class="prs-bottom-nav__badge">Aksi</span>
            </span>
            <span class="prs-bottom-nav__label">Scan QR</span>
        </button>
        <button type="button" id="bottom-nav-pekerja-profil"
            class="prs-bottom-nav__item {{ $activeTab === 'profil' ? 'active' : '' }}"
            onclick="switchPekerjaTab('profil')">
            <span class="prs-bottom-nav__icon"><i class="fa fa-user-circle" aria-hidden="true"></i></span>
            <span class="prs-bottom-nav__label">Profil</span>
        </button>
    </nav>
@endsection

@push('scripts')
    <script src="{{ asset('js/presensi-static.js') }}"></script>
    <script>
        (function() {
            const store = window.HrisPresensi;
            const appState = store.loadState();
            let workerStream = null;

            document.addEventListener('DOMContentLoaded', function() {
                store.startLiveClocks();
                syncWorkerMetrics();
                renderWorkerLogs();
                updateWorkerQRBanner();
            });

            window.switchPekerjaTab = function(tab) {
                const titles = {
                    beranda: 'Beranda Pekerja',
                    scan: 'Scan QR Presensi Perusahaan',
                    profil: 'Profil Karyawan',
                };

                document.getElementById('pekerja-tab-beranda').classList.toggle('d-none', tab !== 'beranda');
                document.getElementById('pekerja-tab-scan').classList.toggle('d-none', tab !== 'scan');
                document.getElementById('pekerja-tab-profil').classList.toggle('d-none', tab !== 'profil');

                document.getElementById('nav-pekerja-beranda').classList.toggle('active', tab === 'beranda');
                document.getElementById('nav-pekerja-scan').classList.toggle('active', tab === 'scan');
                document.getElementById('nav-pekerja-profil').classList.toggle('active', tab === 'profil');

                const bottomBeranda = document.getElementById('bottom-nav-pekerja-beranda');
                const bottomScan = document.getElementById('bottom-nav-pekerja-scan');
                const bottomProfil = document.getElementById('bottom-nav-pekerja-profil');
                if (bottomBeranda) {
                    bottomBeranda.classList.toggle('active', tab === 'beranda');
                }
                if (bottomScan) {
                    bottomScan.classList.toggle('active', tab === 'scan');
                }
                if (bottomProfil) {
                    bottomProfil.classList.toggle('active', tab === 'profil');
                }

                document.getElementById('karyawan-breadcrumb').textContent = titles[tab] || 'Beranda Pekerja';

                if (tab === 'scan') {
                    updateWorkerQRBanner();
                } else {
                    stopWorkerCamera();
                }

                if (typeof window.closeMobileSidebar === 'function') {
                    window.closeMobileSidebar();
                }
            };

            function updateWorkerQRBanner() {
                const latest = store.loadState();
                appState.activeQR = latest.activeQR;
                const detail = document.getElementById('worker-qr-ready-detail');
                const topPill = document.getElementById('worker-active-qr-pill');
                const topPillText = document.getElementById('worker-active-qr-pill-text');

                if (appState.activeQR && !appState.activeQR.scanned) {
                    detail.innerHTML =
                        `Jenis: <strong>${store.escapeHtml(appState.activeQR.type)}</strong> • Token: <code class="prs-token">${store.escapeHtml(appState.activeQR.token)}</code>`;
                    topPill.classList.remove('d-none');
                    topPillText.textContent = `QR ${appState.activeQR.type} Aktif (${appState.activeQR.token})`;
                } else {
                    detail.innerHTML =
                        `Siap memindai QR Terminal Perusahaan (Token Demo: <code class="prs-token">${store.escapeHtml(appState.activeQR.token)}</code>)`;
                    topPill.classList.add('d-none');
                }
            }

            window.toggleWorkerCamera = async function() {
                const video = document.getElementById('worker-webcam-video');
                const btn = document.getElementById('btn-worker-camera');
                if (workerStream) {
                    stopWorkerCamera();
                    return;
                }
                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    store.showToast('Kamera tidak tersedia/diizinkan. Gunakan tombol "Proses & Validasi Scan QR".', 'warning');
                    return;
                }
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
                    workerStream = stream;
                    video.srcObject = stream;
                    video.classList.remove('d-none');
                    btn.innerHTML = '<i class="fa fa-video-camera" aria-hidden="true"></i><span>Matikan Kamera</span>';
                    store.showToast('Kamera pemindai QR aktif.', 'info');
                } catch (err) {
                    store.showToast('Kamera tidak tersedia/diizinkan. Gunakan tombol "Proses & Validasi Scan QR".', 'warning');
                }
            };

            function stopWorkerCamera() {
                const video = document.getElementById('worker-webcam-video');
                const btn = document.getElementById('btn-worker-camera');
                if (workerStream) {
                    workerStream.getTracks().forEach((t) => t.stop());
                    workerStream = null;
                }
                if (video) {
                    video.srcObject = null;
                    video.classList.add('d-none');
                }
                if (btn) {
                    btn.innerHTML = '<i class="fa fa-camera" aria-hidden="true"></i><span>Kamera Asli</span>';
                }
            }

            window.simulateWorkerScanQR = function() {
                const latest = store.loadState();
                appState.activeQR = latest.activeQR;
                appState.attendanceLogs = latest.attendanceLogs;
                appState.workerLogs = latest.workerLogs;
                appState.workerMetrics = latest.workerMetrics;

                const qr = appState.activeQR;
                const timeInfo = store.formatDateTimeNow();

                qr.scanned = true;

                const matchingCompanyLog = appState.attendanceLogs.find((item) => item.token === qr.token);
                if (matchingCompanyLog) {
                    matchingCompanyLog.status = 'Tercatat (Di-scan Pekerja)';
                } else {
                    appState.attendanceLogs.unshift({
                        time: timeInfo.fullTime,
                        nik: 'EMP-0001',
                        name: @json($userName),
                        type: qr.type,
                        token: qr.token,
                        status: 'Tercatat (Di-scan Pekerja)',
                    });
                }

                appState.workerLogs.unshift({
                    time: timeInfo.fullTime,
                    type: qr.type,
                    location: 'Kantor Pusat - PT. Tanjung Mulia Informatika',
                    token: qr.token,
                    status: 'Terverifikasi',
                });

                appState.workerMetrics.status = `Sudah ${qr.type}`;
                appState.workerMetrics.substatus = `Tercatat pukul ${timeInfo.timeOnly}`;
                if (qr.type === 'Masuk') {
                    appState.workerMetrics.checkin = timeInfo.timeOnly;
                    appState.workerMetrics.totalDays = 22;
                } else if (qr.type === 'Lembur' || qr.type === 'Pulang Lembur') {
                    appState.workerMetrics.overtime = qr.type;
                }

                store.saveState(appState);
                syncWorkerMetrics();
                renderWorkerLogs();
                updateWorkerQRBanner();

                const receipt = document.getElementById('worker-scan-receipt');
                receipt.classList.remove('d-none');
                document.getElementById('receipt-time').textContent = timeInfo.fullTime;
                document.getElementById('receipt-token').textContent = qr.token;

                const receiptBadge = document.getElementById('receipt-badge');
                const meta = store.getModeMeta(qr.type);
                receiptBadge.textContent = qr.type.toUpperCase();
                receiptBadge.className = `prs-badge ${meta.badgeClass}`;

                store.showToast(`Presensi "${qr.type}" berhasil di-scan dan dicatat!`, 'success');
            };

            function syncWorkerMetrics() {
                const metrics = appState.workerMetrics;
                document.getElementById('worker-metric-status').textContent = metrics.status;
                document.getElementById('worker-metric-substatus').textContent = metrics.substatus;
                document.getElementById('worker-metric-checkin').textContent = metrics.checkin;
                document.getElementById('worker-metric-overtime').textContent = metrics.overtime;
                document.getElementById('worker-metric-total').textContent = `${metrics.totalDays} Hari`;
            }

            function renderWorkerLogs() {
                const workerTbody = document.getElementById('worker-log-tbody');
                workerTbody.innerHTML = appState.workerLogs.map(function(row) {
                    const meta = store.getModeMeta(row.type);
                    return `
                        <tr>
                            <td class="text-nowrap font-weight-bold">${store.escapeHtml(row.time)}</td>
                            <td>
                                <span class="prs-badge ${meta.badgeClass}">${store.escapeHtml(row.type)}</span>
                            </td>
                            <td>${store.escapeHtml(row.location)}</td>
                            <td class="prs-token">${store.escapeHtml(row.token)}</td>
                            <td>
                                <span class="prs-badge prs-badge-success">
                                    <i class="fa fa-check" aria-hidden="true"></i>
                                    <span>${store.escapeHtml(row.status)}</span>
                                </span>
                            </td>
                        </tr>`;
                }).join('');
            }
        })();
    </script>
@endpush
