<?php

namespace App\Http\Controllers;
use App\Exports\MahasiswaExport;
use App\Models\Mahasiswa;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;


class ReportController extends Controller
{
    public function mahasiswaExcel()
    {
        return Excel::download(
            new MahasiswaExport,
            'laporan-mahasiswa.xlsx'
        );
    }
    public function mahasiswaPdf()
    {
        $data = Mahasiswa::all();

        $pdf = Pdf::loadView(
            'report.mahasiswa',
            ['mahasiswa' => $data]
        );

        return $pdf->download('laporan-mahasiswa.pdf');
    }
}
