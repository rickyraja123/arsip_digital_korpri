<?php

namespace App\Http\Controllers;

use App\Models\PoliAnak;
use App\Models\Pasien;
use App\Models\Activity;
use App\Models\DokumenArsip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class PoliAnakController extends Controller
{
    public function index(Request $request)
    {
        $records = PoliAnak::with('pasien')
            ->filter($request->only(['search', 'bulan', 'tahun', 'status']))
            ->latest('tanggal_kunjungan')
            ->paginate(10)
            ->withQueryString();

        return view('poli_anak.index', compact('records'));
    }

    public function create()
{
    $pasiens = Pasien::orderBy('nama')->get();

    $noArsip = PoliAnak::generateNoArsip();

    return view('poli_anak.create', compact('pasiens', 'noArsip'));
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pasien_id'               => 'nullable|exists:pasiens,id',
            'nama_anak'               => 'required|string|max:255',
            'umur'                    => 'required|integer|min:0',
            'jenis_kelamin'           => 'required|string',
            'alamat'                  => 'required|string',
            'keluhan_penyakit'        => 'required|string',
            'tanggal_lahir'           => 'required|date',
            'no_hp'                   => 'nullable|string|max:20',
            'status_pasien'           => 'nullable|string|max:50',
            'diagnosa'                => 'nullable|string',
            'tindakan'                => 'nullable|string',
            'resep_obat'              => 'nullable|string',
            'dokter_penanggung_jawab' => 'required|string|max:255',
            'tanggal_kunjungan'       => 'required|date',
            
        ]);

        // =====================================================
        // AUTO LINK: jika pasien_id tidak dipilih,
        // cari otomatis berdasarkan nama_anak ke tabel pasiens
        // =====================================================
        if (empty($validated['pasien_id'])) {
            $pasienDitemukan = Pasien::where('nama', 'like', '%' . trim($validated['nama_anak']) . '%')
                                     ->first();
            if ($pasienDitemukan) {
                $validated['pasien_id'] = $pasienDitemukan->id;
            }
        }

        $validated['no_arsip'] = PoliAnak::generateNoArsip();

        $record = PoliAnak::create($validated);

        Activity::catat(
            action: 'created',
            description: "Menambahkan arsip poli anak: {$record->nama_anak} ({$record->no_arsip})",
            model: $record,
            newValues: $validated
        );

        return redirect()->route('poli_anak.index')
            ->with('success', "Arsip Poli Anak berhasil disimpan. No. Arsip: {$record->no_arsip}");
    }

    public function show(PoliAnak $poli_anak)
    {
        $poli_anak->load(['pasien', 'dokumen.uploadedBy']);
        return view('poli_anak.show', ['record' => $poli_anak]);
    }

    public function edit(PoliAnak $poli_anak)
    {
        $pasiens = Pasien::orderBy('nama')->get(['id', 'nama', 'no_rekam_medis']);
        return view('poli_anak.edit', ['record' => $poli_anak, 'pasiens' => $pasiens]);
    }

    public function update(Request $request, PoliAnak $poli_anak)
    {
        $validated = $request->validate([
            'pasien_id'               => 'nullable|exists:pasiens,id',
            'nama_anak'               => 'required|string|max:255',
            'umur'                    => 'required|integer|min:0',
            'jenis_kelamin'           => 'required|string',
            'alamat'                  => 'required|string',
            'keluhan_penyakit'        => 'required|string',
            'tanggal_lahir'           => 'required|date',
            'no_hp'                   => 'nullable|string|max:20',
            'status_pasien'           => 'nullable|string|max:50',
            'diagnosa'                => 'nullable|string',
            'tindakan'                => 'nullable|string',
            'resep_obat'              => 'nullable|string',
            'dokter_penanggung_jawab' => 'required|string|max:255',
            'tanggal_kunjungan'       => 'required|date',
        ]);

        // AUTO LINK saat update
        if (empty($validated['pasien_id'])) {
            $pasienDitemukan = Pasien::where('nama', 'like', '%' . trim($validated['nama_anak']) . '%')
                                     ->first();
            if ($pasienDitemukan) {
                $validated['pasien_id'] = $pasienDitemukan->id;
            }
        }

        $oldValues = $poli_anak->toArray();
        $poli_anak->update($validated);

        Activity::catat(
            action: 'updated',
            description: "Mengubah arsip poli anak: {$poli_anak->nama_anak} ({$poli_anak->no_arsip})",
            model: $poli_anak,
            oldValues: $oldValues,
            newValues: $validated
        );

        return redirect()->route('poli_anak.index')
            ->with('success', "Arsip Poli Anak berhasil diperbarui.");
    }

    public function destroy(PoliAnak $poli_anak)
    {
        Activity::catat(
            action: 'deleted',
            description: "Mengarsipkan poli anak: {$poli_anak->nama_anak} ({$poli_anak->no_arsip})",
            model: $poli_anak,
            oldValues: $poli_anak->toArray()
        );

        $poli_anak->delete();

        return redirect()->route('poli_anak.index')
            ->with('success', "Data berhasil diarsipkan (tidak dihapus permanen).");
    }

    // ==========================================
    // EXPORT PDF
    // ==========================================

    public function exportPdf(Request $request)
    {
        $records = PoliAnak::with('pasien')
            ->filter($request->only(['search', 'bulan', 'tahun', 'status_pasien']))
            ->latest('tanggal_kunjungan')
            ->get();

        $pdf = Pdf::loadView('poli_anak.export_pdf', compact('records'))
                  ->setPaper('a4', 'landscape');

        Activity::catat(
            action: 'exported',
            description: "Export PDF data poli anak (" . $records->count() . " data)",
        );

        $filename = 'arsip-poli-anak-' . date('Ymd-His') . '.pdf';
        return $pdf->download($filename);
    }

    // ==========================================
    // UPLOAD DOKUMEN
    // ==========================================

    public function uploadDokumen(Request $request, PoliAnak $poli_anak)
    {
        $request->validate([
            'nama_dokumen' => 'required|string|max:255',
            'tipe_dokumen' => 'required|in:surat_rujukan,hasil_lab,rekam_medis,resep,foto_rontgen,informed_consent,lainnya',
            'file'         => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'keterangan'   => 'nullable|string',
        ]);

        $file     = $request->file('file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path     = $file->storeAs('dokumen/poli-anak/' . $poli_anak->id, $filename, 'public');

        $dokumen = DokumenArsip::create([
            'arsipable_type' => PoliAnak::class,
            'arsipable_id'   => $poli_anak->id,
            'pasien_id'      => $poli_anak->pasien_id,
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
            description: "Upload dokumen '{$request->nama_dokumen}' untuk poli anak: {$poli_anak->nama_anak} ({$poli_anak->no_arsip})",
            model: $poli_anak
        );

        return redirect()->route('poli_anak.show', $poli_anak)
            ->with('success', "Dokumen '{$request->nama_dokumen}' berhasil diupload.");
    }

    public function hapusDokumen(DokumenArsip $dokumen)
    {
        $poliAnak = $dokumen->arsipable;
        Storage::disk('public')->delete($dokumen->file_path);
        $dokumen->delete();

        Activity::catat(
            action: 'deleted',
            description: "Menghapus dokumen '{$dokumen->nama_dokumen}' dari poli anak",
            model: $poliAnak
        );

        return back()->with('success', "Dokumen berhasil dihapus.");
    }
}