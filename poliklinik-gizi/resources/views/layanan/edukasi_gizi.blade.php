@extends('layouts.app')

@section('title','Edukasi Gizi - Poliklinik Gizi')

@section('content')
<div class="container my-5">
    <h1 class="mb-4 text-center">Poli KIA</h1>

    <div class="row align-items-center">
        <!-- Gambar -->
        <div class="col-md-5 text-center">
            <img src="{{ asset('images/edukasigizi.png') }}" 
                 class="img-fluid rounded shadow mb-4" 
                 alt="Poli KIA" 
                 style="max-width: 100%; height: auto;">
        </div>

        <!-- Teks -->
        <div class="col-md-7">
            <p>
                <strong>Poli KIA</strong> Poliklinik Kesehatan Ibu dan Anak (Poli KIA) merupakan unit pelayanan kesehatan primer yang berfokus pada upaya preventif, promotif, dan kuratif guna meningkatkan derajat kesehatan ibu serta menekan angka kematian ibu dan bayi. Pelayanan di poli ini mengintegrasikan pemantauan kesehatan reproduksi perempuan, asuhan antenatal (antenatal care) secara berkala untuk ibu hamil, pelayanan nifas, hingga program Keluarga Berencana (KB). Di sisi lain, Poli KIA juga memegang peranan krusial dalam memantau tumbuh kembang bayi dan balita, termasuk pelaksanaan imunisasi dasar serta intervensi dini terhadap pemenuhan gizi buruk atau stunting. Melalui pendekatan yang berkesinambungan ini, Poli KIA menjadi pilar strategis dalam sistem kesehatan masyarakat untuk memastikan transisi masa kehamilan hingga periode emas perkembangan anak berjalan secara optimal dan aman.
            </p>
            <ul>
            </ul>
            <a href="{{ route('layanan') }}" class="btn btn-secondary mt-3">← Kembali ke Layanan</a>
        </div>
    </div>
</div>
@endsection
