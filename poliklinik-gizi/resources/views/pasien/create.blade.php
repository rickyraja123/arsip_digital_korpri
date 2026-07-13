@extends('layouts.app')

@section('title', 'Tambah Pasien')

@section('content')
<div class="container">
    <div class="card shadow">
        <div class="card-header">
            <h4>Tambah Data Pasien</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('pasien.store') }}" method="POST">
                @csrf

                                <div class="mb-3">
                    <label>No Rekam Medis</label>
                    <input type="text"
                        name="no_rekam_medis"
                        class="form-control"
                        value="{{ $noRekamMedis }}"
                        readonly>
                    <small class="text-muted">
                        Nomor rekam medis dibuat otomatis oleh sistem.
                    </small>
                </div>
                </div>

                <div class="mb-3">
                    <label>Nama Pasien</label>
                    <input type="text"
                           name="nama"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Tanggal Lahir</label>
                    <input type="date"
                           name="tanggal_lahir"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Umur</label>
                    <input type="number"
                           name="umur"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-control">
                        <option value="L">Laki-Laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Status Pasien</label>
                    <select name="status_pasien" class="form-control">
                        <option value="BPJS">BPJS</option>
                        <option value="Umum">Umum</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Dokter Penanggung Jawab</label>
                    <input type="text"
                           name="dokter_penanggung_jawab"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label>Tanggal Kunjungan</label>
                    <input type="date"
                           name="tanggal_kunjungan"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label>Keluhan Penyakit</label>
                    <textarea name="keluhan_penyakit"
                              class="form-control"
                              rows="3"></textarea>
                </div>

                <div class="mb-3">
                    <label>Alamat</label>
                    <textarea name="alamat"
                              class="form-control"
                              rows="3"></textarea>
                </div>

                <div class="mb-3">
                    <label>No HP</label>
                    <input type="text"
                           name="no_hp"
                           class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="{{ route('pasien.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>
</div>
@endsection