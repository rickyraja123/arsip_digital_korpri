@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 fw-bold">Manajemen Data Pasien</h4>
    </div>

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- TOOLBAR --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('pasien.create') }}" class="btn btn-primary btn-sm">
            + Tambah Pasien
        </a>

        {{-- SEARCH --}}
        <form method="GET" action="{{ route('pasien.index') }}"
              class="d-flex gap-2">
            <input type="text"
                   name="search"
                   class="form-control form-control-sm"
                   placeholder="Cari pasien..."
                   value="{{ request('search') }}">
            <button class="btn btn-outline-secondary btn-sm" type="submit">
                🔍
            </button>
            @if(request('search'))
                <a href="{{ route('pasien.index') }}"
                   class="btn btn-outline-danger btn-sm">✕</a>
            @endif
        </form>
    </div>

    {{-- TABEL --}}
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead style="background:#1a1a2e; color:#fff;">
                        <tr>
                            <th>No</th>
                            <th>Nama Pasien</th>
                            <th>Umur</th>
                            <th>Jenis Kelamin</th>
                            <th>Tanggal Lahir</th>
                            <th>Alamat</th>
                            <th>Status</th>
                            <th>Tgl Kunjungan</th>
                            <th>Kunjungan Poli</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pasiens as $i => $pasien)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $pasien->nama }}</td>
                            <td>{{ $pasien->umur }} th</td>
                            <td>
                                <span class="badge bg-primary">
                                    {{ $pasien->jenis_kelamin_label }}
                                </span>
                            </td>
                            <td>{{ $pasien->tanggal_lahir->format('d-m-Y') }}</td>
                            <td>{{ $pasien->alamat }}</td>
                            <td>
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
                            <td>{{ $pasien->tanggal_kunjungan->format('d-m-Y') }}</td>

                            {{-- KOLOM KUNJUNGAN POLI --}}
                            <td>
                                <span class="badge bg-success"
                                      title="Poli Anak">
                                    Anak: {{ $pasien->poli_anak_count }}
                                </span>
                                <span class="badge bg-primary"
                                      title="Poli Gigi">
                                    Gigi: {{ $pasien->poli_gigi_count }}
                                </span>
                                <span class="badge bg-warning text-dark"
                                      title="Poli KIA">
                                    KIA: {{ $pasien->poli_kia_count }}
                                </span>
                            </td>

                            {{-- AKSI --}}
                            <td>
                                <a href="{{ route('pasien.show', $pasien->id) }}"
                                   class="btn btn-info btn-sm mb-1">
                                    🔍 Detail
                                </a>
                                <a href="{{ route('pasien.edit', $pasien->id) }}"
                                   class="btn btn-warning btn-sm mb-1">
                                    ✏️ Edit
                                </a>
                                <form action="{{ route('pasien.destroy', $pasien->id) }}"
                                      method="POST"
                                      style="display:inline"
                                      onsubmit="return confirm('Yakin hapus pasien ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm mb-1">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="12" class="text-center text-muted py-4">
                                Tidak ada data pasien.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection