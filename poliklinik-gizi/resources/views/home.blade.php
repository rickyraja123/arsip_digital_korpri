@extends('layouts.app')

@section('content')
<div class="jumbotron text-center rounded">
    <h1 class="display-4">{{ $hospital['nama'] }}</h1>
    <p class="lead">{{ $hospital['alamat'] }}</p>
    <p class="lead">{{ $hospital['telepon'] }}</p>
</div>

<div class="container my-5">
    <div class="row align-items-center">
        <!-- Kolom Gambar -->
        <div class="col-md-4">
            <img src="{{ asset('images/puskesmas.jpeg') }}" alt="Poliklinik Gizi" class="img-fluid rounded shadow">
        </div>

        <!-- Kolom Teks -->
        <div class="col-md-8">
            <h2>Tentang Puskesmas Korpri Kubu Raya</h2>
            <p>
                Puskesmas Korpri Kubu Raya merupakan salah satu fasilitas pelayanan kesehatan tingkat pertama yang berlokasi di Kabupaten Kubu Raya, Kalimantan Barat. Puskesmas ini memiliki peran penting dalam memberikan pelayanan kesehatan kepada masyarakat, baik dalam bentuk pelayanan promotif, preventif, kuratif, maupun rehabilitatif. Sebagai pusat kesehatan masyarakat, Puskesmas Korpri Kubu Raya berkomitmen untuk meningkatkan derajat kesehatan masyarakat melalui pelayanan yang cepat, tepat, dan berkualitas. Selain itu, puskesmas ini juga terus berupaya melakukan inovasi, termasuk dalam hal pengelolaan data dan administrasi, guna mendukung terwujudnya sistem pelayanan kesehatan yang lebih efisien dan terintegrasi dengan perkembangan teknologi informasi
            </p>
        </div>
    </div>
</div>
@endsection
