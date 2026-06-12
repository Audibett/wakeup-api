<?php
namespace App\Http\Controllers;

use App\Models\Alarm;
use Illuminate\Http\Request;

class AlarmController extends Controller
{
    public function index(Request $request)
    {
        return $request->user()->alarms()->with('scanTarget')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'label'        => 'required|string',
            'alarm_time'   => 'required|date_format:H:i',
            'days_of_week' => 'required|array',
            'is_active'    => 'boolean',
        ]);
        $data['user_id'] = $request->user()->id;
        return response()->json(Alarm::create($data), 201);
    }

    public function show(Request $request, Alarm $alarm)
    {
        $this->authorize('view', $alarm);
        return $alarm->load('scanTarget');
    }

    public function update(Request $request, Alarm $alarm)
    {
        $this->authorize('update', $alarm);
        $alarm->update($request->validate([
            'label'        => 'sometimes|string',
            'alarm_time'   => 'sometimes|date_format:H:i',
            'days_of_week' => 'sometimes|array',
            'is_active'    => 'sometimes|boolean',
        ]));
        return $alarm;
    }

    public function destroy(Request $request, Alarm $alarm)
    {
        $this->authorize('delete', $alarm);
        $alarm->delete();
        return response()->json(['message' => 'Deleted']);
    }
}