@extends('layouts.app')

@section('title','Poli Anak - Poliklinik Gizi')

@section('content')
<div class="container my-5">
    <h1 class="mb-4 text-center">Poli Anak</h1>

    <div class="row align-items-center">
        <!-- Kolom Gambar -->
        <div class="col-md-5 text-center">
            <img src="{{ asset('images/fotogizi.png') }}" 
                 class="img-fluid rounded shadow mb-4" 
                 alt="Poli Anak" 
                 style="max-width: 100%; height: auto;">
        </div>

        <!-- Kolom Teks -->
        <div class="col-md-7">
            <p>
                Layanan <strong>Poli Anaki</strong> Poliklinik Anak (Poli Anak) merupakan unit pelayanan kesehatan rawat jalan tingkat lanjut yang secara khusus menyediakan layanan medis komprehensif bagi pasien kategori bayi, anak-anak, hingga remaja. Di bawah penanganan Dokter Spesialis Anak (Sp.A), poli ini tidak hanya berfungsi sebagai pusat kuratif untuk mendiagnosis dan mengobati berbagai penyakit akut maupun kronis pada anak, tetapi juga menjalankan fungsi preventif dan promotif yang berfokus pada pemantauan program imunisasi nasional serta skrining tumbuh kembang secara berkala. Karakteristik pelayanan pada Poli Anak memiliki urgensi metodologis yang spesifik karena pendekatan klinis, regulasi dosis obat, dan pemahaman psikologis yang diterapkan harus disesuaikan dengan fase perkembangan fisiologis anak yang berbeda secara signifikan dari pasien dewasa.
            </p>
            <p>
            </p>
            <ul>
            </ul>
            <a href="{{ route('layanan') }}" class="btn btn-secondary mt-3">← Kembali ke Layanan</a>
        </div>
    </div>
</div>
@endsection
