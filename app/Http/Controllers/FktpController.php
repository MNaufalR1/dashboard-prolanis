<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Import;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FktpController extends Controller
{
    public function index(Request $request)
    {
        $query = Claim::query();

        // Hilangkan data FKTP kosong
        $query->whereNotNull('fktp')
              ->where('fktp', '<>', '');

        // Filter Periode
        if ($request->filled('periode')) {

            $importIds = Import::where('periode', $request->periode)
                ->pluck('id');

            $query->whereIn('import_id', $importIds);
        }

        // Search FKTP
        if ($request->filled('search')) {

            $query->where('fktp', 'like', '%' . $request->search . '%');
        }

        $fktps = $query
            ->select(
                'fktp',
                DB::raw('COUNT(DISTINCT nama_desa) as total_desa'),
                DB::raw('SUM(jumlah_terklaim) as total_klaim'),
                DB::raw('SUM(gagal_klaim) as total_gagal'),
                DB::raw('SUM(fee_terbayar) as total_fee')
            )
            ->groupBy('fktp')
            ->orderBy('fktp')
            ->paginate(10)
            ->withQueryString();

        $periodeList = Import::query()
            ->distinct()
            ->pluck('periode');

        return view('fktps.index', compact(
            'fktps',
            'periodeList'
        ));
    }

    public function show(Request $request, $fktp)
    {
        $query = Claim::where('fktp', $fktp);

        if ($request->filled('periode')) {

            $importIds = Import::where('periode', $request->periode)
                ->pluck('id');

            $query->whereIn('import_id', $importIds);
        }

        $claims = (clone $query)
            ->orderBy('nama_desa')
            ->paginate(15)
            ->withQueryString();

        $summary = (clone $query)
            ->select(
                DB::raw('COUNT(DISTINCT nama_desa) as total_desa'),
                DB::raw('SUM(jumlah_terklaim) as total_klaim'),
                DB::raw('SUM(gagal_klaim) as total_gagal'),
                DB::raw('SUM(fee_terbayar) as total_fee')
            )
            ->first();

        $periodeList = Import::query()
            ->distinct()
            ->pluck('periode');

        return view('fktps.show', compact(
            'claims',
            'summary',
            'fktp',
            'periodeList'
        ));
    }
}