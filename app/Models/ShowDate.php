<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShowDate extends Model
{
    protected $fillable = [
        'performance_id',
        'date',
        'start_time',
        'sold_out',
    ];

    public function performance(): BelongsTo
    {
        return $this->belongsTo(Performance::class);
    }
}