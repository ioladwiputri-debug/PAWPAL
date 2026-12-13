<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Pet extends Model
{
    protected $fillable = [
        'shelter_id',
        'category_id',
        'name',
        'slug',
        'breed',
        'age_months',
        'gender',
        'status',
        'steril',
        'emoji',
        'description',
        'entered_at',
        'photo',
    ];

    protected function casts(): array
    {
        return [
            'entered_at' => 'date',
            'steril' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function shelter(): BelongsTo
    {
        return $this->belongsTo(Shelter::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function healthRecords(): HasMany
    {
        return $this->hasMany(HealthRecord::class);
    }

    public function adoptionRequests(): HasMany
    {
        return $this->hasMany(AdoptionRequest::class);
    }

    public function getGenderSymbolAttribute(): string
    {
        return $this->gender === 'male' ? '♂' : '♀';
    }

    public function getGenderLabelAttribute(): string
    {
        return $this->gender === 'male' ? 'Laki-laki' : 'Wanita';
    }

    public function getAgeLabelAttribute(): string
    {
        if ($this->age_months < 12) {
            return $this->age_months.' bulan';
        }

        return intdiv($this->age_months, 12).' tahun';
    }

    public function getEnteredLabelAttribute(): ?string
    {
        if (! $this->entered_at) {
            return null;
        }

        return $this->dateLabel($this->entered_at);
    }

    public function getStatusLabelAttribute(): string
    {
        return ucfirst($this->status);
    }

    public function dateLabel($date): string
    {
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        return $date->day.' '.$months[$date->month - 1].' '.$date->year;
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'hewan';
        $slug = $base;
        $i = 1;

        while (static::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.(++$i);
        }

        return $slug;
    }
}
