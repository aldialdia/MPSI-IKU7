<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MataKuliahExport implements FromView, ShouldAutoSize, WithStyles
{
    protected $departemen;
    protected $matakuliah;

    public function __construct($departemen, $matakuliah)
    {
        $this->departemen = $departemen;
        $this->matakuliah = $matakuliah;
    }

    public function view(): View
    {
        return view('exports.matakuliah', [
            'departemen' => $this->departemen,
            'matakuliah' => $this->matakuliah
        ]);
    }

    // Opsional: Memberikan styling tambahan
    public function styles(Worksheet $sheet)
    {
        return [
            // Style untuk baris ke-3 (Header Tabel)
            3 => ['font' => ['bold' => true]],
        ];
    }
}