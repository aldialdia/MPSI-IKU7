@extends('layouts.app')

@section('title', 'Detail Departemen: ' . $departemen->Nama_departemen)

@section('content')
<div class="container-fluid">
    
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="{{ route('rektorat.dashboard', ['semester' => $old_input['semester'] ?? null]) }}">Dashboard</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('rektorat.dashboard.fakultas', ['fakultas' => $departemen->fakultas->id_fakultas, 'semester' => $old_input['semester'] ?? null]) }}">
                {{ $departemen->fakultas->Nama_fakultas }}
            </a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">
            {{ $departemen->Nama_departemen }}
        </li>
      </ol>
    </nav>
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-gray-800 mb-0">Detail Departemen: {{ $departemen->Nama_departemen }}</h1>
        
        <div>
            <a href="{{ route('rektorat.dashboard.departemen.export', $departemen->id_departemen) }}" class="btn btn-primary shadow-sm me-2">
                <i class="bi bi-download me-2"></i> Export Data
            </a>

            <button type="button" class="btn btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="bi bi-file-earmark-spreadsheet-fill me-2"></i> Import Excel
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error) 
                    <li>{{ $error }}</li> 
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('rektorat.dashboard.departemen', $departemen->id_departemen) }}" method="GET">
                <div class="row">
                    <div class="col-md-10">
                        <label for="semester" class="form-label">Tahun Akademik / Periode</label>
                        <select class="form-select" id="semester" name="semester" onchange="this.form.submit()">
                            <option value="">Semua Periode</option>
                            @php
                                $tahunAkademik = [
                                    'Ganjil 2024/2025',
                                    'Genap 2024/2025',
                                    'Ganjil 2023/2024',
                                    'Genap 2023/2024',
                                ];
                            @endphp
                            @foreach ($tahunAkademik as $th)
                                <option value="{{ $th }}" {{ (isset($old_input['semester']) && $old_input['semester'] == $th) ? 'selected' : '' }}>
                                    {{ $th }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <a href="{{ route('rektorat.dashboard.departemen', $departemen->id_departemen) }}" class="btn btn-secondary w-100">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Mata Kuliah</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kode MK</th>
                            <th>Nama Mata Kuliah</th>
                            <th>Dosen Pengampu</th>
                            <th>Metode</th>
                            <th>Status Verifikasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mataKuliahList as $mk)
                            <tr>
                                <td>{{ $mk->Kode_mk }}</td>
                                <td>{{ $mk->Nama_mk }}</td>
                                <td>{{ $mk->dosen->name ?? '-' }}</td>
                                <td>
                                    @if ($mk->Metode)
                                        <span class="badge bg-primary">{{ $mk->Metode }}</span>
                                    @else
                                        <span class="badge bg-secondary">- Belum Diatur -</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($mk->verified == 'verified')
                                        <span class="badge bg-success">Sudah Diverifikasi</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Belum Diverifikasi</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('rektorat.dashboard.matkul', $mk->Kode_mk) }}" 
                                       class="btn btn-sm btn-info mb-1">
                                        Lihat Detail
                                    </a>
                                    

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="d-flex flex-column align-items-center">
                                        <i class="bi bi-folder2-open text-muted mb-2" style="font-size: 2rem;"></i>
                                        <p class="text-muted mb-0">Tidak ada mata kuliah untuk departemen/periode ini.</p>
                                        <small>Gunakan tombol "Import Excel" di atas untuk menambahkan data.</small>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="importModalLabel">Import Mata Kuliah</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="{{ route('rektorat.dashboard.departemen.import', $departemen->id_departemen) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    
                    <div class="mb-4 text-center">
                        <p class="mb-2 text-muted small">Belum punya format file?</p>
                        <a href="{{ asset('templates/template_import_matkul.xlsx') }}" class="btn btn-outline-success btn-sm w-100" download>
                            <i class="bi bi-download me-1"></i> Download Template Excel
                        </a>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <label for="file_excel" class="form-label fw-bold">Pilih File Excel (.xlsx / .xls)</label>
                        <input class="form-control" type="file" id="file_excel" name="file_excel" accept=".xlsx, .xls" required>
                    </div>
                    
                    <div class="alert alert-info small">
                        <strong><i class="bi bi-info-circle-fill me-1"></i> Petunjuk:</strong>
                        <ul class="mb-1 ps-3">
                            <li>Gunakan template yang disediakan di atas.</li>
                            <li>Pastikan <strong>Kode MK</strong> unik.</li>
                            <li><code>nama_mata_kuliah</code> (Wajib)</li>
                            <li><code>semester_mk</code> (Isi dengan Tahun Akademik, cth: "Ganjil 2024/2025")</li>
                            <li><code>sks</code> (Angka)</li>
                            <li><code>metode</code> (Opsional, cth: "PjBL", "CBM", "Biasa")</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-upload me-1"></i> Import Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection