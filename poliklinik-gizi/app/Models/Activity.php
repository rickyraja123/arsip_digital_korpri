<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'description',
        'old_values',
        'new_values',
        'ip_address',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    // ==========================================
    // RELASI
    // ==========================================

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ==========================================
    // HELPER — catat aktivitas dengan mudah
    // ==========================================

    public static function catat(
        string $action,
        string $description,
        ?Model $model = null,
        ?array $oldValues = null,
        ?array $newValues = null
    ): self {
        return self::create([
            'user_id'     => auth()->id(),
            'action'      => $action,
            'model_type'  => $model ? get_class($model) : null,
            'model_id'    => $model?->id,
            'description' => $description,
            'old_values'  => $oldValues,
            'new_values'  => $newValues,
            'ip_address'  => request()->ip(),
        ]);
    }

    // ==========================================
    // ACCESSOR — label aksi
    // ==========================================

    public function getActionLabelAttribute(): string
    {
        return match ($this->action) {
            'created'   => 'Ditambahkan',
            'updated'   => 'Diubah',
            'deleted'   => 'Dihapus',
            'restored'  => 'Dipulihkan',
            'exported'  => 'Diekspor',
            'uploaded'  => 'Upload Dokumen',
            'backup'    => 'Backup Database',
            'login'     => 'Login',
            'logout'    => 'Logout',
            default     => ucfirst($this->action),
        };
    }

    public function getActionColorAttribute(): string
    {
        return match ($this->action) {
            'created'   => 'success',
            'updated'   => 'warning',
            'deleted'   => 'danger',
            'restored'  => 'info',
            'exported'  => 'primary',
            'uploaded'  => 'secondary',
            'backup'    => 'dark',
            default     => 'secondary',
        };
    }

    public function getModelLabelAttribute(): string
    {
        return match ($this->model_type) {
            'App\\Models\\Pasien'   => 'Data Pasien',
            'App\\Models\\PoliAnak' => 'Poli Anak',
            'App\\Models\\PoliGigi' => 'Poli Gigi',
            'App\\Models\\PoliKia'  => 'Poli KIA',
            default => $this->model_type ?? '-',
        };
    }
}