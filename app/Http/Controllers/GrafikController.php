<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use Illuminate\Support\Facades\DB;

class GrafikController extends Controller
{
    public function index()
    {
        $klaimPerFKTP = Claim::select(
                'fktp',
                DB::raw('SUM(jumlah_terklaim) as total')
            )
            ->groupBy('fktp')
            ->orderByDesc('total')
            ->get();

        $berhasil = Claim::sum('jumlah_terklaim');
        $gagal = Claim::sum('gagal_klaim');

        $feePerFKTP = Claim::select(
                'fktp',
                DB::raw('SUM(fee_terbayar) as total_fee')
            )
            ->groupBy('fktp')
            ->orderByDesc('total_fee')
            ->get();

        return view('grafik.index', compact(
            'klaimPerFKTP',
            'berhasil',
            'gagal',
            'feePerFKTP'
        ));
    }
}