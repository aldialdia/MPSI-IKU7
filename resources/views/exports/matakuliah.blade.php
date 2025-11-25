<table>
    <thead>
        <tr>
            <th colspan="5" style="font-weight: bold; font-size: 14px;">
                Fakultas: {{ $departemen->fakultas->Nama_fakultas }} | Departemen: {{ $departemen->Nama_departemen }}
            </th>
        </tr>
        <tr></tr>
        <tr>
            <th style="font-weight: bold; border: 1px solid #000000;">kode_mk</th>
            <th style="font-weight: bold; border: 1px solid #000000;">nama_mata_kuliah</th>
            <th style="font-weight: bold; border: 1px solid #000000;">semester_mk</th>
            <th style="font-weight: bold; border: 1px solid #000000;">sks</th>
            <th style="font-weight: bold; border: 1px solid #000000;">metode</th>
            <th style="font-weight: bold; border: 1px solid #000000;">status_verifikasi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($matakuliah as $mk)
            <tr>
                <td style="border: 1px solid #000000;">{{ $mk->Kode_mk }}</td>
                <td style="border: 1px solid #000000;">{{ $mk->Nama_mk }}</td>
                <td style="border: 1px solid #000000;">{{ $mk->Semester_mk }}</td>
                <td style="border: 1px solid #000000;">{{ $mk->SKS }}</td>
                <td style="border: 1px solid #000000;">{{ $mk->Metode ?? '-' }}</td>
                <td style="border: 1px solid #000000;">{{ $mk->verified }}</td>
            </tr>
        @endforeach
    </tbody>
</table>