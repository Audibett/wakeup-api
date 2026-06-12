<?php
namespace App\Http\Controllers;

use App\Models\Alarm;
use App\Models\ScanLog;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    public function verify(Request $request)
    {
        $request->validate([
            'alarm_id'     => 'required|exists:alarms,id',
            'scanned_code' => 'required|string',
        ]);

        $alarm  = Alarm::with('scanTarget')->findOrFail($request->alarm_id);
        $target = $alarm->scanTarget;
        $success = $target && $target->code === $request->scanned_code;

        ScanLog::create([
            'user_id'      => $request->user()->id,
            'alarm_id'     => $alarm->id,
            'scanned_code' => $request->scanned_code,
            'success'      => $success,
            'scanned_at'   => now(),
        ]);

        return response()->json([
            'success' => $success,
            'message' => $success ? 'Alarm dismissed!' : 'Wrong item, keep scanning.',
        ]);
    }

    public function setScanTarget(Request $request, Alarm $alarm)
    {
        $this->authorize('update', $alarm);
        $data = $request->validate([
            'label' => 'required|string',
            'code'  => 'required|string',
        ]);
        $target = $alarm->scanTarget()->updateOrCreate(['alarm_id' => $alarm->id], $data);
        return response()->json($target, 201);
    }
}