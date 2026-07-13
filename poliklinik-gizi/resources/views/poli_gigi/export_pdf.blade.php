<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Arsip Poli Gigi</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 11px; color: #1a1a2e; }
        .header { text-align: center; border-bottom: 3px solid #c0392b; padding-bottom: 12px; margin-bottom: 16px; }
        .header h1 { font-size: 15px; font-weight: 700; color: #c0392b; }
        .header h2 { font-size: 12px; font-weight: 600; margin-top: 2px; }
        .header p  { font-size: 10px; color: #555; margin-top: 2px; }
        .meta { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 10px; color: #555; }
        table { width: 100%; border-collapse: collapse; font-size: 10px; }
        thead tr { background-color: #c0392b; color: white; }
        thead th { padding: 7px 6px; text-align: left; font-weight: 600; }
        tbody tr:nth-child(even) { background-color: #fdf2f2; }
        tbody tr:nth-child(odd)  { background-color: #ffffff; }
        tbody td { padding: 6px 6px; border-bottom: 1px solid #f5c6c6; vertical-align: top; }
        .badge { display: inline-block; padding: 2px 6px; border-radius: 3px; font-size: 9px; font-weight: 600; }
        .badge-bpjs { background: #d1fae5;color: #065f46;
                    }.badge-umum { background: #dbeafe; color: #1e40af;
                    }
        .no-arsip { font-family: monospace; font-weight: 700; color: #c0392b; font-size: 10px; }
        .footer { margin-top: 20px; border-top: 1px solid #f5c6c6; padding-top: 10px;
                  display: flex; justify-content: space-between; font-size: 9px; color: #888; }
        .ttd { text-align: right; margin-top: 30px; font-size: 10px; }
        .ttd .nama { margin-top: 50px; border-top: 1px solid #333; display: inline-block; padding-top: 4px; min-width: 150px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>PUSKESMAS KORPRI KUBU RAYA</h1>
        <h2>LAPORAN ARSIP DIGITAL — POLI GIGI</h2>
        <p>Jl. Korpri, Kubu Raya, Kalimantan Barat &nbsp;|&nbsp; Telp. (0561) XXXXXXX</p>
    </div>
    <div class="meta">
        <span>Dicetak oleh: {{ auth()->user()->name ?? 'Admin' }}</span>
        <span>Tanggal cetak: {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y, HH:mm') }} WIB</span>
        <span>Total data: {{ $records->count() }} record</span>
    </div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>No. Arsip</th>
                <th>Nama Pasien</th>
                <th>Umur</th>
                <th>JK</th>
                <th>Keluhan</th>
                <th>Diagnosa</th>
                <th>Tindakan</th>
                <th>Dokter</th>
                <th>Tgl. Kunjungan</th>
                <th>Status Pasien</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $i => $r)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><span class="no-arsip">{{ $r->no_arsip ?? '-' }}</span></td>
                <td>{{ $r->nama_pasien }}</td>
                <td>{{ $r->umur }} th</td>
                <td>{{ $r->jenis_kelamin === 'L' ? 'L' : 'P' }}</td>
                <td>{{ Str::limit($r->keluhan_penyakit, 40) }}</td>
                <td>{{ Str::limit($r->diagnosa ?? '-', 40) }}</td>
                <td>{{ Str::limit($r->tindakan ?? '-', 40) }}</td>
                <td>{{ $r->dokter_penanggung_jawab }}</td>
                <td>{{ \Carbon\Carbon::parse($r->tanggal_kunjungan)->isoFormat('D MMM Y') }}</td>
                <td>
                        @if($r->status_pasien == 'BPJS')
                            <span class="badge badge-bpjs">BPJS</span>
                        @elseif($r->status_pasien == 'Umum')
                            <span class="badge badge-umum">Umum</span>
                        @else
                            -
                        @endif
                    </td>
                </td>
            </tr>
            @empty
            <tr><td colspan="11" style="text-align:center; padding:20px; color:#888;">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="footer">
        <span>Sistem Arsip Digital — Puskesmas Korpri Kubu Raya</span>
        <span>Dokumen ini digenerate secara otomatis oleh sistem</span>
    </div>
    <div class="ttd">
        <p>Kubu Raya, {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}</p>
        <p>Petugas Poli Gigi,</p>
        <p class="nama">{{ auth()->user()->name ?? '________________' }}</p>
    </div>
</body>
</html>