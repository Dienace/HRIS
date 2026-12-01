@extends('partials.layout')

@section('title', 'Dashboard HR')
@section('header_title', 'Dashboard Admin HR')

@push('styles')
<style>
    .hr-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        background: linear-gradient(135deg, #073780 0%, #103d98 100%);
        color: #fff !important;
        border-radius: 6px;
        padding: 20px 24px;
        margin-bottom: 20px;
    }

    .hr-hero h2 {
        color: #fff !important;
        font-size: 20px;
        font-weight: 700;
        margin: 0 0 6px;
    }

    .hr-hero p {
        color: rgba(255, 255, 255, .86);
        font-size: 13px;
        margin: 0;
    }

    .hr-hero-meta {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 6px;
        font-size: 12px;
        color: rgba(255, 255, 255, .9);
    }

    .hr-role-pill {
        background: #ffcc16;
        color: #073780;
        font-weight: 700;
        font-size: 11px;
        padding: 4px 10px;
        border-radius: 999px;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .hr-stat-card {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        height: 100%;
        border-left: 4px solid #073780;
    }

    .hr-stat-card.accent-gold {
        border-left-color: #dba800;
    }

    .hr-stat-card.accent-green {
        border-left-color: #176b36;
    }

    .hr-stat-card.accent-red {
        border-left-color: #9d2028;
    }

    .hr-stat-label {
        font-size: 12px;
        font-weight: 600;
        color: #78818b;
        text-transform: uppercase;
        letter-spacing: .03em;
        margin-bottom: 6px;
    }

    .hr-stat-value {
        font-size: 28px;
        font-weight: 700;
        color: #12356a;
        line-height: 1.15;
        margin-bottom: 4px;
    }

    .hr-stat-sub {
        font-size: 12px;
        color: #78818b;
    }

    .hr-stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        background: #f0f4fa;
        color: #073780;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .hr-section-title {
        font-size: 15px;
        font-weight: 700;
        color: #12356a;
        margin: 0 0 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .hr-summary-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .hr-summary-list li {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #eef1f5;
        font-size: 13px;
        color: #55595e;
    }

    .hr-summary-list li:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .hr-summary-list strong {
        color: #12356a;
        font-size: 14px;
    }

    .hr-badge {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
    }

    .hr-badge-success {
        background: #e8f7ed;
        color: #176b36;
    }

    .hr-badge-warning {
        background: #fff6db;
        color: #8a6400;
    }

    .hr-badge-danger {
        background: #fdebec;
        color: #9d2028;
    }

    .hr-badge-info {
        background: #e9f1ff;
        color: #073780;
    }

    @media (max-width: 767.98px) {
        .hr-hero-meta {
            align-items: flex-start;
        }
    }
</style>
@endpush

@section('content')
    <div class="page-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('hr.dashboard') }}">HRIS</a></li>
                <li class="breadcrumb-item active" aria-current="page">Dashboard HR</li>
            </ol>
        </nav>
    </div>

    <div class="hr-hero">
        <div>
            <h2>Selamat datang, {{ auth()->user()->name }}</h2>
            <p>Ringkasan data kepegawaian, absensi harian, lembur, dan pinjaman karyawan PT. Tanjung Mulia Informatika.</p>
        </div>
        <div class="hr-hero-meta">
            <span class="hr-role-pill">{{ auth()->user()->roleLabel() }}</span>
            <span>{{ now()->translatedFormat('l, d F Y') }}</span>
            @if (auth()->user()->last_login_at)
                <span>Login terakhir: {{ auth()->user()->last_login_at->format('d/m/Y H:i') }}</span>
            @endif
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="page-card hr-stat-card">
                <div>
                    <div class="hr-stat-label">Karyawan Aktif</div>
                    <div class="hr-stat-value">{{ $stats['total_karyawan_aktif'] }}</div>
                    <div class="hr-stat-sub">{{ $stats['total_wajah_terdaftar'] }} wajah terdaftar</div>
                </div>
                <span class="hr-stat-icon" aria-hidden="true"><i class="fa fa-users"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="page-card hr-stat-card accent-green">
                <div>
                    <div class="hr-stat-label">Hadir Hari Ini</div>
                    <div class="hr-stat-value">{{ $stats['hadir_hari_ini'] }}</div>
                    <div class="hr-stat-sub">{{ $stats['terlambat_hari_ini'] }} terlambat</div>
                </div>
                <span class="hr-stat-icon" aria-hidden="true"><i class="fa fa-calendar-check-o"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="page-card hr-stat-card accent-gold">
                <div>
                    <div class="hr-stat-label">Lembur Pending</div>
                    <div class="hr-stat-value">{{ $stats['lembur_pending'] }}</div>
                    <div class="hr-stat-sub">Menunggu persetujuan HR</div>
                </div>
                <span class="hr-stat-icon" aria-hidden="true"><i class="fa fa-clock-o"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="page-card hr-stat-card accent-red">
                <div>
                    <div class="hr-stat-label">Pinjaman Pending</div>
                    <div class="hr-stat-value">{{ $stats['pinjaman_pending'] }}</div>
                    <div class="hr-stat-sub">{{ $stats['pinjaman_berjalan'] }} pinjaman berjalan</div>
                </div>
                <span class="hr-stat-icon" aria-hidden="true"><i class="fa fa-credit-card"></i></span>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-lg-7">
            <div class="page-card h-100">
                <h3 class="hr-section-title">
                    <span>Daftar Karyawan Terbaru</span>
                    <span class="hr-badge hr-badge-info">{{ $karyawanTerbaru->count() }} Data</span>
                </h3>
                <div class="table-wrap">
                    <table class="table table-sm table-hover mb-0">
                        <thead>
                            <tr>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>Divisi / Jabatan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($karyawanTerbaru as $karyawan)
                                <tr>
                                    <td><strong>{{ $karyawan->nik }}</strong></td>
                                    <td>{{ $karyawan->nama_lengkap }}</td>
                                    <td>
                                        <div>{{ $karyawan->nama_divisi }}</div>
                                        <small class="text-muted">{{ $karyawan->nama_jabatan }}</small>
                                    </td>
                                    <td>
                                        <span class="hr-badge {{ $karyawan->status === 'aktif' ? 'hr-badge-success' : 'hr-badge-warning' }}">
                                            {{ ucfirst($karyawan->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">
                                        Belum ada data karyawan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="page-card h-100">
                <h3 class="hr-section-title">
                    <span>Ringkasan Organisasi &amp; Akun</span>
                </h3>
                <ul class="hr-summary-list">
                    <li>
                        <span>Divisi Aktif</span>
                        <strong>{{ $stats['total_divisi_aktif'] }}</strong>
                    </li>
                    <li>
                        <span>Jabatan Aktif</span>
                        <strong>{{ $stats['total_jabatan_aktif'] }}</strong>
                    </li>
                    <li>
                        <span>Akun Admin HR Aktif</span>
                        <strong>{{ $stats['user_admin_hr'] }}</strong>
                    </li>
                    <li>
                        <span>Akun Perusahaan Aktif</span>
                        <strong>{{ $stats['user_perusahaan'] }}</strong>
                    </li>
                    <li>
                        <span>Akun Karyawan Aktif</span>
                        <strong>{{ $stats['user_karyawan'] }}</strong>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="page-card">
        <h3 class="hr-section-title">
            <span>Monitoring Absensi Hari Ini</span>
            <span class="text-muted" style="font-size: 12px; font-weight: 400;">{{ now()->format('d M Y') }}</span>
        </h3>
        <div class="table-wrap">
            <table class="table table-sm table-hover mb-0">
                <thead>
                    <tr>
                        <th>NIK</th>
                        <th>Nama Karyawan</th>
                        <th>Divisi</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($absensiHariIni as $absensi)
                        <tr>
                            <td>{{ $absensi->nik }}</td>
                            <td>{{ $absensi->nama_lengkap }}</td>
                            <td>{{ $absensi->nama_divisi }}</td>
                            <td>{{ $absensi->jam_masuk ?? '-' }}</td>
                            <td>{{ $absensi->jam_pulang ?? '-' }}</td>
                            <td>
                                @php($statusClass = match ($absensi->status) {
                                    'hadir' => 'hr-badge-success',
                                    'terlambat' => 'hr-badge-warning',
                                    'alfa' => 'hr-badge-danger',
                                    default => 'hr-badge-info',
                                })
                                <span class="hr-badge {{ $statusClass }}">
                                    {{ ucfirst($absensi->status) }}
                                    @if ($absensi->status === 'terlambat' && $absensi->menit_terlambat > 0)
                                        ({{ $absensi->menit_terlambat }}m)
                                    @endif
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">
                                Belum ada data absensi hari ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
