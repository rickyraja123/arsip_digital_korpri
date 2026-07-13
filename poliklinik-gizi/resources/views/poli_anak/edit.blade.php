@extends('layouts.app')

@section('title', 'Edit Arsip Poli Anak')

@section('content')

<div class="container my-4">

    <div class="mb-3">
        <a href="{{ route('poli_anak.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header fw-bold bg-warning">
            ✏️ Edit Arsip Poli Anak
        </div>
        <div class="card-body">

            {{-- No Arsip --}}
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

            <form action="{{ route('poli_anak.update', $record->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    {{-- Pilih Pasien --}}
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
                        <label class="form-label fw-semibold">Nama Anak <span class="text-danger">*</span></label>
                        <input type="text" name="nama_anak" class="form-control"
                               value="{{ old('nama_anak', $record->nama_anak) }}" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Umur <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="umur" class="form-control"
                                   value="{{ old('umur', $record->umur) }}" min="0" required>
                            <span class="input-group-text">Tahun</span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin', $record->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $record->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Tanggal Lahir <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_lahir" class="form-control"
                               value="{{ old('tanggal_lahir', $record->tanggal_lahir?->format('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">No. HP</label>
                        <input type="text" name="no_hp" class="form-control"
                               value="{{ old('no_hp', $record->no_hp) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Status Pasien <span class="text-danger">*</span>
                        </label>

                        <select name="status_pasien"
                                class="form-select"
                                required>

                            <option value="">-- Pilih --</option>

                            <option value="BPJS"
                                {{ old('status_pasien', $record->status_pasien) == 'BPJS' ? 'selected' : '' }}>
                                BPJS
                            </option>

                            <option value="Umum"
                                {{ old('status_pasien', $record->status_pasien) == 'Umum' ? 'selected' : '' }}>
                                Umum
                            </option>

                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Alamat <span class="text-danger">*</span></label>
                        <textarea name="alamat" class="form-control" rows="2" required>{{ old('alamat', $record->alamat) }}</textarea>
                    </div>

                    <div class="col-12"><hr><h6 class="fw-bold text-secondary">Data Medis</h6></div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Keluhan Penyakit <span class="text-danger">*</span></label>
                        <textarea name="keluhan_penyakit" class="form-control" rows="2" required>{{ old('keluhan_penyakit', $record->keluhan_penyakit) }}</textarea>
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

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Dokter Penanggung Jawab <span class="text-danger">*</span></label>
                        <input type="text" name="dokter_penanggung_jawab" class="form-control"
                               value="{{ old('dokter_penanggung_jawab', $record->dokter_penanggung_jawab) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Kunjungan <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_kunjungan" class="form-control"
                               value="{{ old('tanggal_kunjungan', $record->tanggal_kunjungan?->format('Y-m-d')) }}" required>
                    </div>

                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success px-4">💾 Simpan Perubahan</button>
                    <a href="{{ route('poli_anak.show', $record->id) }}" class="btn btn-secondary px-4">Batal</a>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection