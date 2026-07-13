@extends('layouts.app')

@section('title','Tentang Kami - Poliklinik Gizi')

@section('content')
<div class="container my-5"> 
    <h1 class="mb-4 text-center">Tentang Kami</h1>

    <!-- Bagian Profil -->
    <div class="row align-items-center mb-5">
        <div class="col-md-6 mb-3 mb-md-0 text-center">
            <img src="{{ asset('images/fotogizi.png') }}" 
                 class="img-fluid rounded shadow" 
                 alt="Tentang Poliklinik Gizi" 
                 style="max-width: 100%; height: auto;">
        </div>
        <div class="col-md-6">
            <h3 class="mb-3">Puskesmas Korpri Kubu Raya</h3>
            <p>
                UPT Puskesmas Korpri Kabupaten Kubu Raya merupakan unit pelaksana teknis pelayanan kesehatan tingkat pertama yang menjadi garda terdepan dalam menyelenggarakan upaya kesehatan masyarakat dan perorangan di wilayah Kecamatan Sungai Raya. Dalam mengoptimalkan fungsinya sebagai pilar kesehatan primer, puskesmas ini mengintegrasikan berbagai layanan spesifik, di antaranya adalah Poli Anak yang berfokus pada penanganan penyakit akut serta intervensi dini tumbuh kembang balita, Poli Gigi yang melayani perawatan dan edukasi kesehatan oral masyarakat, serta Poli KIA (Kesehatan Ibu dan Anak) yang menjadi pusat pelayanan antenatal, nifas, dan program Keluarga Berencana. Sinergi antara ketiga poli tersebut tidak hanya mencerminkan komitmen Puskesmas Korpri Kubu Raya dalam menyediakan pelayanan kuratif yang komprehensif, melainkan juga memperkuat strategi preventif dan promotif institusi, khususnya dalam mendukung program prioritas daerah seperti penurunan angka kematian ibu-bayi serta percepatan penanggulangan stunting di tingkat lokal.
            </p>
            <p>
            </p>
        </div>
    </div>

    <!-- Bagian Visi, Misi, Nilai -->
    <div class="row text-center">
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title">Visi</h5>
                    <p class="card-text">
                        Mewujudkan Masyarakat Desa Sungai Raya dalam yang Sehat, Bahagia, Bermartabat, Terdepan, Berkualitas dan Religius
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title">Misi</h5>
                    <p class="card-text">
                       Meningkatkan Mutu dan Kinerja Pelayanan Upaya Kesehatan Masyarakat
                        Meningkatkan Mutu dan Kinerja Pelayanan Upaya Kesehatan Perorangan Kepada Masyarakat
                        Meningkatkan Mutu dan Kinerja Pelayanan Administrasi Kepada Masyarakat
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title">Nilai</h5>
                    <p class="card-text">
                        Profesional, peduli, inovatif, dan berintegritas dalam memberikan pelayanan terbaik.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
