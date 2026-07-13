@extends('layouts.app')

@section('title', 'Edit Arsip Poli KIA')

@section('content')

<div class="container my-4">

    <div class="mb-3">
        <a href="{{ route('poli-kia.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header fw-bold bg-warning">
            ✏️ Edit Arsip Poli KIA
        </div>
        <div class="card-body">

            <div class="alert alert-secondary py-2">
                <small>No. Arsip: <strong class="font-monospace">{{ $record->no_arsip ?? '-' }}</strong></small>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('poli-kia.update', $record->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-12">
                        <label class="form-label">Tautkan ke Pasien Terdaftar <span class="text-muted">(opsional)</span></label>
                        <select name="pasien_id" class="form-select">
                            <option value="">-- Pilih Pasien (opsional) --</option>
                            @foreach($pasiens as $p)
                                <option value="{{ $p->id }}"
                                    {{ old('pasien_id', $record->pasien_id) == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama }} — {{ $p->no_rekam_medis }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Pasien <span class="text-danger">*</span></label>
                        <input type="text" name="nama_pasien" class="form-control"
                               value="{{ old('nama_pasien', $record->nama_pasien) }}" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Umur <span class="text-danger">*</span></label>
                        <input type="text" name="umur" class="form-control"
                               value="{{ old('umur', $record->umur) }}" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="Laki-laki" {{ old('jenis_kelamin', $record->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin', $record->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control"
                               value="{{ old('tanggal_lahir', $record->tanggal_lahir?->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-4">
                        <label>Status Pasien <span class="text-danger">*</span></label>
                        <select name="status_pasien" class="form-select" required>
                        <option value="BPJS"
                            {{ $record->status_pasien == 'BPJS' ? 'selected' : '' }}>
                            BPJS
                        </option>

                        <option value="Umum"
                            {{ $record->status_pasien == 'Umum' ? 'selected' : '' }}>
                            Umum
                        </option>
                </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Tanggal Kunjungan <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_kunjungan" class="form-control"
                               value="{{ old('tanggal_kunjungan', $record->tanggal_kunjungan?->format('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $record->alamat) }}</textarea>
                    </div>

                    <div class="col-12"><hr><h6 class="fw-bold text-secondary">Data Antropometri</h6></div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Berat Badan</label>
                        <div class="input-group">
                            <input type="number" step="0.01" name="berat_badan" class="form-control"
                                   value="{{ old('berat_badan', $record->berat_badan) }}">
                            <span class="input-group-text">Kg</span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tinggi Badan</label>
                        <div class="input-group">
                            <input type="number" step="0.01" name="tinggi_badan" class="form-control"
                                   value="{{ old('tinggi_badan', $record->tinggi_badan) }}">
                            <span class="input-group-text">Cm</span>
                        </div>
                    </div>

                    <div class="col-12"><hr><h6 class="fw-bold text-secondary">Data Medis</h6></div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Keluhan <span class="text-danger">*</span></label>
                        <textarea name="keluhan" class="form-control" rows="2" required>{{ old('keluhan', $record->keluhan) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Diagnosa</label>
                        <textarea name="diagnosa" class="form-control" rows="2">{{ old('diagnosa', $record->diagnosa) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tindakan</label>
                        <textarea name="tindakan" class="form-control" rows="2">{{ old('tindakan', $record->tindakan) }}</textarea>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Resep Obat</label>
                        <textarea name="resep_obat" class="form-control" rows="2">{{ old('resep_obat', $record->resep_obat) }}</textarea>
                    </div>

                    <div class="col-12"><hr><h6 class="fw-bold text-secondary">Data Kunjungan</h6></div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Dokter Penanggung Jawab <span class="text-danger">*</span></label>
                        <input type="text" name="dokter_penanggung_jawab" class="form-control"
                               value="{{ old('dokter_penanggung_jawab', $record->dokter_penanggung_jawab) }}" required>
                    </div>

                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success px-4">💾 Simpan Perubahan</button>
                    <a href="{{ route('poli-kia.show', $record->id) }}" class="btn btn-secondary px-4">Batal</a>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection