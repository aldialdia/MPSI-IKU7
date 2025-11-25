<?php

namespace App\Imports;

use App\Models\MataKuliah;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MataKuliahImport implements ToModel, WithHeadingRow
{
    protected $id_departemen;

    public function __construct($id_departemen)
    {
        $this->id_departemen = $id_departemen;
    }

    public function model(array $row)
    {
        // --- PERBAIKAN: CEK DATA KOSONG ---
        // Jika kolom 'kode_mk' atau 'nama_mata_kuliah' kosong, abaikan baris ini (jangan di-import)
        if (empty($row['kode_mk']) || empty($row['nama_mata_kuliah'])) {
            return null;
        }
        
        // Pastikan kode_mk tidak duplikat di database sebelum insert
        // (Opsional: untuk mencegah error 'Duplicate entry' jika file di-upload 2x)
        $existingMatkul = MataKuliah::find($row['kode_mk']);
        if ($existingMatkul) {
            return null; // Skip jika matkul sudah ada
        }

        // --- PROSES IMPORT ---
        return new MataKuliah([
            'Kode_mk'       => $row['kode_mk'], 
            'Nama_mk'       => $row['nama_mata_kuliah'], 
            'Semester_mk'   => $row['semester_mk'],
            'SKS'           => $row['sks'],
            'Metode'        => $row['metode'] ?? null, // Jika kosong di excel, isi null
            
            // Field Otomatis
            'id_departemen' => $this->id_departemen,
            'user_id'       => null,          
            'verified'      => 'unverified',  
        ]);
    }
}