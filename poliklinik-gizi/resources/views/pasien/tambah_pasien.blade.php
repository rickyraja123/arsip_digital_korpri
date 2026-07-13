@extends('layouts.app')

@section('title', 'Tambah Pasien')

@section('content')

<div class="container my-5">
    <h1 class="mb-4">Tambah Pasien</h1>

    {{-- Error Validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pasien.store') }}" method="POST">
        @csrf

        {{-- Nama --}}
        <div class="mb-3">
            <label class="form-label">Nama Pasien</label>
            <input
                type="text"
                name="nama"
                class="form-control"
                value="{{ old('nama') }}"
                required
            >
        </div>

        {{-- Jenis Kelamin --}}
        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label>

            <select name="jenis_kelamin" class="form-select" required>
                <option value="">-- Pilih --</option>

                <option value="L"
                    {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>
                    Laki-laki
                </option>

                <option value="P"
                    {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>
                    Perempuan
                </option>
            </select>
        </div>

        {{-- Tanggal Lahir --}}
        <div class="mb-3">
            <label class="form-label">Tanggal Lahir</label>

            <input
                type="date"
                name="tanggal_lahir"
                class="form-control"
                value="{{ old('tanggal_lahir') }}"
                required
            >
        </div>

        {{-- Umur --}}
        <div class="mb-3">
            <label class="form-label">Umur</label>

            <input
                type="number"
                name="umur"
                class="form-control"
                value="{{ old('umur') }}"
                required
            >
        </div>

        {{-- Alamat --}}
        <div class="mb-3">
            <label class="form-label">Alamat</label>

            <textarea
                name="alamat"
                class="form-control"
                required
            >{{ old('alamat') }}</textarea>
        </div>

        {{-- Status Pasien --}}
        <div class="mb-3">
            <label class="form-label">Status Pasien</label>

            <select name="status_pasien" class="form-select" required>
                <option value="">-- Pilih Status --</option>

                <option value="BPJS">BPJS</option>
                <option value="Umum">Umum</option>
                <option value="Asuransi">Asuransi</option>
            </select>
        </div>

        {{-- Keluhan Penyakit --}}
        <div class="mb-3">
            <label class="form-label">Keluhan Penyakit</label>

            <textarea
                name="keluhan_penyakit"
                class="form-control"
                required
            >{{ old('keluhan_penyakit') }}</textarea>
        </div>

        {{-- Dokter Penanggung Jawab --}}
        <div class="mb-3">
            <label class="form-label">Dokter Penanggung Jawab</label>

            <input
                type="text"
                name="dokter_penanggung_jawab"
                class="form-control"
                value="{{ old('dokter_penanggung_jawab') }}"
                required
            >
        </div>

        {{-- Tanggal Kunjungan --}}
        <div class="mb-3">
            <label class="form-label">Tanggal Kunjungan</label>

            <input
                type="date"
                name="tanggal_kunjungan"
                class="form-control"
                value="{{ old('tanggal_kunjungan') }}"
                required
            >
        </div>

        <button type="submit" class="btn btn-success">
            Simpan
        </button>

        <a href="{{ route('pasien.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>
</div>

@endsection