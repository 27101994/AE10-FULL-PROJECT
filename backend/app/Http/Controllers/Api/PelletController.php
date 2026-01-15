<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PelletController extends Controller
{
    public function index(Request $request)
    {
        return $request->user()->pelletTests()->orderBy('created_at', 'desc')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'weaponName' => 'required|string',
            'pelletName' => 'required|string',
            'batchNumber' => 'nullable|string',
            'pelletWeight' => 'nullable|string',
            'caliber' => 'nullable|string',
            'weaponType' => 'required|string',
            'groupDiameter' => 'required|numeric',
            'shots' => 'required|array', // array of shot objects {x, y}
        ]);

        $test = $request->user()->pelletTests()->create([
            'weapon_name' => $validated['weaponName'],
            'pellet_name' => $validated['pelletName'],
            'batch_number' => $validated['batchNumber'],
            'pellet_weight' => $validated['pelletWeight'],
            'caliber' => $validated['caliber'],
            'weapon_type' => $validated['weaponType'],
            'group_diameter' => $validated['groupDiameter'],
            'shots_json' => $validated['shots'],
        ]);

        return response()->json($test, 201);
    }
}
