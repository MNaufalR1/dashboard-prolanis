<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Import;
use Illuminate\Http\Request;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | EXPORT EXCEL
    |--------------------------------------------------------------------------
    */

    public function exportClaimsExcel(Request $request)
    {
        $query = Claim::query();

        // Filter Periode
        if ($request->filled('periode')) {

            $importId = Import::where('periode', $request->periode)
                ->latest('id')
                ->value('id');

            if ($importId) {
                $query->where('import_id', $importId);
            }
        }

        // Filter FKTP
        if ($request->filled('fktp')) {

            $query->where('fktp', $request->fktp);
        }

        // Search
        if ($request->filled('search')) {

            $query->where('nama_desa', 'like', '%' . $request->search . '%');
        }

        $claims = $query
            ->orderBy('fktp')
            ->orderBy('nama_desa')
            ->get();

        $spreadsheet = new Spreadsheet();

        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('Data Klaim');

        // ==========================
        // Judul
        // ==========================

        $sheet->mergeCells('A1:H1');
        $sheet->mergeCells('A2:H2');
        $sheet->mergeCells('A3:H3');

        $sheet->setCellValue('A1', 'DASHBOARD MONITORING KLAIM PROLANIS');
        $sheet->setCellValue('A2', 'FORTUNA LAB');
        $sheet->setCellValue(
            'A3',
            'Tanggal Export : ' . now()->format('d F Y H:i')
        );

        $sheet->getStyle('A1:H3')
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->getStyle('A1')
            ->getFont()
            ->setBold(true)
            ->setSize(18);

        $sheet->getStyle('A2')
            ->getFont()
            ->setBold(true)
            ->setSize(13);

        // ==========================
        // Header
        // ==========================

        $headers = [

            'No',
            'FKTP',
            'Nama Desa',
            'Jumlah Lapangan',
            'Jumlah Klaim',
            'Gagal Klaim',
            'Harga',
            'Fee Terbayar'

        ];

        $headerRow = 5;

        foreach ($headers as $i => $header) {

            $column = chr(65 + $i);

            $sheet->setCellValue($column . $headerRow, $header);

        }

        $sheet->getStyle('A5:H5')
            ->getFont()
            ->setBold(true);

        $sheet->getStyle('A5:H5')
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('0D6EFD');

        $sheet->getStyle('A5:H5')
            ->getFont()
            ->getColor()
            ->setARGB('FFFFFF');

        // ==========================
        // Isi
        // ==========================

        $row = 6;

        $no = 1;

        foreach ($claims as $claim) {

            $sheet->setCellValue("A$row", $no++);
            $sheet->setCellValue("B$row", $claim->fktp);
            $sheet->setCellValue("C$row", $claim->nama_desa);
            $sheet->setCellValue("D$row", $claim->jumlah_lapangan);
            $sheet->setCellValue("E$row", $claim->jumlah_terklaim);
            $sheet->setCellValue("F$row", $claim->gagal_klaim);
            $sheet->setCellValue("G$row", $claim->harga);
            $sheet->setCellValue("H$row", $claim->fee_terbayar);

            $row++;
        }

        // Rupiah

        $sheet->getStyle("G6:H$row")
            ->getNumberFormat()
            ->setFormatCode('#,##0');

        // Border

        $sheet->getStyle("A5:H" . ($row - 1))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        // Auto Width

        foreach (range('A', 'H') as $column) {

            $sheet->getColumnDimension($column)
                ->setAutoSize(true);

        }

        $sheet->freezePane('A6');

        $writer = new Xlsx($spreadsheet);

        $filename = 'Data_Klaim_' . now()->format('Y-m-d_H-i-s') . '.xlsx';

        return response()->streamDownload(function () use ($writer) {

            $writer->save('php://output');

        }, $filename, [

            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT PDF
    |--------------------------------------------------------------------------
    */

    public function pdf(Request $request)
    {
        $query = Claim::query();

        // Filter Periode
        if ($request->filled('periode')) {

            $importId = Import::where('periode', $request->periode)
                ->latest('id')
                ->value('id');

            if ($importId) {
                $query->where('import_id', $importId);
            }
        }

        // Filter FKTP
        if ($request->filled('fktp')) {

            $query->where('fktp', $request->fktp);
        }

        // Search
        if ($request->filled('search')) {

            $query->where('nama_desa', 'like', '%' . $request->search . '%');
        }

        $claims = $query
            ->orderBy('fktp')
            ->orderBy('nama_desa')
            ->get();

        $periode = $request->periode ?? 'Semua Periode';

        $pdf = Pdf::loadView(
            'reports.claims_pdf',
            compact(
                'claims',
                'periode'
            )
        );

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download(
            'Laporan_Klaim_Prolanis.pdf'
        );
    }
}