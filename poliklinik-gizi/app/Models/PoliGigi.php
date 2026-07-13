<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PoliGigi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'poli_gigis';

    protected $fillable = [
        'pasien_id',
        'no_arsip',
        'nama_pasien',
        'umur',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat',
        'keluhan_penyakit',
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
        'created_at'        => 'datetime',
        'updated_at'        => 'datetime',
        'deleted_at'        => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */

    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'pasien_id');
    }

    public function dokumen()
    {
        return $this->morphMany(DokumenArsip::class, 'arsipable');
    }

    /*
    |--------------------------------------------------------------------------
    | GENERATE NOMOR ARSIP
    |--------------------------------------------------------------------------
    */

    public static function generateNoArsip(): string
    {
        $year  = date('Y');
        $month = date('m');

        $lastRecord = self::withTrashed()
            ->where('no_arsip', 'like', "PG-{$year}{$month}-%")
            ->latest('id')
            ->first();

        if ($lastRecord) {

            $lastNumber = (int) substr($lastRecord->no_arsip, -4);

            $newNumber = $lastNumber + 1;

        } else {

            $newNumber = 1;
        }

        $urut = str_pad($newNumber, 4, '0', STR_PAD_LEFT);

        return "PG-{$year}{$month}-{$urut}";
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPE FILTER
    |--------------------------------------------------------------------------
    */

    public function scopeFilter($query, array $filters)
    {
        // SEARCH
        $query->when($filters['search'] ?? false, function ($query, $search) {

            $query->where(function ($q) use ($search) {

                $q->where('nama_pasien', 'like', '%' . $search . '%')
                  ->orWhere('no_arsip', 'like', '%' . $search . '%')
                  ->orWhere('dokter_penanggung_jawab', 'like', '%' . $search . '%');

            });

        });

        // FILTER BULAN
        $query->when($filters['bulan'] ?? false, function ($query, $bulan) {

            $query->whereMonth('tanggal_kunjungan', $bulan);

        });

        // FILTER TAHUN
        $query->when($filters['tahun'] ?? false, function ($query, $tahun) {

            $query->whereYear('tanggal_kunjungan', $tahun);

        });

        // FILTER STATUS
        $query->when($filters['status'] ?? false, function ($query, $status) {

            $query->where('status_kunjungan', $status);

        });
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSOR
    |--------------------------------------------------------------------------
    */

    public function getJenisKelaminLabelAttribute()
    {
        return $this->jenis_kelamin === 'L'
            ? 'Laki-laki'
            : 'Perempuan';
    }

    public function getStatusBadgeAttribute()
    {
        return match ($this->status_kunjungan) {

            'selesai' => 'success',

            'menunggu' => 'warning',

            'dalam_pemeriksaan' => 'info',

            'batal' => 'danger',

            default => 'secondary',
        };
    }
}