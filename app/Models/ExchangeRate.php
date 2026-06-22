<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExchangeRate extends Model
{
    protected $fillable = [
        'rate_date',
        'buy_rate',
        'sell_rate',
        'source',
        'raw_response',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'rate_date' => 'date',
            'raw_response' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
