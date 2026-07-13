@extends('layouts.app')

@section('title', 'Tambah Arsip Poli KIA')

@section('content')

<div class="container my-4">

    <div class="mb-3">
        <a href="{{ route('poli-kia.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header fw-bold text-white" style="background-color:#7c3aed">
            🤰 Tambah Arsip Poli KIA
        </div>
        <div class="card-body">

            <div class="alert alert-info py-2">
                <small>No. Arsip yang akan digenerate: <strong class="font-monospace">{{ $noArsip }}</strong></small>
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

            <form action="{{ route('poli-kia.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-12">
                        <label class="form-label">Tautkan ke Pasien Terdaftar <span class="text-muted">(opsional)</span></label>
                        <select name="pasien_id" id="pasien_id" class="form-select">
                        <option value="">-- Pilih Pasien --</option>

                        @foreach($pasiens as $p)
                            <option
                                value="{{ $p->id }}"
                                data-nama="{{ $p->nama }}"
                                data-umur="{{ $p->umur }}"
                                data-jk="{{ $p->jenis_kelamin }}"
                                data-lahir="{{ $p->tanggal_lahir }}"
                                data-alamat="{{ $p->alamat }}"
                                data-status="{{ $p->status_pasien }}"
                            >
                                {{ $p->nama }} — {{ $p->no_rekam_medis }}
                            </option>
                            @endforeach
</select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Pasien <span class="text-danger">*</span></label>
                        <input
                                type="text"
                                id="nama_pasien"
                                name="nama_pasien"
                                class="form-control"
                                required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Umur <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="umur"
                            name="umur"
                            class="form-control"
                            required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select
                                id="jenis_kelamin"
                                name="jenis_kelamin"
                                class="form-select"
                                required>
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Tanggal Lahir</label>
                        <input
                            type="date"
                            id="tanggal_lahir"
                            name="tanggal_lahir"
                            class="form-control"
                               value="{{ old('tanggal_lahir') }}">
                    </div>

                    <div class="col-md-4">
                        <label>Status Pasien <span class="text-danger">*</span></label>

                        <select
                                id="status_pasien"
                                name="status_pasien"
                                class="form-select"
                                required>
                            <option value="">-- Pilih --</option>
                            <option value="BPJS">BPJS</option>
                            <option value="Umum">Umum</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Tanggal Kunjungan <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_kunjungan" class="form-control"
                               value="{{ old('tanggal_kunjungan', date('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Alamat</label>
                        <textarea
                            id="alamat"
                            name="alamat"
                            class="form-control"></textarea>
                    </div>

                    {{-- Antropometri --}}
                    <div class="col-12"><hr><h6 class="fw-bold text-secondary">Data Antropometri</h6></div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Berat Badan</label>
                        <div class="input-group">
                            <input type="number" step="0.01" name="berat_badan" class="form-control"
                                   value="{{ old('berat_badan') }}">
                            <span class="input-group-text">Kg</span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tinggi Badan</label>
                        <div class="input-group">
                            <input type="number" step="0.01" name="tinggi_badan" class="form-control"
                                   value="{{ old('tinggi_badan') }}">
                            <span class="input-group-text">Cm</span>
                        </div>
                    </div>

                    {{-- Medis --}}
                    <div class="col-12"><hr><h6 class="fw-bold text-secondary">Data Medis</h6></div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Keluhan <span class="text-danger">*</span></label>
                        <textarea name="keluhan" class="form-control" rows="2" required>{{ old('keluhan') }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Diagnosa</label>
                        <textarea name="diagnosa" class="form-control" rows="2" placeholder="Opsional...">{{ old('diagnosa') }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tindakan</label>
                        <textarea name="tindakan" class="form-control" rows="2" placeholder="Opsional...">{{ old('tindakan') }}</textarea>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Resep Obat</label>
                        <textarea name="resep_obat" class="form-control" rows="2" placeholder="Opsional...">{{ old('resep_obat') }}</textarea>
                    </div>

                    <div class="col-12"><hr><h6 class="fw-bold text-secondary">Data Kunjungan</h6></div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Dokter Penanggung Jawab <span class="text-danger">*</span></label>
                        <input type="text" name="dokter_penanggung_jawab" class="form-control"
                               value="{{ old('dokter_penanggung_jawab') }}" required>
                    </div>

                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success px-4">💾 Simpan Arsip</button>
                    <a href="{{ route('poli-kia.index') }}" class="btn btn-secondary px-4">Batal</a>
                </div>

            </form>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const pasienSelect = document.getElementById('pasien_id');

    pasienSelect.addEventListener('change', function () {

        const selected = this.options[this.selectedIndex];

        document.getElementById('nama_pasien').value =
            selected.dataset.nama || '';

        document.getElementById('umur').value =
            selected.dataset.umur || '';

        const jk = selected.dataset.jk;

        document.getElementById('jenis_kelamin').value =
            jk === 'L' ? 'Laki-laki' :
            jk === 'P' ? 'Perempuan' : '';

        const tgl = selected.dataset.lahir;

        document.getElementById('tanggal_lahir').value =
            tgl ? tgl.substring(0,10) : '';

        document.getElementById('alamat').value =
            selected.dataset.alamat || '';

        document.getElementById('status_pasien').value =
            selected.dataset.status || '';
    });

});
</script>
@endsection