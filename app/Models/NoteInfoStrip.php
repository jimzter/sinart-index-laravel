<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NoteInfoStrip extends Model
{
    protected $fillable = [
        'note_id',
        'info_text',
        'sort_order',
    ];

    public function note(): BelongsTo
    {
        return $this->belongsTo(Note::class);
    }
}
