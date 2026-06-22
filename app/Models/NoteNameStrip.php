<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NoteNameStrip extends Model
{
    protected $fillable = [
        'note_id',
        'person_name',
        'job_title',
        'sort_order',
    ];

    public function note(): BelongsTo
    {
        return $this->belongsTo(Note::class);
    }
}
