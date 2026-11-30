<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        if (! auth()->user()->isAdmin()) {
            return view('dashboard', [
                'totalSiswa' => Siswa::count(),
                'totalJenisObat' => Obat::count(),
                'kunjunganHariIni' => Kunjungan::whereDate('tanggal_kunjungan', today())->count(),
            ]);
        }

        // ── Core Stats ──
        $totalSiswa        = Siswa::count();
        $totalSiswaLK      = Siswa::where('jenis_kelamin', 'Laki-laki')->count();
        $totalSiswaPR      = Siswa::where('jenis_kelamin', 'Perempuan')->count();
        $totalJenisObat    = Obat::count();
        $totalStokObat     = (int) Obat::sum('jumlah_stok');
        $totalKunjungan    = Kunjungan::count();
        $kunjunganHariIni  = Kunjungan::whereDate('tanggal_kunjungan', today())->count();
        $kunjunganMingguIni = Kunjungan::whereBetween('tanggal_kunjungan', [
            now()->startOfWeek(), now()->endOfWeek(),
        ])->count();
        $kunjunganBulanIni = Kunjungan::whereMonth('tanggal_kunjungan', now()->month)
            ->whereYear('tanggal_kunjungan', now()->year)
            ->count();

        // ── Alert widgets ──
        $obatMenipis = Obat::where('jumlah_stok', '<=', 10)
            ->orderBy('jumlah_stok')
            ->get();

        $obatKadaluarsa = Obat::whereDate('tanggal_kadaluarsa', '<=', now()->addDays(30))
            ->orderBy('tanggal_kadaluarsa')
            ->get();

        // ── Chart: Kunjungan per hari (7 hari terakhir) ──
        $kunjunganHarian = collect(range(6, 0))->map(function ($daysAgo) {
            $date = now()->subDays($daysAgo);
            return [
                'label' => $date->translatedFormat('D d/m'),
                'count' => Kunjungan::whereDate('tanggal_kunjungan', $date->toDateString())->count(),
            ];
        });

        // ── Chart: Kunjungan per bulan (6 bulan terakhir) ──
        $kunjunganBulanan = collect(range(5, 0))->map(function ($monthsAgo) {
            $date = now()->subMonths($monthsAgo);
            return [
                'label' => $date->translatedFormat('M Y'),
                'count' => Kunjungan::whereMonth('tanggal_kunjungan', $date->month)
                    ->whereYear('tanggal_kunjungan', $date->year)
                    ->count(),
            ];
        });

        // ── Chart: Distribusi keluhan / obat terlaris ──
        $obatTerlaris = Obat::withCount('kunjungan')
            ->orderByDesc('kunjungan_count')
            ->take(6)
            ->get();

        // ── Chart: Siswa per jurusan ──
        $siswaPerJurusan = Siswa::select('jurusan', DB::raw('COUNT(*) as total'))
            ->groupBy('jurusan')
            ->orderByDesc('total')
            ->get();

        // ── Chart: Siswa per kelas ──
        $siswaPerKelas = Siswa::select('kelas', DB::raw('COUNT(*) as total'))
            ->groupBy('kelas')
            ->orderByDesc('total')
            ->get();

        // ── Recent activity ──
        $kunjunganTerbaru = Kunjungan::with(['siswa', 'obat'])
            ->latest('tanggal_kunjungan')
            ->latest('id')
            ->take(7)
            ->get();

        // ── Stok obat overview (for progress bars) ──
        $obatStok = Obat::orderByDesc('jumlah_stok')->get();
        $stokMax  = $obatStok->max('jumlah_stok') ?: 1;

        return view('dashboard', compact(
            'totalSiswa', 'totalSiswaLK', 'totalSiswaPR',
            'totalJenisObat', 'totalStokObat',
            'totalKunjungan', 'kunjunganHariIni', 'kunjunganMingguIni', 'kunjunganBulanIni',
            'obatMenipis', 'obatKadaluarsa',
            'kunjunganHarian', 'kunjunganBulanan',
            'obatTerlaris',
            'siswaPerJurusan', 'siswaPerKelas',
            'kunjunganTerbaru',
            'obatStok', 'stokMax'
        ));
    }
}
