@extends('layouts.app')

@section('title', 'Detail Aktivitas')

@section('content')
<div class="container-fluid px-4">

    <div class="mb-4">
        <a href="{{ route('audit-trail.index') }}" class="btn btn-outline-secondary btn-sm">
            &larr; Kembali
        </a>
    </div>

    <div class="row g-4">
        {{-- Info Aktivitas --}}
        <div class="col-md-5">
            <div class="card shadow-sm h-100">
                <div class="card-header fw-semibold">
                    📋 Informasi Aktivitas
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted" style="width:40%">Waktu</td>
                            <td>{{ $activity->created_at->isoFormat('D MMMM Y, HH:mm:ss') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Pengguna</td>
                            <td>{{ $activity->user->name ?? 'Sistem' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Aksi</td>
                            <td>
                                <span class="badge bg-{{ $activity->action_color }}">
                                    {{ $activity->action_label }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Modul</td>
                            <td>{{ $activity->model_label }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">ID Record</td>
                            <td class="font-monospace">{{ $activity->model_id ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">IP Address</td>
                            <td class="font-monospace">{{ $activity->ip_address ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Deskripsi</td>
                            <td>{{ $activity->description }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- Perbandingan Data --}}
        <div class="col-md-7">
            @if($activity->old_values || $activity->new_values)
            <div class="card shadow-sm">
                <div class="card-header fw-semibold">
                    🔄 Perubahan Data
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="table-secondary">
                                <tr>
                                    <th class="px-3">Field</th>
                                    <th class="text-danger">Sebelum</th>
                                    <th class="text-success">Sesudah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $old = $activity->old_values ?? [];
                                    $new = $activity->new_values ?? [];
                                    $keys = array_unique(array_merge(array_keys($old), array_keys($new)));
                                    $skip = ['id', 'created_at', 'updated_at', 'deleted_at'];
                                @endphp
                                @foreach($keys as $key)
                                    @if(in_array($key, $skip)) @continue @endif
                                    @php
                                        $ov = $old[$key] ?? null;
                                        $nv = $new[$key] ?? null;
                                        $changed = $ov !== $nv;
                                    @endphp
                                    <tr class="{{ $changed ? 'table-warning' : '' }}">
                                        <td class="px-3 font-monospace small text-muted">{{ $key }}</td>
                                        <td class="small {{ $changed ? 'text-danger' : '' }}">
                                            {{ $ov ?? '<span class="text-muted fst-italic">kosong</span>' }}
                                        </td>
                                        <td class="small {{ $changed ? 'text-success fw-semibold' : '' }}">
                                            {{ $nv ?? '<span class="text-muted fst-italic">kosong</span>' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @else
            <div class="card shadow-sm">
                <div class="card-body text-center text-muted py-5">
                    Tidak ada detail perubahan data untuk aktivitas ini.
                </div>
            </div>
            @endif
        </div>
    </div>

</div>
@endsection