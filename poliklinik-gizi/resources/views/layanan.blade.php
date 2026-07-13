@extends('layouts.app')

@section('title','Layanan - Poliklinik Gizi')

@section('content')
<div class="container my-5">
  <h1 class="mb-4 text-center">Layanan Puskesmas Korpri KubuRaya</h1>
  <p class="text-center">{{ $about }}</p>

  <div class="row">
    @foreach($layanan as $item)
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm d-flex flex-column">
          <!-- Gambar -->
          <img src="{{ $item['img'] }}" 
               class="card-img-top" 
               style="width:100%; height:200px; object-fit:cover;" 
               alt="{{ $item['judul'] }}">

          <!-- Konten -->
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">{{ $item['judul'] }}</h5>
            <p class="card-text">{{ $item['deskripsi'] }}</p>

            <!-- Tombol selalu di bawah -->
            <a href="{{ route($item['route']) }}" 
               class="btn btn-primary mt-auto align-self-start">
               Lihat Detail
            </a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>
@endsection
