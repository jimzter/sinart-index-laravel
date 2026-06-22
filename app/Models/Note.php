<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Note extends Model
{
    protected $fillable = [
        'title',
        'content',
        'assigned_user_id',
        'created_by',
        'is_reviewed',
        'note_date',
        'status',
        'observations',
    ];

    protected function casts(): array
    {
        return [
            'is_reviewed' => 'boolean',
            'note_date' => 'date',
        ];
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function nameStrips(): HasMany
    {
        return $this->hasMany(NoteNameStrip::class)->orderBy('sort_order');
    }

    public function infoStrips(): HasMany
    {
        return $this->hasMany(NoteInfoStrip::class)->orderBy('sort_order');
    }

    public function scriptBlocks(): HasMany
    {
        return $this->hasMany(ScriptBlock::class);
    }
}
