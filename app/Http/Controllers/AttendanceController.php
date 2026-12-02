<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSetting;
use App\Models\WorkingDay;
use App\Models\PublicHoliday;
use App\Services\AttendanceService;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    protected AttendanceService $service;

    public function __construct(AttendanceService $service)
    {
        $this->service = $service;
    }

    /**
     * Display the main user attendance clock in/out screen.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $now = AttendanceService::now();
        $today = $now->format('Y-m-d');

        $eligibility = $this->service->evaluateDailyEligibility($user, $today);
        $settings = $eligibility['settings'] ?? AttendanceSetting::getSettings();
        $funcionario = $user->getFuncionarioRecord();

        // Recent 7 days attendance for this user
        $empId = $funcionario ? $funcionario->numero_id : ($user->employee_id ?? 'EMP-' . $user->id);
        $recentRecords = AttendanceRecord::where('employee_id', $empId)
            ->whereDate('attendance_date', '>=', $now->copy()->subDays(7)->format('Y-m-d'))
            ->orderBy('attendance_date', 'desc')
            ->orderBy('clock_time', 'asc')
            ->get()
            ->groupBy('attendance_date');

        // Evaluate button states for today based on server time and employee history
        $buttonStates = $this->service->getAllButtonStates($user, $now, $eligibility);
        $schedules = AttendanceService::getSchedules();
        $serverTimestamp = $now->getTimestampMs();
        $serverTimeStr = $now->format('H:i:s');

        return view('attendance.index', compact(
            'user',
            'funcionario',
            'eligibility',
            'settings',
            'recentRecords',
            'now',
            'buttonStates',
            'schedules',
            'serverTimestamp',
            'serverTimeStr'
        ));
    }

    /**
     * Handle Clock In / Clock Out Submission.
     */
    public function clock(Request $request)
    {
        $request->validate([
            'attendance_type' => 'required|in:clock_in_morning,clock_out_lunch,clock_in_afternoon,clock_out_evening',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'gps_accuracy' => 'nullable|numeric',
            'photo_data' => 'nullable|string',
            'remarks' => 'nullable|string|max:500',
        ]);

        $user = auth()->user();
        $result = $this->service->processClockEvent($user, $request->all());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($result, $result['success'] ? 200 : 422);
        }

        if ($result['success']) {
            return redirect()->route('attendance.index')->with('success', $result['message']);
        }

        return redirect()->route('attendance.index')->with('error', $result['message']);
    }

    /**
     * User's personal attendance history.
     */
    public function history(Request $request)
    {
        $user = auth()->user();
        $funcionario = $user->getFuncionarioRecord();
        $empId = $funcionario ? $funcionario->numero_id : ($user->employee_id ?? 'EMP-' . $user->id);

        $month = $request->query('month', date('Y-m'));
        $startDate = Carbon::parse($month . '-01')->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $records = AttendanceRecord::where('employee_id', $empId)
            ->whereBetween('attendance_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->orderBy('attendance_date', 'desc')
            ->orderBy('clock_time', 'asc')
            ->get()
            ->groupBy(fn ($item) => $item->attendance_date->format('Y-m-d'));

        // Monthly counts
        $totalDaysWorked = $records->count();
        $lateCount = AttendanceRecord::where('employee_id', $empId)
            ->whereBetween('attendance_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->where('verification_status', 'Late')
            ->count();

        return view('attendance.history', compact('user', 'funcionario', 'records', 'month', 'totalDaysWorked', 'lateCount'));
    }

    /**
     * User's personal attendance report view.
     */
    public function myReport(Request $request)
    {
        $user = auth()->user();
        $funcionario = $user->getFuncionarioRecord();
        $empId = $funcionario ? $funcionario->numero_id : ($user->employee_id ?? 'EMP-' . $user->id);

        $month = $request->query('month', date('Y-m'));
        $startDate = Carbon::parse($month . '-01')->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $records = AttendanceRecord::where('employee_id', $empId)
            ->whereBetween('attendance_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->orderBy('attendance_date', 'asc')
            ->get()
            ->groupBy(fn ($item) => $item->attendance_date->format('Y-m-d'));

        return view('attendance.my_report', compact('user', 'funcionario', 'records', 'month', 'startDate', 'endDate'));
    }
}
