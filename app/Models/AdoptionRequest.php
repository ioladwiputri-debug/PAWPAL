<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AdoptionRequest extends Model
{
    protected $fillable = [
        'code',
        'user_id',
        'pet_id',
        'applicant_name',
        'phone',
        'address',
        'reason',
        'status',
        'scheduled_at',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
        ];
    }

    public const STEPS = ['Diajukan', 'Diverifikasi', 'Disetujui', 'Meet & Greet', 'Selesai'];

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function adoption(): HasOne
    {
        return $this->hasOne(Adoption::class);
    }

    public function completedSteps(): int
    {
        return match ($this->status) {
            'diajukan' => 1,
            'diverifikasi' => 2,
            'disetujui' => 3,
            'meet_greet' => 4,
            'selesai' => 5,
            'ditolak' => 1,
            default => 0,
        };
    }

    public function isRejected(): bool
    {
        return $this->status === 'ditolak';
    }
}
