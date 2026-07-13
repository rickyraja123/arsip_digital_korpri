<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    // ── INDEX ──────────────────────────────────────
    public function index(Request $request)
    {
        $query = Pasien::withCount([
            'poliAnak',
            'poliGigi',
            'poliKia',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('no_rekam_medis', 'like', "%{$search}%");
            });
        }

        $pasiens = $query->latest()->get();

        return view('pasien.index', compact('pasiens'));
    }

    // ── SHOW ───────────────────────────────────────
    public function show(Pasien $pasien)
    {
        $pasien->load([
            'poliAnak' => fn($q) => $q->latest('tanggal_kunjungan'),
            'poliGigi' => fn($q) => $q->latest('tanggal_kunjungan'),
            'poliKia'  => fn($q) => $q->latest('tanggal_kunjungan'),
        ]);

        $pasien->loadCount([
            'poliAnak',
            'poliGigi',
            'poliKia',
        ]);

        return view('pasien.show', compact('pasien'));
    }

    // ── CREATE ─────────────────────────────────────
        public function create()
    {
        $noRekamMedis = Pasien::generateNoRekamMedis();

        return view('pasien.create', compact('noRekamMedis'));
}

    // ── STORE ──────────────────────────────────────
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'                    => 'required|string|max:255',
            'tanggal_lahir'           => 'required|date',
            'umur'                    => 'required|integer',
            'jenis_kelamin'           => 'required|in:L,P',
            'status_pasien'           => 'required',
            'alamat'                  => 'required|string',
            'no_hp'                   => 'nullable|string|max:20',
            'keluhan_penyakit'        => 'required|string',
            'dokter_penanggung_jawab' => 'required|string|max:255',
            'tanggal_kunjungan'       => 'required|date',
        ]);

        $validated['no_rekam_medis'] = Pasien::generateNoRekamMedis();

        Pasien::create($validated);

        return redirect()->route('pasien.index')
                         ->with('success', 'Data pasien berhasil ditambahkan.');
    }

    // ── EDIT ───────────────────────────────────────
    public function edit(Pasien $pasien)
    {
        return view('pasien.edit', compact('pasien'));
    }

    // ── UPDATE ─────────────────────────────────────
    public function update(Request $request, Pasien $pasien)
    {
        $validated = $request->validate([
            'nama'                    => 'required|string|max:255',
            'tanggal_lahir'           => 'required|date',
            'umur'                    => 'required|integer',
            'jenis_kelamin'           => 'required|in:L,P',
            'status_pasien'           => 'required',
            'alamat'                  => 'required|string',
            'no_hp'                   => 'nullable|string|max:20',
            'keluhan_penyakit'        => 'required|string',
            'dokter_penanggung_jawab' => 'required|string|max:255',
            'tanggal_kunjungan'       => 'required|date',
        ]);

        $pasien->update($validated);

        return redirect()->route('pasien.index')
                         ->with('success', 'Data pasien berhasil diperbarui.');
    }

    // ── DESTROY ────────────────────────────────────
    public function destroy(Pasien $pasien)
    {
        $pasien->delete();

        return redirect()->route('pasien.index')
                         ->with('success', 'Data pasien berhasil dihapus.');
    }

    // ── ARSIP ──────────────────────────────────────
    public function arsip()
    {
        $pasiens = Pasien::onlyTrashed()->latest()->get();

        return view('pasien.arsip', compact('pasiens'));
    }

    // ── RESTORE ────────────────────────────────────
    public function restore($id)
    {
        Pasien::withTrashed()->findOrFail($id)->restore();

        return redirect()->route('pasien.arsip')
                         ->with('success', 'Data pasien berhasil dipulihkan.');
    }
}