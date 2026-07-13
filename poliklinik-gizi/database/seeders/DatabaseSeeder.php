<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pasien;
use App\Models\PoliAnak;
use App\Models\PoliGigi;
use App\Models\PoliKia;
use App\Models\Activity;
use App\Models\User;
use Carbon\Carbon;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // 1. PASIEN
        // ==========================================

        $pasienData = [
            ['nama' => 'Siti Rahayu',       'jk' => 'P', 'tl' => '1990-05-12', 'umur' => 34, 'status' => 'BPJS',     'hp' => '08123456001', 'alamat' => 'Jl. Merdeka No. 1, Kubu Raya'],
            ['nama' => 'Budi Santoso',       'jk' => 'L', 'tl' => '1985-08-20', 'umur' => 38, 'status' => 'Umum',     'hp' => '08123456002', 'alamat' => 'Jl. Pahlawan No. 5, Kubu Raya'],
            ['nama' => 'Dewi Lestari',       'jk' => 'P', 'tl' => '1995-03-15', 'umur' => 29, 'status' => 'BPJS',     'hp' => '08123456003', 'alamat' => 'Jl. Sudirman No. 10, Kubu Raya'],
            ['nama' => 'Ahmad Fauzi',        'jk' => 'L', 'tl' => '1988-11-02', 'umur' => 35, 'status' => 'Asuransi', 'hp' => '08123456004', 'alamat' => 'Jl. Diponegoro No. 3, Kubu Raya'],
            ['nama' => 'Rina Marlina',       'jk' => 'P', 'tl' => '1992-07-25', 'umur' => 31, 'status' => 'BPJS',     'hp' => '08123456005', 'alamat' => 'Jl. Gatot Subroto No. 7, Kubu Raya'],
            ['nama' => 'Hendra Wijaya',      'jk' => 'L', 'tl' => '1980-01-10', 'umur' => 44, 'status' => 'Umum',     'hp' => '08123456006', 'alamat' => 'Jl. A. Yani No. 15, Kubu Raya'],
            ['nama' => 'Nurul Hidayah',      'jk' => 'P', 'tl' => '1998-09-30', 'umur' => 25, 'status' => 'BPJS',     'hp' => '08123456007', 'alamat' => 'Jl. Imam Bonjol No. 8, Kubu Raya'],
            ['nama' => 'Rizky Pratama',      'jk' => 'L', 'tl' => '2000-04-18', 'umur' => 24, 'status' => 'Umum',     'hp' => '08123456008', 'alamat' => 'Jl. Veteran No. 12, Kubu Raya'],
            ['nama' => 'Fitri Handayani',    'jk' => 'P', 'tl' => '1993-12-05', 'umur' => 30, 'status' => 'Asuransi', 'hp' => '08123456009', 'alamat' => 'Jl. Pangeran No. 4, Kubu Raya'],
            ['nama' => 'Agus Setiawan',      'jk' => 'L', 'tl' => '1975-06-22', 'umur' => 48, 'status' => 'BPJS',     'hp' => '08123456010', 'alamat' => 'Jl. Kramat No. 9, Kubu Raya'],
        ];

        $pasiens = [];
        foreach ($pasienData as $i => $p) {
            $urut = str_pad($i + 1, 5, '0', STR_PAD_LEFT);
            $pasien = Pasien::create([
                'no_rekam_medis'          => 'RM-2026-' . $urut,
                'nama'                    => $p['nama'],
                'tanggal_lahir'           => $p['tl'],
                'umur'                    => $p['umur'],
                'jenis_kelamin'           => $p['jk'],
                'status_pasien'           => $p['status'],
                'no_hp'                   => $p['hp'],
                'keluhan_penyakit'        => 'Keluhan umum pasien',
                'alamat'                  => $p['alamat'],
                'dokter_penanggung_jawab' => 'dr. Sari Dewi, Sp.A',
                'tanggal_kunjungan'       => Carbon::now()->subDays(rand(1, 30))->format('Y-m-d'),
            ]);
            $pasiens[] = $pasien;
        }

        $this->command->info('✅ Selesai membuat ' . count($pasiens) . ' data pasien');

        // ==========================================
        // 2. POLI ANAK
        // ==========================================

        $namaAnak = [
            'Arif Maulana', 'Bunga Citra', 'Dafa Rizky', 'Elsa Putri', 'Fajar Nugroho',
            'Gita Maharani', 'Hasan Bahtiar', 'Indah Permata', 'Jaka Santosa', 'Kiki Amalia',
        ];

        $keluhanAnak = [
            'Demam tinggi sudah 3 hari',
            'Batuk pilek tidak sembuh',
            'Diare dan muntah-muntah',
            'Nafsu makan menurun drastis',
            'Ruam kemerahan di kulit',
            'Kejang demam',
            'Sesak napas ringan',
            'Nyeri perut bagian bawah',
        ];

        $diagnosaAnak = [
            'ISPA (Infeksi Saluran Pernapasan Atas)',
            'Gastroenteritis Akut',
            'Demam Tifoid',
            'Bronkitis',
            'Dermatitis Atopik',
            'Febris',
            'Diare Akut',
            'Faringitis',
        ];

        $tindakanAnak = [
            'Pemberian antibiotik dan antipiretik',
            'Rehidrasi oral dan observasi',
            'Pemeriksaan darah lengkap',
            'Nebulisasi dan fisioterapi dada',
            'Salep kortikosteroid topikal',
            'Injeksi antipiretik',
            'Observasi 24 jam',
            'Pemberian probiotik',
        ];

        $dokter = ['dr. Sari Dewi, Sp.A', 'dr. Budi Hartono, Sp.A', 'dr. Rini Susanti, Sp.A'];
        $statusKunjungan = ['selesai', 'selesai', 'selesai', 'menunggu', 'dalam_pemeriksaan', 'batal'];

        for ($i = 0; $i < 10; $i++) {
            $tglKunjungan = Carbon::now()->subDays(rand(0, 60))->format('Y-m-d');
            $tglLahir     = Carbon::now()->subYears(rand(1, 12))->subMonths(rand(0, 11))->format('Y-m-d');
            $umur         = Carbon::parse($tglLahir)->age;
            $pasien       = $pasiens[array_rand($pasiens)];
            $jk           = rand(0, 1) ? 'L' : 'P';
            $month        = Carbon::parse($tglKunjungan)->format('Ym');
            $urut         = str_pad($i + 1, 4, '0', STR_PAD_LEFT);

            PoliAnak::create([
                'pasien_id'               => $pasien->id,
                'no_arsip'                => "PA-{$month}-{$urut}",
                'nama_anak'               => $namaAnak[$i],
                'umur'                    => $umur,
                'jenis_kelamin'           => $jk,
                'alamat'                  => $pasien->alamat,
                'keluhan_penyakit'        => $keluhanAnak[array_rand($keluhanAnak)],
                'tanggal_lahir'           => $tglLahir,
                'no_hp'                   => $pasien->no_hp,
                'diagnosa'                => $diagnosaAnak[array_rand($diagnosaAnak)],
                'tindakan'                => $tindakanAnak[array_rand($tindakanAnak)],
                'resep_obat'              => 'Paracetamol syr 3x1 cth, Amoxicillin syr 3x1 cth',
                'dokter_penanggung_jawab' => $dokter[array_rand($dokter)],
                'tanggal_kunjungan'       => $tglKunjungan,
                'status_kunjungan'        => $statusKunjungan[array_rand($statusKunjungan)],
            ]);
        }

        $this->command->info('✅ Selesai membuat 10 data poli anak');

        // ==========================================
        // 3. POLI GIGI
        // ==========================================

        $namaPasienGigi = [
            'Sari Wulandari', 'Doni Kusuma', 'Ayu Rahmawati', 'Eko Prasetyo', 'Lina Marlena',
            'Wahyu Hidayat', 'Mega Putri', 'Rudi Hartono', 'Sinta Dewi', 'Bagas Setiawan',
        ];

        $keluhanGigi = [
            'Sakit gigi geraham kanan bawah',
            'Gusi berdarah saat sikat gigi',
            'Gigi berlubang dan nyeri',
            'Bengkak pada rahang kiri',
            'Gigi goyang dan sakit',
            'Bau mulut tidak hilang',
            'Karang gigi menumpuk',
            'Sakit setelah cabut gigi',
        ];

        $diagnosaGigi = [
            'Karies Gigi Molar',
            'Gingivitis',
            'Periodontitis',
            'Abses Periapikal',
            'Gigi Impaksi',
            'Pulpitis Reversibel',
            'Kalkulus Supragingival',
            'Dry Socket Post Ekstraksi',
        ];

        $tindakanGigi = [
            'Penambalan komposit gigi 36',
            'Scaling dan root planing',
            'Ekstraksi gigi 46',
            'Insisi dan drainase abses',
            'Pencabutan gigi impaksi',
            'Pulpektomi dan pengisian saluran akar',
            'Pembersihan karang gigi',
            'Irigasi soket dengan saline',
        ];

        $dokterGigi = ['drg. Maya Kusuma', 'drg. Andi Pratama', 'drg. Susi Indrawati'];

        for ($i = 0; $i < 10; $i++) {
            $tglKunjungan = Carbon::now()->subDays(rand(0, 60))->format('Y-m-d');
            $tglLahir     = Carbon::now()->subYears(rand(15, 60))->format('Y-m-d');
            $umur         = Carbon::parse($tglLahir)->age;
            $pasien       = $pasiens[array_rand($pasiens)];
            $jk           = rand(0, 1) ? 'L' : 'P';
            $month        = Carbon::parse($tglKunjungan)->format('Ym');
            $urut         = str_pad($i + 1, 4, '0', STR_PAD_LEFT);

            PoliGigi::create([
                'pasien_id'               => $pasien->id,
                'no_arsip'                => "PG-{$month}-{$urut}",
                'nama_pasien'             => $namaPasienGigi[$i],
                'umur'                    => $umur,
                'jenis_kelamin'           => $jk,
                'tanggal_lahir'           => $tglLahir,
                'alamat'                  => $pasien->alamat,
                'keluhan_penyakit'        => $keluhanGigi[array_rand($keluhanGigi)],
                'diagnosa'                => $diagnosaGigi[array_rand($diagnosaGigi)],
                'tindakan'                => $tindakanGigi[array_rand($tindakanGigi)],
                'resep_obat'              => 'Amoxicillin 500mg 3x1, Ibuprofen 400mg 3x1, Metronidazole 500mg 3x1',
                'dokter_penanggung_jawab' => $dokterGigi[array_rand($dokterGigi)],
                'tanggal_kunjungan'       => $tglKunjungan,
                'status_kunjungan'        => $statusKunjungan[array_rand($statusKunjungan)],
            ]);
        }

        $this->command->info('✅ Selesai membuat 10 data poli gigi');

        // ==========================================
        // 4. POLI KIA
        // ==========================================

        $namaPasienKia = [
            'Yuni Astuti',      'Ratna Sari',     'Wulan Dari',    'Novi Andriani',  'Sri Mulyani',
            'Eka Wahyuni',      'Desi Ratnasari', 'Lusi Handayani', 'Marni Susanti', 'Tini Rahayu',
        ];

        $keluhanKia = [
            'Mual dan muntah pada trimester pertama',
            'Tekanan darah tinggi saat hamil',
            'Nyeri pinggang belakang',
            'Pergerakan janin berkurang',
            'Pemeriksaan kehamilan rutin',
            'Kaki bengkak saat hamil',
            'Pendarahan ringan',
            'Kontrol pasca persalinan',
            'Anemia pada ibu hamil',
            'Konsultasi ASI eksklusif',
        ];

        $diagnosaKia = [
            'Hiperemesis Gravidarum',
            'Preeklampsia Ringan',
            'Low Back Pain Gravidarum',
            'Penurunan Gerak Janin',
            'Kehamilan Normal',
            'Edema Gravidarum',
            'Ancaman Abortus',
            'Nifas Normal',
            'Anemia Defisiensi Besi',
            'Mastitis',
        ];

        $tindakanKia = [
            'Pemberian antiemetik dan rehidrasi',
            'Pemantauan tekanan darah dan MgSO4',
            'Fisioterapi dan kompres hangat',
            'NST dan observasi gerak janin',
            'Pemeriksaan ANC lengkap',
            'Elevasi kaki dan diet rendah garam',
            'Observasi dan tirah baring',
            'Pemeriksaan lochea dan involusi uterus',
            'Suplemen zat besi dan asam folat',
            'Konseling laktasi dan kompres payudara',
        ];

        $dokterKia = ['dr. Dewi Sartika, Sp.OG', 'dr. Hari Mulyono, Sp.OG', 'bidan Sari Utami, Amd.Keb'];

        $beratBadan  = [52.5, 58.0, 63.5, 70.0, 55.5, 48.0, 75.5, 61.0, 67.5, 53.0];
        $tinggiBadan = [155, 158, 162, 165, 153, 150, 168, 160, 163, 156];

        for ($i = 0; $i < 10; $i++) {
            $tglKunjungan = Carbon::now()->subDays(rand(0, 60))->format('Y-m-d');
            $tglLahir     = Carbon::now()->subYears(rand(18, 40))->format('Y-m-d');
            $umur         = Carbon::parse($tglLahir)->age . ' Tahun';
            $pasien       = $pasiens[array_rand($pasiens)];
            $month        = Carbon::parse($tglKunjungan)->format('Ym');
            $urut         = str_pad($i + 1, 4, '0', STR_PAD_LEFT);

            PoliKia::create([
                'pasien_id'               => $pasien->id,
                'no_arsip'                => "KIA-{$month}-{$urut}",
                'nama_pasien'             => $namaPasienKia[$i],
                'umur'                    => $umur,
                'jenis_kelamin'           => 'Perempuan',
                'tanggal_lahir'           => $tglLahir,
                'alamat'                  => $pasien->alamat,
                'berat_badan'             => $beratBadan[$i],
                'tinggi_badan'            => $tinggiBadan[$i],
                'keluhan'                 => $keluhanKia[$i],
                'diagnosa'                => $diagnosaKia[$i],
                'tindakan'                => $tindakanKia[$i],
                'resep_obat'              => 'Tablet Fe 1x1, Kalk 1x1, Vitamin C 1x1',
                'dokter_penanggung_jawab' => $dokterKia[array_rand($dokterKia)],
                'tanggal_kunjungan'       => $tglKunjungan,
                'status_kunjungan'        => $statusKunjungan[array_rand($statusKunjungan)],
            ]);
        }

        $this->command->info('✅ Selesai membuat 10 data poli KIA');

        // ==========================================
        // 5. ACTIVITY LOG
        // ==========================================

        $user = User::first();

        $activities = [
            ['action' => 'created',  'description' => 'Menambahkan data pasien: Siti Rahayu (RM-2026-00001)',      'model' => 'App\\Models\\Pasien'],
            ['action' => 'created',  'description' => 'Menambahkan arsip poli anak: Arif Maulana (PA-202605-0001)', 'model' => 'App\\Models\\PoliAnak'],
            ['action' => 'created',  'description' => 'Menambahkan arsip poli gigi: Sari Wulandari (PG-202605-0001)', 'model' => 'App\\Models\\PoliGigi'],
            ['action' => 'created',  'description' => 'Menambahkan arsip poli KIA: Yuni Astuti (KIA-202605-0001)', 'model' => 'App\\Models\\PoliKia'],
            ['action' => 'updated',  'description' => 'Mengubah data pasien: Budi Santoso (RM-2026-00002)',         'model' => 'App\\Models\\Pasien'],
            ['action' => 'exported', 'description' => 'Export PDF data poli anak (10 data)',                        'model' => null],
            ['action' => 'login',    'description' => 'Admin login ke sistem',                                      'model' => null],
        ];

        foreach ($activities as $act) {
            Activity::create([
                'user_id'     => $user?->id,
                'action'      => $act['action'],
                'model_type'  => $act['model'],
                'model_id'    => rand(1, 10),
                'description' => $act['description'],
                'ip_address'  => '127.0.0.1',
            ]);
        }

        $this->command->info('✅ Selesai membuat ' . count($activities) . ' data activity log');
        $this->command->info('');
        $this->command->info('🎉 Semua data dummy berhasil dibuat!');
        $this->command->info('   - 10 Pasien');
        $this->command->info('   - 10 Poli Anak');
        $this->command->info('   - 10 Poli Gigi');
        $this->command->info('   - 10 Poli KIA');
        $this->command->info('   - 7  Activity Log');
    }
}