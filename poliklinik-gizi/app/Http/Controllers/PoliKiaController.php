<?php

namespace App\Http\Controllers;

use App\Models\PoliKia;
use App\Models\Pasien;
use App\Models\Activity;
use App\Models\DokumenArsip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class PoliKiaController extends Controller
{
    public function index(Request $request)
    {
        $records = PoliKia::with('pasien')
            ->filter($request->only(['search', 'bulan', 'tahun', 'status']))
            ->latest('tanggal_kunjungan')
            ->paginate(10)
            ->withQueryString();

        return view('poli_kia.index', compact('records'));
    }

        public function create()
    {
        $pasiens = Pasien::orderBy('nama')->get();

        $noArsip = PoliKia::generateNoArsip();

        return view('poli_kia.create', compact(
            'pasiens',
            'noArsip'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pasien_id'               => 'nullable|exists:pasiens,id',
            'nama_pasien'             => 'required|string|max:255',
            'umur'                    => 'required|string|max:50',
            'jenis_kelamin'           => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir'           => 'required|date',
            'alamat'                  => 'nullable|string',
            'berat_badan'             => 'nullable|numeric|min:0',
            'tinggi_badan'            => 'nullable|numeric|min:0',
            'keluhan'                 => 'required|string',
            'diagnosa'                => 'nullable|string',
            'tindakan'                => 'nullable|string',
            'resep_obat'              => 'nullable|string',
            'dokter_penanggung_jawab' => 'required|string|max:255',
            'tanggal_kunjungan'       => 'required|date',
            'status_pasien'           => 'required|in:BPJS,Umum',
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

        $validated['no_arsip'] = PoliKia::generateNoArsip();

        $record = PoliKia::create($validated);

        Activity::catat(
            action: 'created',
            description: "Menambahkan arsip poli KIA: {$record->nama_pasien} ({$record->no_arsip})",
            model: $record,
            newValues: $validated
        );

        return redirect()->route('poli-kia.index')
            ->with('success', "Arsip Poli KIA berhasil disimpan. No. Arsip: {$record->no_arsip}");
    }

    public function show(PoliKia $poliKia)
    {
        $poliKia->load(['pasien', 'dokumen.uploadedBy']);
        return view('poli_kia.show', ['record' => $poliKia]);
    }

    public function edit(PoliKia $poliKia)
    {
        $pasiens = Pasien::orderBy('nama')->get(['id', 'nama', 'no_rekam_medis']);
        return view('poli_kia.edit', ['record' => $poliKia, 'pasiens' => $pasiens]);
    }

    public function update(Request $request, PoliKia $poliKia)
    {
        $validated = $request->validate([
            'pasien_id'               => 'nullable|exists:pasiens,id',
            'nama_pasien'             => 'required|string|max:255',
            'umur'                    => 'required|string|max:50',
            'jenis_kelamin'           => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir'           => 'required|date',
            'alamat'                  => 'nullable|string',
            'berat_badan'             => 'nullable|numeric|min:0',
            'tinggi_badan'            => 'nullable|numeric|min:0',
            'keluhan'                 => 'required|string',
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

        $oldValues = $poliKia->toArray();
        $poliKia->update($validated);

        Activity::catat(
            action: 'updated',
            description: "Mengubah arsip poli KIA: {$poliKia->nama_pasien} ({$poliKia->no_arsip})",
            model: $poliKia,
            oldValues: $oldValues,
            newValues: $validated
        );

        return redirect()->route('poli-kia.index')
            ->with('success', "Arsip Poli KIA berhasil diperbarui.");
    }

    public function destroy(PoliKia $poliKia)
    {
        Activity::catat(
            action: 'deleted',
            description: "Mengarsipkan poli KIA: {$poliKia->nama_pasien} ({$poliKia->no_arsip})",
            model: $poliKia,
            oldValues: $poliKia->toArray()
        );

        $poliKia->delete();

        return redirect()->route('poli-kia.index')
            ->with('success', "Data berhasil diarsipkan.");
    }

    // ==========================================
    // EXPORT PDF
    // ==========================================

    public function exportPdf(Request $request)
    {
        $records = PoliKia::with('pasien')
            ->filter($request->only(['search', 'bulan', 'tahun', 'status']))
            ->latest('tanggal_kunjungan')
            ->get();

        $pdf = Pdf::loadView('poli_kia.export_pdf', compact('records'))
                  ->setPaper('a4', 'landscape');

        Activity::catat(
            action: 'exported',
            description: "Export PDF data poli KIA (" . $records->count() . " data)",
        );

        return $pdf->download('arsip-poli-kia-' . date('Ymd-His') . '.pdf');
    }

    // ==========================================
    // UPLOAD DOKUMEN
    // ==========================================

    public function uploadDokumen(Request $request, PoliKia $poliKia)
    {
        $request->validate([
            'nama_dokumen' => 'required|string|max:255',
            'tipe_dokumen' => 'required|in:surat_rujukan,hasil_lab,rekam_medis,resep,foto_rontgen,informed_consent,lainnya',
            'file'         => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'keterangan'   => 'nullable|string',
        ]);

        $file     = $request->file('file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path     = $file->storeAs('dokumen/poli-kia/' . $poliKia->id, $filename, 'public');

        DokumenArsip::create([
            'arsipable_type' => PoliKia::class,
            'arsipable_id'   => $poliKia->id,
            'pasien_id'      => $poliKia->pasien_id,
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
            description: "Upload dokumen '{$request->nama_dokumen}' untuk poli KIA: {$poliKia->nama_pasien}",
            model: $poliKia
        );

        return redirect()->route('poli-kia.show', $poliKia)
            ->with('success', "Dokumen berhasil diupload.");
    }

    public function hapusDokumen(DokumenArsip $dokumen)
    {
        Storage::disk('public')->delete($dokumen->file_path);
        $dokumen->delete();

        return back()->with('success', "Dokumen berhasil dihapus.");
    }
}