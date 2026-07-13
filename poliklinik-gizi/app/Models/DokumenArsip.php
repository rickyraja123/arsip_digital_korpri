<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class DokumenArsip extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'dokumen_arsip';

    protected $fillable = [
        'arsipable_type',
        'arsipable_id',
        'pasien_id',
        'uploaded_by',
        'nama_dokumen',
        'tipe_dokumen',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'keterangan',
    ];

    // ==========================================
    // RELASI
    // ==========================================

    public function arsipable()
    {
        return $this->morphTo();
    }

    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'pasien_id');
    }

    public function uploadedBy()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // ==========================================
    // ACCESSOR
    // ==========================================

    public function getUrlAttribute(): string
    {
        return Storage::url($this->file_path);
    }

    public function getFileSizeFormattedAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes < 1024)       return "{$bytes} B";
        if ($bytes < 1048576)    return round($bytes / 1024, 1) . " KB";
        return round($bytes / 1048576, 1) . " MB";
    }

    public function getTipeLabelAttribute(): string
    {
        return match ($this->tipe_dokumen) {
            'surat_rujukan'  => 'Surat Rujukan',
            'hasil_lab'      => 'Hasil Lab',
            'rekam_medis'    => 'Rekam Medis',
            'resep'          => 'Resep',
            'foto_rontgen'   => 'Foto Rontgen',
            'informed_consent' => 'Informed Consent',
            default          => 'Lainnya',
        };
    }

    public function getIsImageAttribute(): bool
    {
        return in_array(strtolower($this->file_type), ['jpg', 'jpeg', 'png', 'webp']);
    }

    public function getIsPdfAttribute(): bool
    {
        return strtolower($this->file_type) === 'pdf';
    }
}