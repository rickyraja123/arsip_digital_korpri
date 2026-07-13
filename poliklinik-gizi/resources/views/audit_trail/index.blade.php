@extends('layouts.app')

@section('title', 'Audit Trail — Log Aktivitas')

@section('content')
<div class="container-fluid px-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">📋 Audit Trail</h4>
            <small class="text-muted">Riwayat seluruh aktivitas sistem</small>
        </div>
    </div>

    {{-- Filter --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('audit-trail.index') }}" class="row g-2">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control form-control-sm"
                           placeholder="Cari deskripsi aktivitas..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="action" class="form-select form-select-sm">
                        <option value="">Semua Aksi</option>
                        <option value="created"  {{ request('action') === 'created'  ? 'selected' : '' }}>Ditambahkan</option>
                        <option value="updated"  {{ request('action') === 'updated'  ? 'selected' : '' }}>Diubah</option>
                        <option value="deleted"  {{ request('action') === 'deleted'  ? 'selected' : '' }}>Dihapus</option>
                        <option value="restored" {{ request('action') === 'restored' ? 'selected' : '' }}>Dipulihkan</option>
                        <option value="exported" {{ request('action') === 'exported' ? 'selected' : '' }}>Diekspor</option>
                        <option value="uploaded" {{ request('action') === 'uploaded' ? 'selected' : '' }}>Upload Dokumen</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="model_type" class="form-select form-select-sm">
                        <option value="">Semua Modul</option>
                        <option value="Pasien"  {{ request('model_type') === 'Pasien'  ? 'selected' : '' }}>Data Pasien</option>
                        <option value="PoliAnak" {{ request('model_type') === 'PoliAnak' ? 'selected' : '' }}>Poli Anak</option>
                        <option value="PoliGigi" {{ request('model_type') === 'PoliGigi' ? 'selected' : '' }}>Poli Gigi</option>
                        <option value="PoliKia"  {{ request('model_type') === 'PoliKia'  ? 'selected' : '' }}>Poli KIA</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="tanggal_dari" class="form-control form-control-sm"
                           value="{{ request('tanggal_dari') }}" placeholder="Dari tanggal">
                </div>
                <div class="col-md-2">
                    <input type="date" name="tanggal_sampai" class="form-control form-control-sm"
                           value="{{ request('tanggal_sampai') }}" placeholder="Sampai tanggal">
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-sm mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="px-3 py-2">#</th>
                            <th>Waktu</th>
                            <th>Pengguna</th>
                            <th>Aksi</th>
                            <th>Modul</th>
                            <th>Deskripsi</th>
                            <th>IP</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $i => $log)
                        <tr>
                            <td class="px-3 text-muted small">{{ $logs->firstItem() + $i }}</td>
                            <td class="small">
                                <div>{{ $log->created_at->isoFormat('D MMM Y') }}</div>
                                <div class="text-muted">{{ $log->created_at->format('H:i:s') }}</div>
                            </td>
                            <td class="small">{{ $log->user->name ?? '<i class="text-muted">Sistem</i>' }}</td>
                            <td>
                                <span class="badge bg-{{ $log->action_color }}">
                                    {{ $log->action_label }}
                                </span>
                            </td>
                            <td class="small text-muted">{{ $log->model_label }}</td>
                            <td class="small">{{ $log->description }}</td>
                            <td class="small text-muted font-monospace">{{ $log->ip_address ?? '-' }}</td>
                            <td>
                                @if($log->old_values || $log->new_values)
                                <a href="{{ route('audit-trail.show', $log) }}"
                                   class="btn btn-outline-secondary btn-sm py-0 px-2">
                                    Detail
                                </a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                Belum ada aktivitas tercatat.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($logs->hasPages())
        <div class="card-footer">
            {{ $logs->links() }}
        </div>
        @endif
    </div>

</div>
@endsection