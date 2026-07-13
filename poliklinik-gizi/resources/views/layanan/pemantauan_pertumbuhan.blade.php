@extends('layouts.app')

@section('title','Poli Gigi - Poliklinik Gizi')

@section('content')
<div class="container my-5">
    <h1 class="mb-4 text-center">Poli Gigi</h1>

    <div class="row align-items-center">
        <!-- Gambar -->
        <div class="col-md-5 text-center">
            <img src="{{ asset('images/layananpertumbuhan.jpeg') }}" 
                 class="img-fluid rounded shadow mb-4" 
                 alt="Poli Gigi" 
                 style="max-width: 100%; height: auto;">
        </div>

        <!-- Teks -->
        <div class="col-md-7">
            <p>
                <strong>Poli Gigi</strong> Poliklinik Gigi (Poli Gigi) merupakan unit pelayanan kesehatan yang berfokus pada upaya pencegahan, diagnosis, serta penanganan komprehensif terhadap berbagai manifestasi penyakit pada jaringan keras dan lunak di dalam rongga mulut. Sebagai bagian integral dari sistem pelayanan rawat jalan, poli ini ditangani oleh dokter gigi umum maupun dokter gigi spesialis (seperti spesialis konservasi gigi, ortodonsia, atau bedah mulut) untuk mengatasi problematika kesehatan dental, mulai dari karies, penyakit periodontal, hingga restorasi estetika wajah. Pentingnya keberadaan Poli Gigi dalam institusi kesehatan tidak hanya didasarkan pada aspek kuratif semata, melainkan juga pada fungsi edukatifnya dalam meningkatkan kesadaran masyarakat terhadap kesehatan oral (oral health awareness), yang secara klinis terbukti memiliki korelasi kuat terhadap kualitas hidup dan kesehatan sistemik tubuh pasien secara keseluruhan.
            </p>
            <ul>
            </ul>
            <a href="{{ route('layanan') }}" class="btn btn-secondary mt-3">← Kembali ke Layanan</a>
        </div>
    </div>
</div>
@endsection
