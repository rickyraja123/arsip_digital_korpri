@extends('layouts.app')

@section('title', 'Edit Pasien')

@section('content')
<div class="container my-5">
    <h1 class="mb-4">Edit Pasien</h1>

    <form action="{{ route('pasien.update', $pasien->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Pasien</label>
            <input type="text" name="nama" class="form-control"
                   value="{{ old('nama', $pasien->nama) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-select" required>
                <option value="">-- Pilih --</option>

                <option value="L"
                    {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'L' ? 'selected' : '' }}>
                    Laki-laki
                </option>

                <option value="P"
                    {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'P' ? 'selected' : '' }}>
                    Perempuan
                </option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Lahir</label>
            <input type="date"
                   name="tanggal_lahir"
                   class="form-control"
                   value="{{ old('tanggal_lahir', $pasien->tanggal_lahir) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Umur</label>
            <input type="number"
                   name="umur"
                   class="form-control"
                   value="{{ old('umur', $pasien->umur) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Keluhan Penyakit</label>
            <textarea name="keluhan_penyakit"
                      class="form-control"
                      required>{{ old('keluhan_penyakit', $pasien->keluhan_penyakit) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat"
                      class="form-control"
                      required>{{ old('alamat', $pasien->alamat) }}</textarea>
        </div>

        {{-- STATUS PASIEN --}}
        <div class="mb-3">
            <label class="form-label">Status Pasien</label>

            <select name="status_pasien" class="form-select" required>

                <option value="BPJS"
                    {{ old('status_pasien', $pasien->status_pasien) == 'BPJS' ? 'selected' : '' }}>
                    BPJS
                </option>

                <option value="Umum"
                    {{ old('status_pasien', $pasien->status_pasien) == 'Umum' ? 'selected' : '' }}>
                    Umum
                </option>

                <option value="Asuransi"
                    {{ old('status_pasien', $pasien->status_pasien) == 'Asuransi' ? 'selected' : '' }}>
                    Asuransi
                </option>

            </select>
        </div>

        {{-- DOKTER --}}
        <div class="mb-3">
            <label class="form-label">Dokter Penanggung Jawab</label>

            <input type="text"
                   name="dokter_penanggung_jawab"
                   class="form-control"
                   value="{{ old('dokter_penanggung_jawab', $pasien->dokter_penanggung_jawab) }}"
                   required>
        </div>

        {{-- TANGGAL KUNJUNGAN --}}
        <div class="mb-3">
            <label class="form-label">Tanggal Kunjungan</label>

            <input type="date"
                   name="tanggal_kunjungan"
                   class="form-control"
                   value="{{ old('tanggal_kunjungan', $pasien->tanggal_kunjungan) }}"
                   required>
        </div>

        <button type="submit" class="btn btn-primary">
            Update
        </button>

        <a href="{{ route('pasien.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>
</div>
@endsection