@extends('layouts.app')

@section('title','Diet Terapi Penyakit - Poliklinik Gizi')

@section('content')
<div class="container my-5">
    <h1 class="mb-4 text-center">Diet Terapi Penyakit</h1>

    <div class="row align-items-center">
        <!-- Gambar -->
        <div class="col-md-5 text-center">
            <img src="{{ asset('images/dietterapipenyakit.jpg') }}" 
                 class="img-fluid rounded shadow mb-4" 
                 alt="Diet Terapi Penyakit" 
                 style="max-width: 100%; height: auto;">
        </div>

        <!-- Teks -->
        <div class="col-md-7">
            <p>
                <strong>Diet Terapi Penyakit</strong> adalah layanan gizi untuk pasien dengan kondisi kesehatan tertentu. 
                Pendampingan dilakukan secara personal dengan menyesuaikan kebutuhan nutrisi sesuai kondisi medis pasien.
            </p>
            <ul>
                <li>Diet untuk pasien diabetes</li>
                <li>Diet hipertensi dan kolesterol</li>
                <li>Diet penyakit ginjal & hati</li>
                <li>Diet untuk pemulihan pasca operasi</li>
            </ul>
            <a href="{{ route('layanan') }}" class="btn btn-secondary mt-3">← Kembali ke Layanan</a>
        </div>
    </div>
</div>
@endsection
