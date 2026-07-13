@extends('layouts.app')

@section('title', 'Tambah Arsip Poli Gigi')

@section('content')

<div class="container my-4">

    <div class="mb-3">
        <a href="{{ route('poligigi.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header fw-bold bg-danger text-white">
            🦷 Tambah Arsip Poli Gigi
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

            <form action="{{ route('poligigi.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-12">
                        <label class="form-label">
                            Tautkan ke Pasien Terdaftar
                            <span class="text-muted">(opsional)</span>
                        </label>

                        <select name="pasien_id" id="pasienSelect" class="form-select">
                            <option value="">-- Pilih Pasien --</option>

                            @foreach($pasiens as $p)
                                <option
                                    value="{{ $p->id }}"
                                    data-nama="{{ $p->nama }}"
                                    data-umur="{{ $p->umur }}"
                                    data-jk="{{ $p->jenis_kelamin }}"
                                    data-tgl="{{ date('Y-m-d', strtotime($p->tanggal_lahir)) }}"
                                    data-hp="{{ $p->no_hp }}"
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
                        <input type="text"
                            id="nama_pasien"
                            name="nama_pasien"
                            class="form-control"
                            value="{{ old('nama_pasien') }}"
                            required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Umur <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number"
                                id="umur"
                                name="umur"
                                class="form-control"
                                value="{{ old('umur') }}"
                                min="0"
                                required>
                            <span class="input-group-text">Tahun</span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select id="jenis_kelamin"
                                name="jenis_kelamin"
                                class="form-select"
                                required>
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                    <label class="form-label fw-semibold">No HP</label>
                    <input
                        type="text"
                        id="no_hp"
                        name="no_hp"
                        class="form-control">
                </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Tanggal Lahir <span class="text-danger">*</span></label>
                        <input type="date"
                            id="tanggal_lahir"
                            name="tanggal_lahir"
                            class="form-control"
                            value="{{ old('tanggal_lahir') }}"
                            required>
                    </div>

                    <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Status Pasien
                    </label>

                    <input
                        type="text"
                        id="status_pasien"
                        name="status_pasien"
                        class="form-control"
                        readonly
                    >
                </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Tanggal Kunjungan <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_kunjungan" class="form-control"
                               value="{{ old('tanggal_kunjungan', date('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Alamat <span class="text-danger">*</span></label>
                        <textarea
                            id="alamat"
                            name="alamat"
                            class="form-control"
                            rows="2"
                            required>{{ old('alamat') }}</textarea>
                    </div>

                    <div class="col-12"><hr><h6 class="fw-bold text-secondary">Data Medis</h6></div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Keluhan Penyakit <span class="text-danger">*</span></label>
                        <textarea name="keluhan_penyakit" class="form-control" rows="2" required>{{ old('keluhan_penyakit') }}</textarea>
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
                    <a href="{{ route('poligigi.index') }}" class="btn btn-secondary px-4">Batal</a>
                </div>

            </form>
        </div>
    </div>

</div>

</form>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const pasienSelect = document.getElementById('pasienSelect');

    if (!pasienSelect) return;

    pasienSelect.addEventListener('change', function () {

        const selected = this.options[this.selectedIndex];

        console.log(selected.dataset);

        document.getElementById('nama_pasien').value =
            selected.dataset.nama || '';

        document.getElementById('umur').value =
            selected.dataset.umur || '';

        document.getElementById('jenis_kelamin').value =
            selected.dataset.jk || '';

        document.getElementById('tanggal_lahir').value =
            selected.dataset.tgl || '';

        document.getElementById('no_hp').value =
            selected.dataset.hp || '';

        document.getElementById('alamat').value =
            selected.dataset.alamat || '';

        document.getElementById('status_pasien').value =
            selected.dataset.status || '';
    });

});
</script>

@endsection