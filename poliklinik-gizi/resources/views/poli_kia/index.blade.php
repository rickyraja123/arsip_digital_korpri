@extends('layouts.app')

@section('title', 'Poli KIA')

@section('content')

<div class="container my-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-0">🤰 Daftar Arsip Poli KIA</h4>
            <small class="text-muted">Kelola & cari data arsip kunjungan poli KIA</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('poli-kia.export.pdf') }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}"
               class="btn btn-danger btn-sm" target="_blank">
                📄 Export PDF
            </a>
            <a href="{{ route('poli-kia.create') }}" class="btn btn-success btn-sm">
                + Tambah Arsip
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filter --}}
    <div class="card shadow-sm mb-3">
        <div class="card-body py-2">
            <form method="GET" action="{{ route('poli-kia.index') }}" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control form-control-sm"
                           placeholder="Cari nama / no. arsip / dokter..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="bulan" class="form-select form-select-sm">
                        <option value="">Semua Bulan</option>
                        @foreach(range(1,12) as $b)
                            <option value="{{ $b }}" {{ request('bulan') == $b ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($b)->isoFormat('MMMM') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="tahun" class="form-select form-select-sm">
                        <option value="">Semua Tahun</option>
                        @foreach(range(date('Y'), 2020) as $t)
                            <option value="{{ $t }}" {{ request('tahun') == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="menunggu"          {{ request('status') == 'menunggu'          ? 'selected' : '' }}>Menunggu</option>
                        <option value="dalam_pemeriksaan" {{ request('status') == 'dalam_pemeriksaan' ? 'selected' : '' }}>Dalam Pemeriksaan</option>
                        <option value="selesai"           {{ request('status') == 'selesai'           ? 'selected' : '' }}>Selesai</option>
                        <option value="batal"             {{ request('status') == 'batal'             ? 'selected' : '' }}>Batal</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm">🔍 Filter</button>
                    <a href="{{ route('poli-kia.index') }}" class="btn btn-secondary btn-sm">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>No. Arsip</th>
                            <th>Nama Pasien</th>
                            <th>Umur</th>
                            <th>JK</th>
                            <th>BB/TB</th>
                            <th>Diagnosa</th>
                            <th>Tgl. Kunjungan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($records as $item)
                        <tr>
                            <td>{{ $records->firstItem() + $loop->index }}</td>
                            <td>
                                <span class="badge bg-purple font-monospace"
                                      style="background-color:#7c3aed">
                                    {{ $item->no_arsip ?? '-' }}
                                </span>
                            </td>
                            <td class="text-start fw-semibold">{{ $item->nama_pasien }}</td>
                            <td>{{ $item->umur }}</td>
                            <td>
                                @if($item->jenis_kelamin == 'Laki-laki')
                                    <span class="badge bg-primary">L</span>
                                @else
                                    <span class="badge bg-danger">P</span>
                                @endif
                            </td>
                            <td>
                                <small>
                                    {{ $item->berat_badan ? $item->berat_badan . ' kg' : '-' }} /
                                    {{ $item->tinggi_badan ? $item->tinggi_badan . ' cm' : '-' }}
                                </small>
                            </td>
                            <td class="text-start">{{ Str::limit($item->diagnosa ?? '-', 35) }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_kunjungan)->format('d-m-Y') }}</td>

                                <td>
                                    @if($item->status_pasien == 'BPJS')
                                        <span class="badge bg-success">BPJS</span>
                                    @elseif($item->status_pasien == 'Umum')
                                        <span class="badge bg-primary">Umum</span>
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('poli-kia.show', $item->id) }}" class="btn btn-info btn-sm">👁</a>

                                    <a href="{{ route('poli-kia.edit', $item->id) }}" class="btn btn-warning btn-sm">✏</a>

                                    <form action="{{ route('poli-kia.destroy', $item->id) }}"
                                        method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Data akan diarsipkan. Lanjutkan?')">
                                            🗑
                                        </button>
                                    </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="12" class="text-muted py-4">Data tidak ditemukan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($records->hasPages())
        <div class="card-footer">{{ $records->links() }}</div>
        @endif
    </div>

</div>
@endsection