@extends('layouts.app')

@section('title', 'Detail Arsip Poli Gigi')

@section('content')

<div class="container my-4">

    <div class="mb-3 d-flex justify-content-between align-items-center">

        <a href="{{ route('poligigi.index') }}"
           class="btn btn-outline-secondary btn-sm">
            &larr; Kembali
        </a>

        <a href="{{ route('poligigi.edit', $record->id) }}"
           class="btn btn-warning btn-sm">
            ✏️ Edit
        </a>

    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    <div class="row g-3">

        {{-- DETAIL ARSIP --}}
        <div class="col-lg-8">

            <div class="card shadow-sm">

                <div class="card-header bg-danger text-white fw-bold d-flex justify-content-between">
                    <span>🦷 Detail Arsip Poli Gigi</span>

                    <span class="font-monospace">
                        {{ $record->no_arsip }}
                    </span>
                </div>

                <div class="card-body">

                    {{-- DATA PASIEN --}}
                    <div class="row g-3">

                        <div class="col-md-4">
                            <small class="text-muted">Nama Pasien</small>
                            <div class="fw-semibold">
                                {{ $record->nama_pasien }}
                            </div>
                        </div>

                        <div class="col-md-3">
                            <small class="text-muted">Umur</small>
                            <div>
                                {{ $record->umur }} Tahun
                            </div>
                        </div>

                        <div class="col-md-5">
                            <small class="text-muted">Jenis Kelamin</small>
                            <div>
                                @if($record->jenis_kelamin == 'L')
                                    <span class="badge bg-primary">
                                        Laki-laki
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Perempuan
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted">Tanggal Lahir</small>
                            <div>
                                {{ $record->tanggal_lahir?->format('d-m-Y') }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted">Status Pasien</small>
                            <div>
                                @if($record->status_pasien == 'BPJS')
                                    <span class="badge bg-success">
                                        BPJS
                                    </span>
                                @elseif($record->status_pasien == 'Umum')
                                    <span class="badge bg-primary">
                                        Umum
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        -
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted">Tanggal Kunjungan</small>
                            <div>
                                {{ $record->tanggal_kunjungan?->format('d-m-Y') }}
                            </div>
                        </div>

                        <div class="col-md-12">
                            <small class="text-muted">Alamat</small>
                            <div>
                                {{ $record->alamat }}
                            </div>
                        </div>

                    </div>

                    <hr>

                    {{-- DATA MEDIS --}}
                    <h6 class="fw-bold text-secondary">
                        Data Medis
                    </h6>

                    <div class="row g-3">

                        <div class="col-md-12">
                            <small class="text-muted">Keluhan Penyakit</small>
                            <div>
                                {{ $record->keluhan_penyakit }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Diagnosa</small>
                            <div>
                                {{ $record->diagnosa ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Tindakan</small>
                            <div>
                                {{ $record->tindakan ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-12">
                            <small class="text-muted">Resep Obat</small>
                            <div>
                                {{ $record->resep_obat ?: '-' }}
                            </div>
                        </div>

                    </div>

                    <hr>

                    {{-- DATA KUNJUNGAN --}}
                    <h6 class="fw-bold text-secondary">
                        Data Kunjungan
                    </h6>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <small class="text-muted">
                                Dokter Penanggung Jawab
                            </small>

                            <div>
                                {{ $record->dokter_penanggung_jawab }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">
                                Tanggal Kunjungan
                            </small>

                            <div>
                                {{ $record->tanggal_kunjungan?->format('d-m-Y') }}
                            </div>
                        </div>

                        @if($record->pasien)

                        <div class="col-md-12">
                            <small class="text-muted">
                                Tautkan ke Pasien
                            </small>

                            <div>
                                <span class="badge bg-secondary font-monospace">
                                    {{ $record->pasien->no_rekam_medis }}
                                </span>

                                {{ $record->pasien->nama }}
                            </div>
                        </div>

                        @endif

                    </div>

                </div>
            </div>

        </div>

        {{-- UPLOAD DOKUMEN --}}
        <div class="col-lg-4">

            <div class="card shadow-sm">

                <div class="card-header fw-bold">
                    📎 Upload Dokumen Arsip
                </div>

                <div class="card-body">

                    <form action="{{ route('poligigi.dokumen.upload', $record->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Dokumen
                            </label>

                            <input type="text"
                                   name="nama_dokumen"
                                   class="form-control"
                                   placeholder="contoh: Hasil Lab Darah"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Tipe Dokumen
                            </label>

                            <select name="tipe_dokumen"
                                    class="form-select"
                                    required>

                                <option value="surat_rujukan">Surat Rujukan</option>
                                <option value="hasil_lab">Hasil Lab</option>
                                <option value="rekam_medis">Rekam Medis</option>
                                <option value="resep">Resep</option>
                                <option value="foto_rontgen">Foto Rontgen</option>
                                <option value="informed_consent">Informed Consent</option>
                                <option value="lainnya">Lainnya</option>

                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                File (PDF/JPG/PNG, max 5MB)
                            </label>

                            <input type="file"
                                   name="file"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Keterangan
                            </label>

                            <textarea name="keterangan"
                                      rows="2"
                                      class="form-control"
                                      placeholder="Opsional..."></textarea>
                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100">
                            ⬆️ Upload
                        </button>

                    </form>

                </div>

            </div>

        </div>

        {{-- DOKUMEN TERSIMPAN --}}
        <div class="col-12">

            <div class="card shadow-sm">

                <div class="card-header fw-bold">
                    📁 Dokumen Tersimpan ({{ $record->dokumen->count() }})
                </div>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover mb-0">

                        <thead class="table-light">

                            <tr>
                                <th>Nama Dokumen</th>
                                <th>Tipe</th>
                                <th>File</th>
                                <th>Ukuran</th>
                                <th>Diupload Oleh</th>
                                <th>Tanggal</th>
                                <th width="80">Aksi</th>
                            </tr>

                        </thead>

                        <tbody>

                        @forelse($record->dokumen as $dokumen)

                            <tr>

                                <td>{{ $dokumen->nama_dokumen }}</td>

                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $dokumen->tipe_dokumen }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ asset('storage/'.$dokumen->file_path) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-primary">
                                        📄 Lihat File
                                    </a>
                                </td>

                                <td>
                                    {{ number_format($dokumen->file_size / 1024, 1) }} KB
                                </td>

                                <td>
                                    {{ $dokumen->uploadedBy->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $dokumen->created_at->format('d-m-Y') }}
                                </td>

                                <td>

                                    <form action="{{ route('poligigi.dokumen.hapus', $dokumen->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('DELETE')


                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Hapus dokumen ini?')">
                                            🗑
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">
                                    Belum ada dokumen yang diupload
                                </td>
                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection