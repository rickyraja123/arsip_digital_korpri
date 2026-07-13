<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PoliKia extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'poli_kia';

    protected $fillable = [
        'pasien_id',
        'no_arsip',
        'nama_pasien',
        'umur',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat',
        'berat_badan',
        'tinggi_badan',
        'keluhan',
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
        'berat_badan'       => 'decimal:2',
        'tinggi_badan'      => 'decimal:2',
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
                     ->where('no_arsip', 'like', "KIA-{$year}{$month}-%")
                     ->count();
        $urut  = str_pad($last + 1, 4, '0', STR_PAD_LEFT);
        return "KIA-{$year}{$month}-{$urut}";
    }

    // ==========================================
    // SCOPE FILTER
    // ==========================================

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($q, $search) {
            $q->where('nama_pasien', 'like', "%{$search}%")
              ->orWhere('no_arsip', 'like', "%{$search}%")
              ->orWhere('dokter_penanggung_jawab', 'like', "%{$search}%");
        });

        $query->when($filters['bulan'] ?? null, function ($q, $bulan) {
            $q->whereMonth('tanggal_kunjungan', $bulan);
        });

        $query->when($filters['tahun'] ?? null, function ($q, $tahun) {
            $q->whereYear('tanggal_kunjungan', $tahun);
        });

        $query->when($filters['status'] ?? null, function ($q, $status) {
            $q->where('status_kunjungan', $status);
        });
    }
}