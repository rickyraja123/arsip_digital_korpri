@extends('layouts.app')

@section('title', 'Detail Arsip Poli KIA')

@section('content')

<div class="container my-4">

    <div class="mb-3 d-flex justify-content-between align-items-center">
        <a href="{{ route('poli-kia.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
        <a href="{{ route('poli-kia.edit', $record->id) }}" class="btn btn-warning btn-sm">✏️ Edit</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3">

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header fw-bold text-white d-flex justify-content-between"
                     style="background-color:#7c3aed">
                    <span>🤰 Detail Arsip Poli KIA</span>
                    <span class="font-monospace">{{ $record->no_arsip ?? '-' }}</span>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <small class="text-muted">Nama Pasien</small>
                            <div class="fw-semibold">{{ $record->nama_pasien }}</div>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted">Umur</small>
                            <div>{{ $record->umur }}</div>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted">Jenis Kelamin</small>
                            <div>
                                @if($record->jenis_kelamin == 'Laki-laki')
                                    <span class="badge bg-primary">Laki-laki</span>
                                @else
                                    <span class="badge bg-danger">Perempuan</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Tanggal Lahir</small>
                            <div>{{ $record->tanggal_lahir?->format('d-m-Y') ?? '-' }}</div>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Status Pasien</small>
                            <div>
                                @if($record->status_pasien == 'BPJS')
                                    <span class="badge bg-success">BPJS</span>
                                @elseif($record->status_pasien == 'Umum')
                                    <span class="badge bg-primary">Umum</span>
                                @else
                                    <span class="badge bg-secondary">-</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Tanggal Kunjungan</small>
                            <div>{{ $record->tanggal_kunjungan?->format('d-m-Y') }}</div>
                        </div>
                        <div class="col-md-12">
                            <small class="text-muted">Alamat</small>
                            <div>{{ $record->alamat ?? '-' }}</div>
                        </div>
                    </div>

                    <hr>
                    <h6 class="fw-bold text-secondary">Data Antropometri</h6>
                    <div class="row g-2">
                        <div class="col-md-3">
                            <small class="text-muted">Berat Badan</small>
                            <div>{{ $record->berat_badan ? $record->berat_badan . ' Kg' : '-' }}</div>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted">Tinggi Badan</small>
                            <div>{{ $record->tinggi_badan ? $record->tinggi_badan . ' Cm' : '-' }}</div>
                        </div>
                    </div>

                    <hr>
                    <h6 class="fw-bold text-secondary">Data Medis</h6>
                    <div class="row g-2">
                        <div class="col-md-12">
                            <small class="text-muted">Keluhan</small>
                            <div>{{ $record->keluhan }}</div>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted">Diagnosa</small>
                            <div>{{ $record->diagnosa ?? '-' }}</div>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted">Tindakan</small>
                            <div>{{ $record->tindakan ?? '-' }}</div>
                        </div>
                        <div class="col-md-12">
                            <small class="text-muted">Resep Obat</small>
                            <div>{{ $record->resep_obat ?? '-' }}</div>
                        </div>
                    </div>

                    <hr>
                    <h6 class="fw-bold text-secondary">Dokter & Referensi</h6>
                    <div class="row g-2">
                        <div class="col-md-12">
                            <small class="text-muted">Dokter Penanggung Jawab</small>
                            <div>{{ $record->dokter_penanggung_jawab ?? '-' }}</div>
                        </div>
                        @if($record->pasien)
                        <div class="col-md-12">
                            <small class="text-muted">Tautkan ke Pasien</small>
                            <div>
                                <span class="badge bg-secondary font-monospace">{{ $record->pasien->no_rekam_medis }}</span>
                                {{ $record->pasien->nama }}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Upload Dokumen --}}
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header fw-bold">📎 Upload Dokumen Arsip</div>
                <div class="card-body">
                    <form action="{{ route('poli-kia.dokumen.upload', $record->id) }}"
                          method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label form-label-sm fw-semibold">Nama Dokumen</label>
                            <input type="text" name="nama_dokumen" class="form-control form-control-sm"
                                   placeholder="contoh: Kartu Ibu" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label form-label-sm fw-semibold">Tipe Dokumen</label>
                            <select name="tipe_dokumen" class="form-select form-select-sm" required>
                                <option value="surat_rujukan">Surat Rujukan</option>
                                <option value="hasil_lab">Hasil Lab</option>
                                <option value="rekam_medis">Rekam Medis</option>
                                <option value="resep">Resep</option>
                                <option value="foto_rontgen">Foto Rontgen</option>
                                <option value="informed_consent">Informed Consent</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label form-label-sm fw-semibold">File <small class="text-muted">(PDF/JPG/PNG, max 5MB)</small></label>
                            <input type="file" name="file" class="form-control form-control-sm"
                                   accept=".pdf,.jpg,.jpeg,.png" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label form-label-sm fw-semibold">Keterangan</label>
                            <textarea name="keterangan" class="form-control form-control-sm" rows="2"
                                      placeholder="Opsional..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100">⬆️ Upload</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Daftar Dokumen --}}
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header fw-bold">📁 Dokumen Tersimpan ({{ $record->dokumen->count() }})</div>
                <div class="card-body p-0">
                    @if($record->dokumen->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead class="table-secondary">
                                <tr>
                                    <th class="px-3">Nama Dokumen</th>
                                    <th>Tipe</th>
                                    <th>File</th>
                                    <th>Ukuran</th>
                                    <th>Diupload Oleh</th>
                                    <th>Tanggal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($record->dokumen as $dok)
                                <tr>
                                    <td class="px-3">{{ $dok->nama_dokumen }}</td>
                                    <td><span class="badge bg-secondary">{{ $dok->tipe_label }}</span></td>
                                    <td>
                                        <a href="{{ Storage::url($dok->file_path) }}" target="_blank"
                                           class="btn btn-outline-primary btn-sm py-0">
                                            @if($dok->is_pdf) 📄 @else 🖼️ @endif
                                            {{ $dok->file_name }}
                                        </a>
                                    </td>
                                    <td><small>{{ $dok->file_size_formatted }}</small></td>
                                    <td><small>{{ $dok->uploadedBy->name ?? '-' }}</small></td>
                                    <td><small>{{ $dok->created_at->format('d-m-Y') }}</small></td>
                                    <td>
                                        <form action="{{ route('poli-kia.dokumen.hapus', $dok->id) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm py-0"
                                                onclick="return confirm('Hapus dokumen ini?')">🗑</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center text-muted py-4">Belum ada dokumen yang diupload.</div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@endsection