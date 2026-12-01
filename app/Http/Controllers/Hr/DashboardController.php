<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the HR admin dashboard overview.
     */
    public function index(): View
    {
        $today = now()->toDateString();

        $totalKaryawanAktif = DB::table('karyawans')
            ->whereNull('deleted_at')
            ->where('status', 'aktif')
            ->count();

        $totalWajahTerdaftar = DB::table('karyawans')
            ->whereNull('deleted_at')
            ->where('status', 'aktif')
            ->where('wajah_terdaftar', true)
            ->count();

        $totalDivisiAktif = DB::table('divisis')
            ->whereNull('deleted_at')
            ->where('is_active', true)
            ->count();

        $totalJabatanAktif = DB::table('jabatans')
            ->whereNull('deleted_at')
            ->where('is_active', true)
            ->count();

        $hadirHariIni = DB::table('absensis')
            ->whereDate('tanggal', $today)
            ->whereIn('status', ['hadir', 'terlambat'])
            ->count();

        $terlambatHariIni = DB::table('absensis')
            ->whereDate('tanggal', $today)
            ->where('status', 'terlambat')
            ->count();

        $lemburPending = DB::table('lemburs')
            ->whereNull('deleted_at')
            ->where('status', 'pending')
            ->count();

        $pinjamanPending = DB::table('pinjamans')
            ->whereNull('deleted_at')
            ->where('status', 'pending')
            ->count();

        $pinjamanBerjalan = DB::table('pinjamans')
            ->whereNull('deleted_at')
            ->where('status', 'berjalan')
            ->count();

        $userRolesCount = DB::table('users')
            ->whereNull('deleted_at')
            ->where('is_active', true)
            ->select('role', DB::raw('COUNT(*) as total'))
            ->groupBy('role')
            ->pluck('total', 'role');

        $karyawanTerbaru = DB::table('karyawans')
            ->join('divisis', 'karyawans.divisi_id', '=', 'divisis.id')
            ->join('jabatans', 'karyawans.jabatan_id', '=', 'jabatans.id')
            ->whereNull('karyawans.deleted_at')
            ->orderByDesc('karyawans.tanggal_masuk')
            ->orderByDesc('karyawans.id')
            ->limit(5)
            ->get([
                'karyawans.nik',
                'karyawans.nama_lengkap',
                'karyawans.status_kerja',
                'karyawans.status',
                'karyawans.wajah_terdaftar',
                'divisis.nama as nama_divisi',
                'jabatans.nama as nama_jabatan',
            ]);

        $absensiHariIni = DB::table('absensis')
            ->join('karyawans', 'absensis.karyawan_id', '=', 'karyawans.id')
            ->join('divisis', 'karyawans.divisi_id', '=', 'divisis.id')
            ->whereDate('absensis.tanggal', $today)
            ->orderByDesc('absensis.jam_masuk')
            ->limit(8)
            ->get([
                'karyawans.nik',
                'karyawans.nama_lengkap',
                'divisis.nama as nama_divisi',
                'absensis.jam_masuk',
                'absensis.jam_pulang',
                'absensis.status',
                'absensis.menit_terlambat',
            ]);

        return view('hr.dashboard', [
            'stats' => [
                'total_karyawan_aktif' => $totalKaryawanAktif,
                'total_wajah_terdaftar' => $totalWajahTerdaftar,
                'total_divisi_aktif' => $totalDivisiAktif,
                'total_jabatan_aktif' => $totalJabatanAktif,
                'hadir_hari_ini' => $hadirHariIni,
                'terlambat_hari_ini' => $terlambatHariIni,
                'lembur_pending' => $lemburPending,
                'pinjaman_pending' => $pinjamanPending,
                'pinjaman_berjalan' => $pinjamanBerjalan,
                'user_admin_hr' => (int) ($userRolesCount[User::ROLE_ADMIN_HR] ?? 0),
                'user_perusahaan' => (int) ($userRolesCount[User::ROLE_PERUSAHAAN] ?? 0),
                'user_karyawan' => (int) ($userRolesCount[User::ROLE_KARYAWAN] ?? 0),
            ],
            'karyawanTerbaru' => $karyawanTerbaru,
            'absensiHariIni' => $absensiHariIni,
        ]);
    }
}
