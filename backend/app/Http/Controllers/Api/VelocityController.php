<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VelocityController extends Controller
{
    public function index(Request $request)
    {
        return $request->user()->velocityTests()->orderBy('created_at', 'desc')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'weaponName' => 'required|string',
            'pelletName' => 'required|string',
            'pelletWeight' => 'nullable', // string or number allowed
            'caliber' => 'nullable',
            'batchNumber' => 'nullable', // mapped to 'place' in UI store?
            'average' => 'required|numeric', // UI sends 'average'
            'shots' => 'required|array',     // array of numbers
        ]);

        $test = $request->user()->velocityTests()->create([
            'weapon_name' => $validated['weaponName'],
            'pellet_name' => $validated['pelletName'],
            'pellet_weight' => $validated['pelletWeight'],
            'caliber' => $validated['caliber'],
            'batch_number' => $validated['batchNumber'],
            'average_velocity' => $validated['average'],
            'data_json' => $validated['shots'],
        ]);

        return response()->json($test, 201);
    }
}
