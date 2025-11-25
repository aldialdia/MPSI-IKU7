<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Fakultas;
use App\Models\Departemen;
use Illuminate\Support\Facades\DB;

class FakultasDepartemenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan tabel dulu (opsional, tapi bagus untuk testing)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Departemen::truncate();
        Fakultas::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Buat Fakultas (representatif, mirip struktur Universitas Andalas)
        $f_ti = Fakultas::create(['Nama_fakultas' => 'Fakultas Teknologi Informasi']);
        $f_tek = Fakultas::create(['Nama_fakultas' => 'Fakultas Teknik']);
        $f_ekon = Fakultas::create(['Nama_fakultas' => 'Fakultas Ekonomi dan Bisnis']);
        $f_hukum = Fakultas::create(['Nama_fakultas' => 'Fakultas Hukum']);
        $f_pertanian = Fakultas::create(['Nama_fakultas' => 'Fakultas Pertanian']);
        $f_kmas = Fakultas::create(['Nama_fakultas' => 'Fakultas Kesehatan Masyarakat']);
        $f_fmipa = Fakultas::create(['Nama_fakultas' => 'Fakultas Matematika dan Ilmu Pengetahuan Alam']);
        $f_fisip = Fakultas::create(['Nama_fakultas' => 'Fakultas Ilmu Sosial dan Ilmu Politik']);
        $f_kedokteran = Fakultas::create(['Nama_fakultas' => 'Fakultas Kedokteran']);
        $f_peternakan = Fakultas::create(['Nama_fakultas' => 'Fakultas Peternakan']);
        $f_ilbd = Fakultas::create(['Nama_fakultas' => 'Fakultas Ilmu Budaya']);
        $f_farmasi = Fakultas::create(['Nama_fakultas' => 'Fakultas Farmasi']);
        $f_tekper = Fakultas::create(['Nama_fakultas' => 'Fakultas Teknologi Pertanian']);
        $f_perawat = Fakultas::create(['Nama_fakultas' => 'Fakultas Keperawatan']);
        $f_gigi = Fakultas::create(['Nama_fakultas' => 'Fakultas Kedokteran Gigi']);


        // 2. Buat Departemen / Program studi untuk masing-masing fakultas (contoh umum)
        // 1Fakultas Ilmu Komputer
        $inf = Departemen::create(['id_fakultas' => $f_ti->id_fakultas, 'Nama_departemen' => 'S1 Informatika']);
        $si = Departemen::create(['id_fakultas' => $f_ti->id_fakultas, 'Nama_departemen' => 'S1 Sistem Informasi']);
        $tekkom = Departemen::create(['id_fakultas' => $f_ti->id_fakultas, 'Nama_departemen' => 'S1 Teknik Komputer']);

        // 2. Fakultas ekonomi dan bisnis
        // Fakultas Ekonomi dan Bisnis
        $d3_akuntansi = Departemen::create([
            'id_fakultas' => $f_ekon->id_fakultas,
            'Nama_departemen' => 'D3 Akuntansi'
        ]);

        $d3_kesekretariatan = Departemen::create([
            'id_fakultas' => $f_ekon->id_fakultas,
            'Nama_departemen' => 'D3 Kesekretariatan'
        ]);

        $d3_manpem = Departemen::create([
            'id_fakultas' => $f_ekon->id_fakultas,
            'Nama_departemen' => 'D3 Manajemen Pemasaran'
        ]);

        $d3_perbankan = Departemen::create([
            'id_fakultas' => $f_ekon->id_fakultas,
            'Nama_departemen' => 'D3 Perbankan dan Keuangan'
        ]);

        $s1_akuntansi = Departemen::create([
            'id_fakultas' => $f_ekon->id_fakultas,
            'Nama_departemen' => 'S1 Akuntansi'
        ]);

        $s1_ekonomi = Departemen::create([
            'id_fakultas' => $f_ekon->id_fakultas,
            'Nama_departemen' => 'S1 Ekonomi'
        ]);

        $s1_ekonomi_islam = Departemen::create([
            'id_fakultas' => $f_ekon->id_fakultas,
            'Nama_departemen' => 'S1 Ekonomi Islam'
        ]);

        $s1_kewirausahaan = Departemen::create([
            'id_fakultas' => $f_ekon->id_fakultas,
            'Nama_departemen' => 'S1 Kewirausahaan'
        ]);

        $s1_manajemen = Departemen::create([
            'id_fakultas' => $f_ekon->id_fakultas,
            'Nama_departemen' => 'S1 Manajemen'
        ]);

        // 3, Fakultas farmasi
        $farmasi_s1 = Departemen::create([
            'id_fakultas' => $f_farmasi->id_fakultas,
            'Nama_departemen' => 'S1 Farmasi'
        ]);

        //4. Fakultas hukum
        $hukum_s1 = Departemen::create([
            'id_fakultas' => $f_hukum->id_fakultas,
            'Nama_departemen' => 'S1 Hukum'
        ]);

        // 5. Fakultas Ilmu Budaya
        $s1_sejarah = Departemen::create([
            'id_fakultas' => $f_ilbd->id_fakultas,
            'Nama_departemen' => 'S1 Ilmu Sejarah'
        ]);

        $s1_sastra_indonesia = Departemen::create([
            'id_fakultas' => $f_ilbd->id_fakultas,
            'Nama_departemen' => 'S1 Sastra Indonesia'
        ]);

        $s1_sastra_inggris = Departemen::create([
            'id_fakultas' => $f_ilbd->id_fakultas,
            'Nama_departemen' => 'S1 Sastra Inggris'
        ]);

        $s1_sastra_jepang = Departemen::create([
            'id_fakultas' => $f_ilbd->id_fakultas,
            'Nama_departemen' => 'S1 Sastra Jepang'
        ]);

        $s1_sastra_minangkabau = Departemen::create([
            'id_fakultas' => $f_ilbd->id_fakultas,
            'Nama_departemen' => 'S1 Sastra Minangkabau'
        ]);

        // 6. Fakultas Ilmu Sosial dan Ilmu Politik
        $s1_sosiologi = Departemen::create([
            'id_fakultas' => $f_fisip->id_fakultas,
            'Nama_departemen' => 'S1 Sosiologi'
        ]);

        $s1_antropologi = Departemen::create([
            'id_fakultas' => $f_fisip->id_fakultas,
            'Nama_departemen' => 'S1 Antropologi Sosial'
        ]);

        $s1_ilmu_politik = Departemen::create([
            'id_fakultas' => $f_fisip->id_fakultas,
            'Nama_departemen' => 'S1 Ilmu Politik'
        ]);

        $s1_admin_negara = Departemen::create([
            'id_fakultas' => $f_fisip->id_fakultas,
            'Nama_departemen' => 'S1 Ilmu Administrasi Negara'
        ]);

        $s1_hi = Departemen::create([
            'id_fakultas' => $f_fisip->id_fakultas,
            'Nama_departemen' => 'S1 Hubungan Internasional'
        ]);

        $s1_ilmu_komunikasi = Departemen::create([
            'id_fakultas' => $f_fisip->id_fakultas,
            'Nama_departemen' => 'S1 Ilmu Komunikasi'
        ]);

        // 7. Fakultas Kedokteran
        $s1_ilmu_biomedis = Departemen::create([
            'id_fakultas' => $f_kedokteran->id_fakultas,
            'Nama_departemen' => 'S1 Ilmu Biomedis'
        ]);

        $s1_kebidanan = Departemen::create([
            'id_fakultas' => $f_kedokteran->id_fakultas,
            'Nama_departemen' => 'S1 Kebidanan'
        ]);

        $s1_kedokteran = Departemen::create([
            'id_fakultas' => $f_kedokteran->id_fakultas,
            'Nama_departemen' => 'S1 Kedokteran'
        ]);

        // Psikologi dimasukkan ke Fakultas Kedokteran (sesuai instruksi)
        $s1_psikologi = Departemen::create([
            'id_fakultas' => $f_kedokteran->id_fakultas,
            'Nama_departemen' => 'S1 Psikologi'
        ]);

        // 7. fakultas kesehatan masyarakat
        $s1_kesehatan_masyarakat = Departemen::create([
            'id_fakultas' => $f_kmas->id_fakultas,
            'Nama_departemen' => 'S1 Kesehatan Masyarakat'
        ]);

        $s1_gizi = Departemen::create([
            'id_fakultas' => $f_kmas->id_fakultas,
            'Nama_departemen' => 'S1 Gizi'
        ]);

        //8. Fakultas kedokteran gigi
        $s1_kedokteran_gigi = Departemen::create([
            'id_fakultas' => $f_gigi->id_fakultas,
            'Nama_departemen' => 'S1 Kedokteran Gigi'
        ]);

        //9. fakultas keperawatan
        $s1_keperawatan = Departemen::create([
            'id_fakultas' => $f_perawat->id_fakultas,
            'Nama_departemen' => 'S1 Keperawatan'
        ]);

        //10. fakultas matematika dan ilmu pengetahuan alam
        // Fakultas FMIPA
        $s1_biologi = Departemen::create([
            'id_fakultas' => $f_fmipa->id_fakultas,
            'Nama_departemen' => 'S1 Biologi'
        ]);

        $s1_fisika = Departemen::create([
            'id_fakultas' => $f_fmipa->id_fakultas,
            'Nama_departemen' => 'S1 Fisika'
        ]);

        $s1_kimia = Departemen::create([
            'id_fakultas' => $f_fmipa->id_fakultas,
            'Nama_departemen' => 'S1 Kimia'
        ]);

        $s1_matematika = Departemen::create([
            'id_fakultas' => $f_fmipa->id_fakultas,
            'Nama_departemen' => 'S1 Matematika'
        ]);

        $s1_statistika_sains_data = Departemen::create([
            'id_fakultas' => $f_fmipa->id_fakultas,
            'Nama_departemen' => 'S1 Statistika dan Sains Data'
        ]);

        //11. fakultas pertanian
        // Fakultas Pertanian
        $s1_agribisnis = Departemen::create([
            'id_fakultas' => $f_pertanian->id_fakultas,
            'Nama_departemen' => 'S1 Agribisnis'
        ]);

        $s1_agroekoteknologi = Departemen::create([
            'id_fakultas' => $f_pertanian->id_fakultas,
            'Nama_departemen' => 'S1 Agroekoteknologi'
        ]);

        $s1_agroteknologi = Departemen::create([
            'id_fakultas' => $f_pertanian->id_fakultas,
            'Nama_departemen' => 'S1 Agroteknologi'
        ]);

        $s1_ilmu_tanah = Departemen::create([
            'id_fakultas' => $f_pertanian->id_fakultas,
            'Nama_departemen' => 'S1 Ilmu Tanah'
        ]);

        $s1_penyuluhan_pertanian = Departemen::create([
            'id_fakultas' => $f_pertanian->id_fakultas,
            'Nama_departemen' => 'S1 Penyuluhan Pertanian'
        ]);

        $s1_proteksi_tanaman = Departemen::create([
            'id_fakultas' => $f_pertanian->id_fakultas,
            'Nama_departemen' => 'S1 Proteksi Tanaman'
        ]);

        //12. fakultas peternakan
        // Fakultas Peternakan
        $s1_nutrisi_pakan = Departemen::create([
            'id_fakultas' => $f_peternakan->id_fakultas,
            'Nama_departemen' => 'S1 Nutrisi dan Teknologi Pakan Ternak'
        ]);

        $s1_peternakan = Departemen::create([
            'id_fakultas' => $f_peternakan->id_fakultas,
            'Nama_departemen' => 'S1 Peternakan'
        ]);

        //13. fakultas teknik
        // Fakultas Teknik
        $s1_arsitektur = Departemen::create([
            'id_fakultas' => $f_tek->id_fakultas,
            'Nama_departemen' => 'S1 Arsitektur'
        ]);

        $s1_teknik_elektro = Departemen::create([
            'id_fakultas' => $f_tek->id_fakultas,
            'Nama_departemen' => 'S1 Teknik Elektro'
        ]);

        $s1_teknik_industri = Departemen::create([
            'id_fakultas' => $f_tek->id_fakultas,
            'Nama_departemen' => 'S1 Teknik Industri'
        ]);

        $s1_teknik_lingkungan = Departemen::create([
            'id_fakultas' => $f_tek->id_fakultas,
            'Nama_departemen' => 'S1 Teknik Lingkungan'
        ]);

        $s1_teknik_mesin = Departemen::create([
            'id_fakultas' => $f_tek->id_fakultas,
            'Nama_departemen' => 'S1 Teknik Mesin'
        ]);

        $s1_teknik_sipil = Departemen::create([
            'id_fakultas' => $f_tek->id_fakultas,
            'Nama_departemen' => 'S1 Teknik Sipil'
        ]);

        // 14. fakultas teknologi pertanian
        // Fakultas Teknologi Pertanian
        $s1_teknik_pertanian_biosistem = Departemen::create([
            'id_fakultas' => $f_tekper->id_fakultas,
            'Nama_departemen' => 'S1 Teknik Pertanian dan Biosistem'
        ]);

        $s1_teknologi_industri_pertanian = Departemen::create([
            'id_fakultas' => $f_tekper->id_fakultas,
            'Nama_departemen' => 'S1 Teknologi Industri Pertanian'
        ]);

        $s1_teknologi_pangan_hasil_pertanian = Departemen::create([
            'id_fakultas' => $f_tekper->id_fakultas,
            'Nama_departemen' => 'S1 Teknologi Pangan dan Hasil Pertanian'
        ]);
    }
}
