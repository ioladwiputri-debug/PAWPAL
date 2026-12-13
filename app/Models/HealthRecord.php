<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthRecord extends Model
{
    protected $fillable = ['pet_id', 'type', 'checked_at', 'notes'];

    protected function casts(): array
    {
        return [
            'checked_at' => 'date',
        ];
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }

    public function getCheckedLabelAttribute(): string
    {
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        return $this->checked_at->day.' '.$months[$this->checked_at->month - 1].' '.$this->checked_at->year;
    }
}
