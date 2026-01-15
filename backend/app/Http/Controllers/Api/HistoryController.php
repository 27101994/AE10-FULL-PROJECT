<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ShootingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        // Return sessions with shots, ordered by newest
        return $request->user()->shootingSessions()
            ->with('shots')
            ->orderBy('saved_at', 'desc')
            ->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'matchName' => 'required|string',
            'eventType' => 'required|string',
            'totalScore' => 'required|numeric',
            'totalScoreDecimal' => 'required|numeric',
            'shots' => 'array|present',
            'savedAt' => 'required|date',
        ]);

        try {
            DB::beginTransaction();

            $session = $request->user()->shootingSessions()->create([
                'match_name' => $request->matchName,
                'event_type' => $request->eventType,
                'total_score' => $request->totalScore,
                'total_score_decimal' => $request->totalScoreDecimal,
                'saved_at' => $request->savedAt,
            ]);

            foreach ($request->shots as $shotData) {
                $session->shots()->create([
                    'x' => $shotData['x'],
                    'y' => $shotData['y'],
                    'score' => $shotData['score'],
                    'score_decimal' => $shotData['scoreDecimal'] ?? $shotData['score'], // Fallback if missing
                    'inner_ten' => $shotData['innerTen'] ?? false,
                    'shot_order' => $shotData['shotOrder'] ?? 0,
                ]);
            }

            DB::commit();

            return response()->json(['message' => 'Session saved successfully', 'session' => $session->load('shots')], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Failed to save session', 'error' => $e->getMessage()], 500);
        }
    }
}
