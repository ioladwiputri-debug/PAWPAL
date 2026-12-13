<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Adoption extends Model
{
    protected $fillable = ['adoption_request_id', 'adopted_at'];

    protected function casts(): array
    {
        return [
            'adopted_at' => 'date',
        ];
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(AdoptionRequest::class, 'adoption_request_id');
    }
}
