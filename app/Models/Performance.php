<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Performance extends Model
{
    protected $fillable = [
        'genre_id',
        'title',
        'makers',
        'description',
        'duration_minutes',
        'minimum_age',
        'ticket_price_cents',
    ];

    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class);
    }

    public function showDates(): HasMany
    {
        return $this->hasMany(ShowDate::class);
    }
}