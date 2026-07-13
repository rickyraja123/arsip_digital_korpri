<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pasien extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pasiens';

    protected $fillable = [
        'no_rekam_medis',
        'nama',
        'tanggal_lahir',
        'umur',
        'jenis_kelamin',
        'status_pasien',
        'no_hp',
        'keluhan_penyakit',
        'alamat',
        'dokter_penanggung_jawab',
        'tanggal_kunjungan',
    ];

    protected $casts = [
        'tanggal_lahir'     => 'date',
        'tanggal_kunjungan' => 'date',
    ];

    // ==========================================
    // RELASI
    // ==========================================

    public function poliAnak()
    {
        return $this->hasMany(PoliAnak::class, 'pasien_id');
    }

    public function poliGigi()
    {
        return $this->hasMany(PoliGigi::class, 'pasien_id');
    }

    public function poliKia()
    {
        return $this->hasMany(PoliKia::class, 'pasien_id');
    }

    public function dokumen()
    {
        return $this->hasMany(DokumenArsip::class, 'pasien_id');
    }

    // ==========================================
    // GENERATE NO REKAM MEDIS OTOMATIS
    // ==========================================

            public static function generateNoRekamMedis(): string
        {
            $year = date('Y');

            // Ambil nomor urut terakhir yang sudah ada, bukan pakai count()
            $last = self::withTrashed()
                        ->where('no_rekam_medis', 'like', "RM-{$year}-%")
                        ->orderByDesc('id')
                        ->first();

            if ($last) {
                // Ambil angka di belakang, misal "RM-2026-00003" → 3
                $lastNumber = (int) substr($last->no_rekam_medis, -5);
                $urut = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);
            } else {
                $urut = '00001';
            }

            return "RM-{$year}-{$urut}";
        }

    // ==========================================
    // ACCESSOR
    // ==========================================

    public function getJenisKelaminLabelAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    public function getTotalKunjunganAttribute(): int
    {
        return $this->poliAnak()->count()
             + $this->poliGigi()->count()
             + $this->poliKia()->count();
    }
}