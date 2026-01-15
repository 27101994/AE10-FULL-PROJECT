<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shot extends Model
{
    protected $fillable = [
        'shooting_session_id',
        'x',
        'y',
        'score',
        'score_decimal',
        'inner_ten',
        'shot_order',
    ];

    protected $casts = [
        'x' => 'decimal:2',
        'y' => 'decimal:2',
        'score' => 'decimal:2',
        'score_decimal' => 'decimal:2',
        'inner_ten' => 'boolean',
    ];

    public function session()
    {
        return $this->belongsTo(ShootingSession::class, 'shooting_session_id');
    }
}
