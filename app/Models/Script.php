<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Script extends Model
{
    protected $fillable = [
        'title',
        'broadcast_date',
        'edition',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'broadcast_date' => 'date',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function blocks(): HasMany
    {
        return $this->hasMany(ScriptBlock::class)->orderBy('sort_order');
    }
}
