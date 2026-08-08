<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Import;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    public function index(Request $request)
    {
        $query = Claim::query();

        // ===============================
        // Filter Periode
        // ===============================
        if ($request->filled('periode')) {

            $importId = Import::where('periode', $request->periode)
                ->latest('id')
                ->value('id');

            if ($importId) {
                $query->where('import_id', $importId);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        // ===============================
        // Filter FKTP
        // ===============================
        if ($request->filled('fktp')) {

            $query->where('fktp', $request->fktp);
        }

        // ===============================
        // Search Nama Desa
        // ===============================
        if ($request->filled('search')) {

            $query->where('nama_desa', 'like', '%' . $request->search . '%');
        }

        // ===============================
        // Data Klaim
        // ===============================
        $claims = $query
            ->orderBy('fktp')
            ->orderBy('nama_desa')
            ->paginate(10)
            ->withQueryString();

        // ===============================
        // List FKTP
        // ===============================
        $fktps = Claim::query()
            ->whereNotNull('fktp')
            ->where('fktp', '<>', '')
            ->distinct()
            ->orderBy('fktp')
            ->pluck('fktp');

        // ===============================
        // List Periode
        // ===============================
        $periodeList = Import::query()
            ->distinct()
            ->orderBy('periode')
            ->pluck('periode');

        return view('claims.index', compact(
            'claims',
            'fktps',
            'periodeList'
        ));
    }
}