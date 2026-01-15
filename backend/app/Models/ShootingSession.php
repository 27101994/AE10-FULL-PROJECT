<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShootingSession extends Model
{
    protected $fillable = [
        'user_id',
        'match_name',
        'event_type',
        'total_score',
        'total_score_decimal',
        'saved_at',
    ];

    protected $casts = [
        'saved_at' => 'datetime',
        'total_score' => 'decimal:2',
        'total_score_decimal' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shots()
    {
        return $this->hasMany(Shot::class);
    }
}
