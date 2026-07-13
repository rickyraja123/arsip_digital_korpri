@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 fw-bold">Detail Pasien</h4>
        <a href="{{ route('pasien.index') }}" class="btn btn-secondary btn-sm">
            ← Kembali
        </a>
    </div>

    {{-- INFORMASI PASIEN --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-bold" style="background:#1a1a2e; color:#fff;">
            Informasi Pasien
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <td width="190"><strong>No Rekam Medis</strong></td>
                            <td>: {{ $pasien->no_rekam_medis }}</td>
                        </tr>
                        <tr>
                            <td><strong>Nama Lengkap</strong></td>
                            <td>: {{ $pasien->nama }}</td>
                        </tr>
                        <tr>
                            <td><strong>Jenis Kelamin</strong></td>
                            <td>: {{ $pasien->jenis_kelamin_label }}</td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal Lahir</strong></td>
                            <td>: {{ $pasien->tanggal_lahir->format('d-m-Y') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Umur</strong></td>
                            <td>: {{ $pasien->umur }} tahun</td>
                        </tr>
                        <tr>
                            <td><strong>Keluhan</strong></td>
                            <td>: {{ $pasien->keluhan_penyakit }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <td width="190"><strong>Status Pasien</strong></td>
                            <td>:
                                @if($pasien->status_pasien === 'BPJS')
                                    <span class="badge bg-success">BPJS</span>
                                @elseif($pasien->status_pasien === 'Umum')
                                    <span class="badge bg-info text-dark">Umum</span>
                                @else
                                    <span class="badge bg-warning text-dark">
                                        {{ $pasien->status_pasien }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>No HP</strong></td>
                            <td>: {{ $pasien->no_hp ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Alamat</strong></td>
                            <td>: {{ $pasien->alamat }}</td>
                        </tr>
                        <tr>
                            <td><strong>Dokter PJ</strong></td>
                            <td>: {{ $pasien->dokter_penanggung_jawab }}</td>
                        </tr>
                        <tr>
                            <td><strong>Tgl Kunjungan</strong></td>
                            <td>: {{ $pasien->tanggal_kunjungan->format('d-m-Y') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Total Semua Kunjungan</strong></td>
                            <td>:
                                <strong class="text-primary">
                                    {{ $pasien->total_kunjungan }}
                                </strong> kunjungan
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- RINGKASAN COUNT KUNJUNGAN --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-success shadow-sm text-center">
                <div class="card-body py-3">
                    <h2 class="mb-0 fw-bold">{{ $pasien->poli_anak_count }}</h2>
                    <small>Kunjungan Poli Anak</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-primary shadow-sm text-center">
                <div class="card-body py-3">
                    <h2 class="mb-0 fw-bold">{{ $pasien->poli_gigi_count }}</h2>
                    <small>Kunjungan Poli Gigi</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning shadow-sm text-center">
                <div class="card-body py-3">
                    <h2 class="mb-0 fw-bold">{{ $pasien->poli_kia_count }}</h2>
                    <small>Kunjungan Poli KIA</small>
                </div>
            </div>
        </div>
    </div>

    {{-- ================================================ --}}
    {{-- RIWAYAT POLI ANAK                                --}}
    {{-- ================================================ --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-bold bg-success text-white">
            Riwayat Poli Anak
            <span class="badge bg-white text-success ms-2">
                {{ $pasien->poli_anak_count }} kunjungan
            </span>
        </div>
        <div class="card-body p-0">
            @if($pasien->poliAnak->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>No Arsip</th>
                            <th>Nama Anak</th>
                            <th>Keluhan</th>
                            <th>Diagnosa</th>
                            <th>Tindakan</th>
                            <th>Resep Obat</th>
                            <th>Dokter PJ</th>
                            <th>Status</th>
                            <th>Tgl Kunjungan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pasien->poliAnak as $i => $k)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $k->no_arsip ?? '-' }}</td>
                            <td>{{ $k->nama_anak }}</td>
                            <td>{{ $k->keluhan_penyakit }}</td>
                            <td>{{ $k->diagnosa ?? '-' }}</td>
                            <td>{{ $k->tindakan ?? '-' }}</td>
                            <td>{{ $k->resep_obat ?? '-' }}</td>
                            <td>{{ $k->dokter_penanggung_jawab }}</td>
                            <td>
                                @php
                                    $badge = match($k->status_kunjungan) {
                                        'selesai'           => 'bg-success',
                                        'menunggu'          => 'bg-warning text-dark',
                                        'dalam_pemeriksaan' => 'bg-info text-dark',
                                        'batal'             => 'bg-danger',
                                        default             => 'bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $badge }}">
                                    {{ ucfirst(str_replace('_', ' ', $k->status_kunjungan)) }}
                                </span>
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($k->tanggal_kunjungan)->format('d-m-Y') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
                <p class="text-muted p-3 mb-0">
                    Belum ada riwayat kunjungan di Poli Anak.
                </p>
            @endif
        </div>
    </div>

    {{-- ================================================ --}}
    {{-- RIWAYAT POLI GIGI                                --}}
    {{-- ================================================ --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-bold bg-primary text-white">
            Riwayat Poli Gigi
            <span class="badge bg-white text-primary ms-2">
                {{ $pasien->poli_gigi_count }} kunjungan
            </span>
        </div>
        <div class="card-body p-0">
            @if($pasien->poliGigi->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>No Arsip</th>
                            <th>Keluhan</th>
                            <th>Diagnosa</th>
                            <th>Tindakan</th>
                            <th>Resep Obat</th>
                            <th>Dokter</th>
                            <th>Status</th>
                            <th>Tgl Kunjungan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pasien->poliGigi as $i => $k)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $k->no_arsip ?? '-' }}</td>
                            <td>{{ $k->keluhan_penyakit }}</td>
                            <td>{{ $k->diagnosa ?? '-' }}</td>
                            <td>{{ $k->tindakan ?? '-' }}</td>
                            <td>{{ $k->resep_obat ?? '-' }}</td>
                            <td>{{ $k->dokter_penanganan }}</td>
                            <td>
                                @php
                                    $badge = match($k->status_kunjungan) {
                                        'selesai'           => 'bg-success',
                                        'menunggu'          => 'bg-warning text-dark',
                                        'dalam_pemeriksaan' => 'bg-info text-dark',
                                        'batal'             => 'bg-danger',
                                        default             => 'bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $badge }}">
                                    {{ ucfirst(str_replace('_', ' ', $k->status_kunjungan)) }}
                                </span>
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($k->tanggal_kunjungan)->format('d-m-Y') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
                <p class="text-muted p-3 mb-0">
                    Belum ada riwayat kunjungan di Poli Gigi.
                </p>
            @endif
        </div>
    </div>

    {{-- ================================================ --}}
    {{-- RIWAYAT POLI KIA                                 --}}
    {{-- ================================================ --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-bold bg-warning">
            Riwayat Poli KIA
            <span class="badge bg-white text-warning ms-2">
                {{ $pasien->poli_kia_count }} kunjungan
            </span>
        </div>
        <div class="card-body p-0">
            @if($pasien->poliKia->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>No Arsip</th>
                            <th>Keluhan</th>
                            <th>Diagnosa</th>
                            <th>Berat Badan</th>
                            <th>Tinggi Badan</th>
                            <th>Tindakan</th>
                            <th>Resep Obat</th>
                            <th>Dokter PJ</th>
                            <th>Status</th>
                            <th>Tgl Kunjungan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pasien->poliKia as $i => $k)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $k->no_arsip ?? '-' }}</td>
                            <td>{{ $k->keluhan }}</td>
                            <td>{{ $k->diagnosa ?? '-' }}</td>
                            <td>{{ $k->berat_badan ? $k->berat_badan.' kg' : '-' }}</td>
                            <td>{{ $k->tinggi_badan ? $k->tinggi_badan.' cm' : '-' }}</td>
                            <td>{{ $k->tindakan ?? '-' }}</td>
                            <td>{{ $k->resep_obat ?? '-' }}</td>
                            <td>{{ $k->dokter_penanggung_jawab ?? '-' }}</td>
                            <td>
                                @php
                                    $badge = match($k->status_kunjungan) {
                                        'selesai'           => 'bg-success',
                                        'menunggu'          => 'bg-warning text-dark',
                                        'dalam_pemeriksaan' => 'bg-info text-dark',
                                        'batal'             => 'bg-danger',
                                        default             => 'bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $badge }}">
                                    {{ ucfirst(str_replace('_', ' ', $k->status_kunjungan)) }}
                                </span>
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($k->tanggal_kunjungan)->format('d-m-Y') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
                <p class="text-muted p-3 mb-0">
                    Belum ada riwayat kunjungan di Poli KIA.
                </p>
            @endif
        </div>
    </div>

</div>
@endsection