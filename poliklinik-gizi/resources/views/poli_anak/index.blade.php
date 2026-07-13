@extends('layouts.app')

@section('title', 'Poli Anak')

@section('content')

<div class="container my-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-0">🧒 Daftar Arsip Poli Anak</h4>
            <small class="text-muted">
                Kelola & cari data arsip kunjungan poli anak
            </small>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('poli_anak.export.pdf') }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}"
               class="btn btn-danger btn-sm"
               target="_blank">
                📄 Export PDF
            </a>

            <a href="{{ route('poli_anak.create') }}"
               class="btn btn-success btn-sm">
                + Tambah Arsip
            </a>
        </div>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filter --}}
    <div class="card shadow-sm mb-3">
        <div class="card-body py-2">

            <form method="GET"
                  action="{{ route('poli_anak.index') }}"
                  class="row g-2 align-items-center">

                <div class="col-md-3">
                    <input type="text"
                           name="search"
                           class="form-control form-control-sm"
                           placeholder="Cari nama / no. arsip..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-2">
                    <select name="bulan"
                            class="form-select form-select-sm">
                        <option value="">Semua Bulan</option>

                        @foreach(range(1,12) as $b)
                            <option value="{{ $b }}"
                                {{ request('bulan') == $b ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($b)->isoFormat('MMMM') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="tahun"
                            class="form-select form-select-sm">

                        <option value="">Semua Tahun</option>

                        @foreach(range(date('Y'), 2020) as $t)
                            <option value="{{ $t }}"
                                {{ request('tahun') == $t ? 'selected' : '' }}>
                                {{ $t }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-2">
                    <select name="status_pasien"
                            class="form-select form-select-sm">

                        <option value="">Semua Status Pasien</option>

                        <option value="BPJS"
                            {{ request('status_pasien') == 'BPJS' ? 'selected' : '' }}>
                            BPJS
                        </option>

                        <option value="Umum"
                            {{ request('status_pasien') == 'Umum' ? 'selected' : '' }}>
                            Umum
                        </option>

                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit"
                            class="btn btn-primary btn-sm">
                        🔍 Filter
                    </button>

                    <a href="{{ route('poli_anak.index') }}"
                       class="btn btn-secondary btn-sm">
                        Reset
                    </a>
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
                            <th>Nama Anak</th>
                            <th>Umur</th>
                            <th>JK</th>
                            <th>Diagnosa</th>
                            <th>Tgl. Kunjungan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($records as $item)

                        <tr>

                            <td>
                                {{ $records->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="badge bg-success font-monospace">
                                    {{ $item->no_arsip }}
                                </span>
                            </td>

                            <td class="text-start fw-semibold">
                                {{ $item->nama_anak }}
                            </td>

                            <td>
                                {{ $item->umur }} th
                            </td>

                            <td>
                                @if($item->jenis_kelamin == 'L')
                                    <span class="badge bg-primary">L</span>
                                @else
                                    <span class="badge bg-danger">P</span>
                                @endif
                            </td>

                            <td class="text-start">
                                {{ Str::limit($item->diagnosa ?? '-', 40) }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_kunjungan)->format('d-m-Y') }}
                            </td>

                            <td>
                                @if($item->status_pasien == 'BPJS')
                                    <span class="badge bg-success">
                                        BPJS
                                    </span>

                                @elseif($item->status_pasien == 'Umum')
                                    <span class="badge bg-primary">
                                        Umum
                                    </span>

                                @else
                                    <span class="badge bg-secondary">
                                        -
                                    </span>
                                @endif
                            </td>

                            <td>

                                <a href="{{ route('poli_anak.show', $item->id) }}"
                                   class="btn btn-info btn-sm"
                                   title="Detail">
                                    👁
                                </a>

                                <a href="{{ route('poli_anak.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm"
                                   title="Edit">
                                    ✏
                                </a>

                                <form action="{{ route('poli_anak.destroy', $item->id) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            title="Hapus"
                                            onclick="return confirm('Data akan diarsipkan (tidak dihapus permanen). Lanjutkan?')">
                                        🗑
                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="9"
                                class="text-muted py-4">
                                Data tidak ditemukan
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        @if($records->hasPages())
        <div class="card-footer">
            {{ $records->links('pagination::bootstrap-5') }}
        </div>
        @endif

    </div>

</div>

@endsection