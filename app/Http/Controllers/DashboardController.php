<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Import;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // ==========================
        // Daftar Periode
        // ==========================

        $daftarPeriode = Import::orderBy('id')
            ->pluck('periode');

        $periode = $request->periode;

        // ==========================
        // Query Data Claim
        // ==========================

        $query = Claim::query();

        if (!empty($periode)) {

            $importIds = Import::where('periode', $periode)
                ->pluck('id');

            $query->whereIn('import_id', $importIds);
        }

        // ==========================
        // Card Dashboard
        // ==========================

        $totalImport = empty($periode)
            ? Import::count()
            : Import::where('periode', $periode)->count();

        // Total peserta berhasil diklaim
        $totalKlaim = (clone $query)
            ->sum('jumlah_terklaim');

        // Total peserta lapangan
        $totalLapangan = (clone $query)
            ->sum('jumlah_lapangan');

        // Total peserta gagal
        $totalGagal = (clone $query)
            ->sum('gagal_klaim');

        // Jumlah FKTP
        $totalFKTP = (clone $query)
            ->distinct()
            ->count('fktp');

        // Jumlah Desa
        $totalDesa = (clone $query)
            ->distinct()
            ->count('nama_desa');

        // Total Fee
        $totalFee = (clone $query)
            ->sum('fee_terbayar');

        // ==========================
        // Grafik FKTP
        // ==========================

        $grafikFKTP = (clone $query)
            ->select(
                'fktp',
                DB::raw('SUM(jumlah_terklaim) as total')
            )
            ->groupBy('fktp')
            ->orderByDesc('total')
            ->get();

        // ==========================
        // Riwayat Import
        // ==========================

        $riwayatImport = empty($periode)
            ? Import::latest()->take(5)->get()
            : Import::where('periode', $periode)
                ->latest()
                ->get();

        return view('dashboard.index', compact(
            'periode',
            'daftarPeriode',
            'totalImport',
            'totalKlaim',
            'totalLapangan',
            'totalFKTP',
            'totalDesa',
            'totalGagal',
            'totalFee',
            'grafikFKTP',
            'riwayatImport'
        ));
    }
}