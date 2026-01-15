<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PelletTest extends Model
{
    protected $fillable = [
        'user_id',
        'weapon_name',
        'pellet_name',
        'batch_number',
        'pellet_weight',
        'caliber',
        'weapon_type',
        'group_diameter',
        'shots_json',
    ];

    protected $casts = [
        'group_diameter' => 'decimal:2',
        'shots_json' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
