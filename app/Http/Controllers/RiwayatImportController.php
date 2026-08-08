<?php

namespace App\Http\Controllers;

use App\Models\Import;

class RiwayatImportController extends Controller
{
    public function index()
    {
        $imports = Import::orderBy('tanggal_import', 'desc')
                         ->paginate(10);

        return view('riwayat.index', compact('imports'));
    }
}