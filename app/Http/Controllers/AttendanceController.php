<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\ShiftAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    // Capture page (camera + geolocation)
    public function create()
    {
        $employees = Employee::orderBy('name')->get();
        return view('attendance.capture', compact('employees'));
    }

    // Check-in
    public function checkIn(Request $request)
    {
        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'photo_data'  => 'required|string', // base64
            'lat'         => 'nullable|numeric',
            'lng'         => 'nullable|numeric',
        ]);

        $today = now()->toDateString();

        $attendance = Attendance::firstOrCreate(
            ['employee_id' => $data['employee_id'], 'date' => $today],
            ['status' => 'present']
        );

        if ($attendance->check_in_at) {
            return back()->with('error','Already checked in today.');
        }

        $path = $this->saveBase64Photo($data['photo_data'], 'checkins');

        $attendance->update([
            'check_in_at' => now(),
            'check_in_photo_path' => $path,
            'check_in_lat' => $data['lat'] ?? null,
            'check_in_lng' => $data['lng'] ?? null,
        ]);

        return back()->with('success','Check-in recorded!');
    }

    // Check-out
    public function checkOut(Request $request)
    {
        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'photo_data'  => 'required|string',
            'lat'         => 'nullable|numeric',
            'lng'         => 'nullable|numeric',
        ]);

        $attendance = Attendance::where('employee_id',$data['employee_id'])
            ->whereDate('date', now())
            ->first();

        if (!$attendance || !$attendance->check_in_at) {
            return back()->with('error','Check-in missing for today.');
        }
        if ($attendance->check_out_at) {
            return back()->with('error','Already checked out.');
        }

        $path = $this->saveBase64Photo($data['photo_data'], 'checkouts');

        $attendance->update([
            'check_out_at' => now(),
            'check_out_photo_path' => $path,
            'check_out_lat' => $data['lat'] ?? null,
            'check_out_lng' => $data['lng'] ?? null,
        ]);

        return back()->with('success','Check-out recorded!');
    }

    private function saveBase64Photo(string $base64, string $folder): string
    {
        // data:image/png;base64,AAAA...
        if (str_contains($base64, ',')) {
            [$meta, $content] = explode(',', $base64, 2);
        } else {
            $content = $base64;
        }
        $binary = base64_decode($content);
        $filename = $folder.'/'.now()->format('Ymd_His').'_'.Str::random(8).'.png';
        Storage::disk('public')->put($filename, $binary);
        return 'storage/'.$filename;
    }

    // Reports (simple)
    public function workingHours(Request $request)
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to   = $request->input('to',   now()->endOfMonth()->toDateString());

        $rows = Attendance::with('employee')
            ->whereBetween('date', [$from, $to])
            ->whereNotNull('check_in_at')->whereNotNull('check_out_at')
            ->get()
            ->groupBy('employee_id')
            ->map(function($items){
                $minutes = $items->sum(fn($a) => $a->worked_minutes ?? 0);
                return [
                    'employee' => $items->first()->employee,
                    'hours'    => round($minutes/60, 2),
                    'days'     => $items->count(),
                ];
            });

        return view('reports.working-hours', [
            'rows' => $rows,
            'from' => $from,
            'to'   => $to,
        ]);
    }
}
