<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PoliAnak extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'poli_anak';

    protected $fillable = [
        'pasien_id',
        'no_arsip',
        'nama_anak',
        'umur',
        'jenis_kelamin',
        'alamat',
        'keluhan_penyakit',
        'tanggal_lahir',
        'no_hp',
        'diagnosa',
        'tindakan',
        'resep_obat',
        'dokter_penanggung_jawab',
        'tanggal_kunjungan',
        'status_pasien',
    ];

    protected $casts = [
        'tanggal_lahir'     => 'date',
        'tanggal_kunjungan' => 'date',
    ];

    // ==========================================
    // RELASI
    // ==========================================

    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'pasien_id');
    }

    public function dokumen()
    {
        return $this->morphMany(DokumenArsip::class, 'arsipable');
    }

    // ==========================================
    // GENERATE NO ARSIP OTOMATIS
    // ==========================================

    public static function generateNoArsip(): string
    {
        $year  = date('Y');
        $month = date('m');
        $last  = self::withTrashed()
                     ->where('no_arsip', 'like', "PA-{$year}{$month}-%")
                     ->count();
        $urut  = str_pad($last + 1, 4, '0', STR_PAD_LEFT);
        return "PA-{$year}{$month}-{$urut}";
    }

    // ==========================================
    // SCOPE FILTER
    // ==========================================

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($q, $search) {
            $q->where('nama_anak', 'like', "%{$search}%")
              ->orWhere('no_arsip', 'like', "%{$search}%")
              ->orWhere('dokter_penanggung_jawab', 'like', "%{$search}%");
        });

        $query->when($filters['bulan'] ?? null, function ($q, $bulan) {
            $q->whereMonth('tanggal_kunjungan', $bulan);
        });

        $query->when($filters['tahun'] ?? null, function ($q, $tahun) {
            $q->whereYear('tanggal_kunjungan', $tahun);
        });

        $query->when($filters['status_pasien'] ?? null, function ($q, $status) {
             $q->where('status_pasien', $status);
        });
    }
}