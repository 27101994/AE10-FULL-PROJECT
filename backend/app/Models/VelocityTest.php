<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VelocityTest extends Model
{
    protected $fillable = [
        'user_id',
        'weapon_name',
        'pellet_name',
        'pellet_weight',
        'caliber',
        'batch_number',
        'average_velocity',
        'notes',
        'data_json',
    ];

    protected $casts = [
        'average_velocity' => 'decimal:2',
        'data_json' => 'array', // Automatically serialize/deserialize JSON
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
