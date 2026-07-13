<?php

namespace App\Http\Controllers;

use App\Models\PoliGigi;
use App\Models\Pasien;
use App\Models\Activity;
use App\Models\DokumenArsip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class PoliGigiController extends Controller
{
    public function index(Request $request)
    {
        $records = PoliGigi::latest('tanggal_kunjungan')
            ->paginate(10);

        return view('poli_gigi.index', compact('records'));
    }

    public function create()
    {
        $pasiens = Pasien::orderBy('nama')->get([
                    'id',
                    'nama',
                    'no_rekam_medis',
                    'umur',
                    'jenis_kelamin',
                    'tanggal_lahir',
                    'no_hp',
                    'alamat',
                    'status_pasien'
                ]);
        $noArsip = PoliGigi::generateNoArsip();
        return view('poli_gigi.create', compact('pasiens', 'noArsip'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pasien_id'               => 'nullable|exists:pasiens,id',
            'nama_pasien'             => 'required|string|max:255',
            'umur'                    => 'required|integer|min:0',
            'jenis_kelamin'           => 'required|in:L,P',
            'tanggal_lahir'           => 'required|date',
            'alamat'                  => 'required|string',
            'status_pasien'           => 'nullable|in:BPJS,Umum',
            'keluhan_penyakit'        => 'required|string',
            'diagnosa'                => 'nullable|string',
            'tindakan'                => 'nullable|string',
            'resep_obat'              => 'nullable|string',
            'dokter_penanggung_jawab' => 'required|string|max:255',
            'tanggal_kunjungan'       => 'required|date',
        ]);

        // =====================================================
        // AUTO LINK: jika pasien_id tidak dipilih,
        // cari otomatis berdasarkan nama_pasien ke tabel pasiens
        // =====================================================
        if (empty($validated['pasien_id'])) {
            $pasienDitemukan = Pasien::where('nama', 'like', '%' . trim($validated['nama_pasien']) . '%')
                                     ->first();
            if ($pasienDitemukan) {
                $validated['pasien_id'] = $pasienDitemukan->id;
            }
        }

        $validated['no_arsip'] = PoliGigi::generateNoArsip();

            if (!empty($validated['pasien_id'])) {

        $pasien = Pasien::find($validated['pasien_id']);

        if ($pasien) {
            $validated['status_pasien'] = $pasien->status_pasien;
        }
    }

    $validated['no_arsip'] = PoliGigi::generateNoArsip();
$record = PoliGigi::create($validated);

        Activity::catat(
            action: 'created',
            description: "Menambahkan arsip poli gigi: {$record->nama_pasien} ({$record->no_arsip})",
            model: $record,
            newValues: $validated
        );

        return redirect()->route('poligigi.index')
            ->with('success', "Arsip Poli Gigi berhasil disimpan. No. Arsip: {$record->no_arsip}");
    }

    public function show(PoliGigi $poligigi)
    {
        $poligigi->load(['pasien', 'dokumen.uploadedBy']);
        return view('poli_gigi.show', ['record' => $poligigi]);
    }

    public function edit(PoliGigi $poligigi)
    {
        $pasiens = Pasien::orderBy('nama')->get(['id', 'nama', 'no_rekam_medis']);
        return view('poli_gigi.edit', ['record' => $poligigi, 'pasiens' => $pasiens]);
    }

    public function update(Request $request, PoliGigi $poligigi)
    {
        $validated = $request->validate([
            'pasien_id'               => 'nullable|exists:pasiens,id',
            'nama_pasien'             => 'required|string|max:255',
            'umur'                    => 'required|integer|min:0',
            'jenis_kelamin'           => 'required|in:L,P',
            'tanggal_lahir'           => 'required|date',
            'alamat'                  => 'required|string',
            'keluhan_penyakit'        => 'required|string',
            'diagnosa'                => 'nullable|string',
            'tindakan'                => 'nullable|string',
            'resep_obat'              => 'nullable|string',
            'dokter_penanggung_jawab' => 'required|string|max:255',
            'tanggal_kunjungan'       => 'required|date',
            'status_pasien'           => 'required|in:BPJS,Umum',
        ]);

        // AUTO LINK saat update
        if (empty($validated['pasien_id'])) {
            $pasienDitemukan = Pasien::where('nama', 'like', '%' . trim($validated['nama_pasien']) . '%')
                                     ->first();
            if ($pasienDitemukan) {
                $validated['pasien_id'] = $pasienDitemukan->id;
            }
        }

        $oldValues = $poligigi->toArray();
        $poligigi->update($validated);

        Activity::catat(
            action: 'updated',
            description: "Mengubah arsip poli gigi: {$poligigi->nama_pasien} ({$poligigi->no_arsip})",
            model: $poligigi,
            oldValues: $oldValues,
            newValues: $validated
        );

        return redirect()->route('poligigi.index')
            ->with('success', "Arsip Poli Gigi berhasil diperbarui.");
    }

    public function destroy(PoliGigi $poligigi)
    {
        Activity::catat(
            action: 'deleted',
            description: "Mengarsipkan poli gigi: {$poligigi->nama_pasien} ({$poligigi->no_arsip})",
            model: $poligigi,
            oldValues: $poligigi->toArray()
        );

        $poligigi->delete();

        return redirect()->route('poligigi.index')
            ->with('success', "Data berhasil diarsipkan.");
    }

    // ==========================================
    // EXPORT PDF
    // ==========================================

    public function exportPdf(Request $request)
    {
        $records = PoliGigi::with('pasien')
            ->filter($request->only(['search', 'bulan', 'tahun', 'status']))
            ->latest('tanggal_kunjungan')
            ->get();

        $pdf = Pdf::loadView('poli_gigi.export_pdf', compact('records'))
                  ->setPaper('a4', 'landscape');

        Activity::catat(
            action: 'exported',
            description: "Export PDF data poli gigi (" . $records->count() . " data)",
        );

        return $pdf->download('arsip-poli-gigi-' . date('Ymd-His') . '.pdf');
    }

    // ==========================================
    // UPLOAD DOKUMEN
    // ==========================================

    public function uploadDokumen(Request $request, PoliGigi $poligigi)
    {
        $request->validate([
            'nama_dokumen' => 'required|string|max:255',
            'tipe_dokumen' => 'required|in:surat_rujukan,hasil_lab,rekam_medis,resep,foto_rontgen,informed_consent,lainnya',
            'file'         => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'keterangan'   => 'nullable|string',
        ]);

        $file     = $request->file('file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path     = $file->storeAs('dokumen/poli-gigi/' . $poligigi->id, $filename, 'public');

        DokumenArsip::create([
            'arsipable_type' => PoliGigi::class,
            'arsipable_id'   => $poligigi->id,
            'pasien_id'      => $poligigi->pasien_id,
            'uploaded_by'    => auth()->id(),
            'nama_dokumen'   => $request->nama_dokumen,
            'tipe_dokumen'   => $request->tipe_dokumen,
            'file_path'      => $path,
            'file_name'      => $file->getClientOriginalName(),
            'file_type'      => $file->getClientOriginalExtension(),
            'file_size'      => $file->getSize(),
            'keterangan'     => $request->keterangan,
        ]);

        Activity::catat(
            action: 'uploaded',
            description: "Upload dokumen '{$request->nama_dokumen}' untuk poli gigi: {$poligigi->nama_pasien}",
            model: $poligigi
        );

        return redirect()->route('poligigi.show', $poligigi)
            ->with('success', "Dokumen berhasil diupload.");
    }

    public function hapusDokumen(DokumenArsip $dokumen)
    {
        Storage::disk('public')->delete($dokumen->file_path);
        $dokumen->delete();

        return back()->with('success', "Dokumen berhasil dihapus.");
    }
}