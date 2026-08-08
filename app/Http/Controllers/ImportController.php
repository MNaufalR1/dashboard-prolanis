<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Import;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportController extends Controller
{
    public function index()
    {
        return view('imports.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required',
            'file'  => 'required|mimes:xlsx,xls'
        ]);

        $tahun = $request->tahun;
        $file  = $request->file('file');

        $spreadsheet = IOFactory::load($file->getRealPath());

        $totalImport = 0;
        $hasilImport = [];

        foreach ($spreadsheet->getWorksheetIterator() as $sheet) {

            $namaSheet = strtoupper(trim($sheet->getTitle()));

            // Lewati sheet PAYMENTLIST
            if ($namaSheet == 'PAYMENTLIST') {
                continue;
            }

            // Tentukan bulan dari nama sheet
            $bulan = '';

            if (str_contains($namaSheet, 'JANUARI')) {
                $bulan = 'Januari';
            } elseif (str_contains($namaSheet, 'FEBRUARI')) {
                $bulan = 'Februari';
            } elseif (str_contains($namaSheet, 'MARET')) {
                $bulan = 'Maret';
            } elseif (str_contains($namaSheet, 'APRIL')) {
                $bulan = 'April';
            } elseif (str_contains($namaSheet, 'MEI')) {
                $bulan = 'Mei';
            } elseif (str_contains($namaSheet, 'JUNI')) {
                $bulan = 'Juni';
            } elseif (str_contains($namaSheet, 'JULI')) {
                $bulan = 'Juli';
            } elseif (str_contains($namaSheet, 'AGUSTUS')) {
                $bulan = 'Agustus';
            } elseif (str_contains($namaSheet, 'SEPTEMBER')) {
                $bulan = 'September';
            } elseif (str_contains($namaSheet, 'OKTOBER')) {
                $bulan = 'Oktober';
            } elseif (str_contains($namaSheet, 'NOVEMBER')) {
                $bulan = 'November';
            } elseif (str_contains($namaSheet, 'DESEMBER')) {
                $bulan = 'Desember';
            }

            if ($bulan == '') {
                continue;
            }

            $periode = $bulan . ' ' . $tahun;

            /*
            |--------------------------------------------------------------------------
            | Jika periode sudah pernah diimport,
            | hapus data lama terlebih dahulu
            |--------------------------------------------------------------------------
            */

            $importLama = Import::where('periode', $periode)->get();

            foreach ($importLama as $oldImport) {

                Claim::where('import_id', $oldImport->id)->delete();

                $oldImport->delete();
            }

            /*
            |--------------------------------------------------------------------------
            | Buat import baru
            |--------------------------------------------------------------------------
            */

            $import = Import::create([
                'nama_file'      => $file->getClientOriginalName(),
                'periode'        => $periode,
                'tanggal_import' => now(),
                'jumlah_data'    => 0,
                'status_import'  => 'Berhasil'
            ]);

            $rows = $sheet->toArray();

            $jumlahData = 0;
            $fktp = '';

            foreach ($rows as $index => $row) {

                // Lewati header
                if ($index < 4) {
                    continue;
                }

                $row = array_pad($row, 12, '');

                // Lewati baris kosong
                if (
                    empty(trim((string) $row[0])) &&
                    empty(trim((string) $row[2]))
                ) {
                    continue;
                }

                // Lewati TOTAL
                if (str_contains(strtoupper((string) $row[0]), 'TOTAL')) {
                    continue;
                }

                // Simpan nama FKTP terakhir
                if (!empty(trim((string) $row[1]))) {
                    $fktp = trim((string) $row[1]);
                }

                Claim::create([
                    'import_id'       => $import->id,
                    'fktp'            => $fktp,
                    'nama_desa'       => trim((string) $row[2]),
                    'jumlah_lapangan' => (int) $row[3],
                    'jumlah_terklaim' => (int) $row[4],
                    'gagal_klaim'     => (int) $row[5],

                    'harga' => (float) preg_replace(
                        '/[^0-9]/',
                        '',
                        (string) $row[10]
                    ),

                    'fee_terbayar' => (float) preg_replace(
                        '/[^0-9]/',
                        '',
                        (string) $row[11]
                    ),
                ]);

                $jumlahData++;
            }

            $import->update([
                'jumlah_data' => $jumlahData
            ]);

            $totalImport += $jumlahData;

            $hasilImport[] = "{$periode} : {$jumlahData} data";
        }

        $pesan = "Import berhasil.<br><br>";

        foreach ($hasilImport as $hasil) {
            $pesan .= "✔ {$hasil}<br>";
        }

        $pesan .= "<br><strong>Total : {$totalImport} data</strong>";

        return redirect()
            ->route('import.index')
            ->with('success', $pesan);
    }
}