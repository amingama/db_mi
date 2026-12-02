<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AttendanceRecord;
use App\Models\Funcionario;
use App\Models\FuncionarioLicenca;
use App\Models\User;
use App\Models\WorkingDay;
use App\Models\PublicHoliday;
use App\Models\EmergencyAttendanceAuthorization;
use App\Models\SpecialWorkdayAuthorization;
use App\Models\AttendanceAuditLog;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Response;

class AttendanceAdminController extends Controller
{
    /**
     * Dashboard Absénsia (Section 12 of Master Prompt).
     */
    public function dashboard(Request $request)
    {
        $now = AttendanceService::now();
        $date = $request->query('date', $now->format('Y-m-d'));

        $totalFuncionarios = Funcionario::where('status_servisu', 'Ativu')->count();

        // Attendance stats for selected date
        $records = AttendanceRecord::whereDate('attendance_date', $date)->get();
        $presentEmployeeIds = $records->pluck('employee_id')->unique();
        $presentTodayCount = $presentEmployeeIds->count();

        $lateCount = $records->where('verification_status', 'Late')->pluck('employee_id')->unique()->count();
        $totalClockIn = $records->whereIn('attendance_type', ['clock_in_morning', 'clock_in_afternoon'])->count();
        $totalClockOut = $records->whereIn('attendance_type', ['clock_out_lunch', 'clock_out_evening'])->count();

        // Active Leaves today
        $onLeaveCount = FuncionarioLicenca::where('status_licenca', 'Aprovada')
            ->whereDate('data_hahu', '<=', $date)
            ->where(function ($q) use ($date) {
                $q->whereNull('data_remata')->orWhereDate('data_remata', '>=', $date);
            })->count();

        // Emergency Meeting employees today
        $emergencyAuth = EmergencyAttendanceAuthorization::whereDate('meeting_date', $date)
            ->whereIn('status', ['Approved', 'Active'])
            ->with('employees')
            ->get();
        $emergencyMeetingCount = $emergencyAuth->flatMap->employees->pluck('funcionario_id')->unique()->count();

        // Official Duty today
        $officialDutyCount = $records->where('verification_status', 'Official Duty')->pluck('employee_id')->unique()->count();

        // Absent today: Active Employees - Present - On Leave
        $absentCount = max(0, $totalFuncionarios - $presentTodayCount - $onLeaveCount);

        // Attendance Overview Table query
        $query = Funcionario::where('status_servisu', 'Ativu');

        if ($request->filled('departamento')) {
            $query->where('departamento', $request->departamento);
        }
        if ($request->filled('diresaun_nacional')) {
            $query->where('diresaun_nacional', $request->diresaun_nacional);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('naran_kompletu', 'like', "%{$search}%")
                  ->orWhere('numero_id', 'like', "%{$search}%");
            });
        }

        $funcionarios = $query->orderBy('naran_kompletu', 'asc')->paginate(20)->withQueryString();

        // Map records by employee_id for the table
        $recordsByEmployee = $records->groupBy('employee_id');

        // Dropdown options
        $departamentos = Funcionario::whereNotNull('departamento')->where('departamento', '!=', '')->distinct()->pluck('departamento');
        $diresoens = Funcionario::whereNotNull('diresaun_nacional')->where('diresaun_nacional', '!=', '')->distinct()->pluck('diresaun_nacional');

        return view('attendance.admin.dashboard', compact(
            'date',
            'totalFuncionarios',
            'presentTodayCount',
            'lateCount',
            'absentCount',
            'onLeaveCount',
            'emergencyMeetingCount',
            'officialDutyCount',
            'totalClockIn',
            'totalClockOut',
            'funcionarios',
            'recordsByEmployee',
            'departamentos',
            'diresoens'
        ));
    }

    /**
     * All Attendance Records List with filters.
     */
    public function records(Request $request)
    {
        $query = AttendanceRecord::with(['funcionario', 'user']);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('attendance_date', [$request->start_date, $request->end_date]);
        } elseif ($request->filled('date')) {
            $query->whereDate('attendance_date', $request->date);
        } else {
            $query->whereDate('attendance_date', date('Y-m-d'));
        }

        if ($request->filled('type')) {
            $query->where('attendance_type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('verification_status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('employee_id', 'like', "%{$s}%")
                  ->orWhereHas('funcionario', function ($fq) use ($s) {
                      $fq->where('naran_kompletu', 'like', "%{$s}%");
                  });
            });
        }

        $records = $query->orderBy('attendance_date', 'desc')
            ->orderBy('clock_time', 'desc')
            ->paginate(25)
            ->withQueryString();

        return view('attendance.admin.records', compact('records'));
    }

    /**
     * Interactive Attendance Calendar (Section 15 of Master Prompt).
     */
    public function calendar(Request $request)
    {
        $month = $request->query('month', date('Y-m'));
        $startDate = Carbon::parse($month . '-01')->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        // 1. Working Days setup
        $workingDays = WorkingDay::all()->keyBy('day_of_week');

        // 2. Public Holidays in this month
        $holidays = PublicHoliday::whereBetween('holiday_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->where('is_active', true)
            ->get()
            ->keyBy(fn ($h) => $h->holiday_date->format('Y-m-d'));

        // 3. Special Workday Authorizations in this month
        $specialWorks = SpecialWorkdayAuthorization::whereBetween('work_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->where('status', 'Approved')
            ->get()
            ->keyBy(fn ($sw) => $sw->work_date->format('Y-m-d'));

        // 4. Emergency Meetings in this month
        $emergencyMeetings = EmergencyAttendanceAuthorization::whereBetween('meeting_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->whereIn('status', ['Approved', 'Active', 'Completed'])
            ->get()
            ->keyBy(fn ($em) => $em->meeting_date->format('Y-m-d'));

        // 5. Total counts per day
        $dailyPresentCounts = AttendanceRecord::whereBetween('attendance_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->selectRaw('attendance_date, count(distinct employee_id) as present_count')
            ->groupBy('attendance_date')
            ->pluck('present_count', 'attendance_date');

        return view('attendance.admin.calendar', compact(
            'month',
            'startDate',
            'endDate',
            'workingDays',
            'holidays',
            'specialWorks',
            'emergencyMeetings',
            'dailyPresentCounts'
        ));
    }

    /**
     * Attendance Reports Center (Section 14 of Master Prompt).
     */
    public function reports(Request $request)
    {
        $reportType = $request->query('type', 'daily'); // daily, monthly, late, absence, emergency
        $date = $request->query('date', date('Y-m-d'));
        $month = $request->query('month', date('Y-m'));
        $dept = $request->query('departamento');

        $departamentos = Funcionario::whereNotNull('departamento')->where('departamento', '!=', '')->distinct()->pluck('departamento');

        $query = Funcionario::where('status_servisu', 'Ativu');
        if (!empty($dept)) {
            $query->where('departamento', $dept);
        }

        $funcionarios = $query->orderBy('naran_kompletu', 'asc')->get();

        $startDate = $reportType === 'monthly' ? Carbon::parse($month . '-01')->startOfMonth() : Carbon::parse($date);
        $endDate = $reportType === 'monthly' ? $startDate->copy()->endOfMonth() : Carbon::parse($date);
        $statusFilter = $request->query('status_filter', 'all'); // all, present, absent

        $rawRecords = AttendanceRecord::whereBetween('attendance_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->get();

        $dKey = $reportType === 'monthly' ? $startDate->format('Y-m-d') : $date;

        if ($statusFilter === 'present') {
            $funcionarios = $funcionarios->filter(function ($f) use ($rawRecords, $dKey) {
                return $rawRecords->contains(function ($r) use ($f, $dKey) {
                    $match = ($r->employee_id === $f->numero_id) || ($r->funcionario_id && $r->funcionario_id == $f->id);
                    return $match && $r->attendance_date->format('Y-m-d') === $dKey;
                });
            });
        } elseif ($statusFilter === 'absent') {
            $funcionarios = $funcionarios->filter(function ($f) use ($rawRecords, $dKey) {
                return !$rawRecords->contains(function ($r) use ($f, $dKey) {
                    $match = ($r->employee_id === $f->numero_id) || ($r->funcionario_id && $r->funcionario_id == $f->id);
                    return $match && $r->attendance_date->format('Y-m-d') === $dKey;
                });
            });
        }

        $records = $rawRecords->groupBy(['employee_id', fn ($r) => $r->attendance_date->format('Y-m-d')]);

        return view('attendance.admin.reports', compact(
            'reportType',
            'date',
            'month',
            'dept',
            'statusFilter',
            'departamentos',
            'funcionarios',
            'records',
            'rawRecords',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Export Attendance Report to CSV / Excel.
     */
    public function export(Request $request, string $format)
    {
        $date = $request->query('date', date('Y-m-d'));
        $dept = $request->query('departamento');

        $query = AttendanceRecord::with('funcionario')->whereDate('attendance_date', $date);
        if (!empty($dept)) {
            $query->whereHas('funcionario', function ($q) use ($dept) {
                $q->where('departamento', $dept);
            });
        }

        $records = $query->orderBy('clock_time', 'asc')->get();

        $fileName = 'Relatorio_Absensia_' . $date . '.' . ($format === 'excel' ? 'csv' : 'csv');

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($records) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

            // Headers
            fputcsv($file, [
                'No.',
                'Númeru ID (Employee ID)',
                'Naran Kompletu',
                'Departamentu',
                'Diresaun Nasionál',
                'Data',
                'Tipu Absénsia',
                'Oras',
                'Métodu',
                'Status',
                'Distánsia (Metru)',
                'IP Address',
                'Observasaun'
            ]);

            $i = 1;
            foreach ($records as $r) {
                fputcsv($file, [
                    $i++,
                    $r->employee_id,
                    $r->funcionario?->naran_kompletu ?? 'N/A',
                    $r->funcionario?->departamento ?? '-',
                    $r->funcionario?->diresaun_nacional ?? '-',
                    $r->attendance_date->format('d/m/Y'),
                    $r->type_label,
                    $r->clock_time,
                    $r->verification_method,
                    $r->verification_status,
                    $r->distance_from_office ?? '-',
                    $r->ip_address ?? '-',
                    $r->remarks ?? '-'
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Superadmin update attendance record from report.
     */
    public function updateReportRecord(Request $request)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Apenas Superadmin mak bele altera dadus absénsia.');
        }

        $request->validate([
            'employee_id' => 'required|string',
            'attendance_date' => 'required|date',
            'clock_in_morning' => 'nullable|string',
            'clock_out_lunch' => 'nullable|string',
            'clock_in_afternoon' => 'nullable|string',
            'clock_out_evening' => 'nullable|string',
            'verification_status' => 'required|string',
            'remarks' => 'nullable|string|max:500',
        ]);

        $empId = $request->employee_id;
        $date = $request->attendance_date;
        $status = $request->verification_status;
        $remarks = $request->remarks;

        $funcionario = Funcionario::where('numero_id', $empId)->first();
        $user = User::where('employee_id', $empId)->first();

        $eventMap = [
            'clock_in_morning' => $request->clock_in_morning,
            'clock_out_lunch' => $request->clock_out_lunch,
            'clock_in_afternoon' => $request->clock_in_afternoon,
            'clock_out_evening' => $request->clock_out_evening,
        ];

        foreach ($eventMap as $eventType => $timeVal) {
            $timeVal = trim($timeVal ?? '');
            $rec = AttendanceRecord::where('employee_id', $empId)
                ->where('attendance_date', $date)
                ->where('attendance_type', $eventType)
                ->first();

            if (!empty($timeVal)) {
                // Ensure format HH:MM:SS
                if (strlen($timeVal) === 5) {
                    $timeVal .= ':00';
                }

                if ($rec) {
                    $rec->update([
                        'clock_time' => $timeVal,
                        'verification_status' => $status,
                        'remarks' => $remarks ?: $rec->remarks,
                    ]);
                } else {
                    AttendanceRecord::create([
                        'user_id' => $user?->id,
                        'employee_id' => $empId,
                        'funcionario_id' => $funcionario?->id,
                        'attendance_date' => $date,
                        'attendance_type' => $eventType,
                        'clock_time' => $timeVal,
                        'verification_method' => 'Manual Superadmin',
                        'verification_status' => $status,
                        'remarks' => $remarks ?: 'Atualizadu manualmente husi Superadmin',
                    ]);
                }
            } else {
                // If time is cleared, remove this event record
                if ($rec) {
                    $rec->delete();
                }
            }
        }

        AttendanceAuditLog::log(
            'update_attendance_report',
            "Superadmin " . auth()->user()->name . " altera dadus absénsia ba funsionáriu {$empId} iha data {$date}",
            $request->except('_token')
        );

        return redirect()->back()->with('success', "Dadus absénsia ba funsionáriu {$empId} iha data {$date} atualizadu ho susessu!");
    }

    /**
     * Superadmin delete attendance records for a specific employee & date.
     */
    public function deleteReportRecord(Request $request)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Apenas Superadmin mak bele hamoos dadus absénsia.');
        }

        $request->validate([
            'employee_id' => 'required|string',
            'attendance_date' => 'required|date',
        ]);

        $empId = $request->employee_id;
        $date = Carbon::parse($request->attendance_date)->format('Y-m-d');

        $funcionario = Funcionario::where('numero_id', $empId)->first();
        $empName = $funcionario?->naran_kompletu ?? $empId;

        // Query by employee_id OR funcionario_id
        $query = AttendanceRecord::where(function ($q) use ($empId, $funcionario) {
            $q->where('employee_id', $empId);
            if ($funcionario) {
                $q->orWhere('funcionario_id', $funcionario->id);
            }
        })->whereDate('attendance_date', $date);

        $deletedCount = $query->delete();

        AttendanceAuditLog::log(
            'delete_attendance_report',
            "Superadmin " . auth()->user()->name . " hamoos dadus absénsia ba {$empName} ({$empId}) iha data {$date} ({$deletedCount} rejistu)",
            ['employee_id' => $empId, 'attendance_date' => $date, 'deleted_count' => $deletedCount]
        );

        return redirect()->back()->with('success', "Dadus absénsia iha koluna dadeer, almósu, loraik no kalan ba {$empName} iha data {$date} susessu hamoos tiha ona!");
    }

    /**
     * Face Enrollment Management Index (Superadmin & Admin)
     */
    public function faceEnrollmentIndex(Request $request)
    {
        $search = $request->query('search');
        $departamento = $request->query('departamento');
        $status = $request->query('status'); // 'enrolled', 'not_enrolled', 'all'

        $query = Funcionario::query()->where('status_servisu', 'Ativu');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('naran_kompletu', 'like', "%{$search}%")
                  ->orWhere('numero_id', 'like', "%{$search}%")
                  ->orWhere('cargo', 'like', "%{$search}%")
                  ->orWhere('kargo_actual', 'like', "%{$search}%");
            });
        }

        if (!empty($departamento)) {
            $query->where('departamento', $departamento);
        }

        if ($status === 'enrolled') {
            $query->whereNotNull('fotografia')->where('fotografia', '!=', '');
        } elseif ($status === 'not_enrolled') {
            $query->where(function ($q) {
                $q->whereNull('fotografia')->orWhere('fotografia', '');
            });
        }

        $totalActive = Funcionario::where('status_servisu', 'Ativu')->count();
        $totalEnrolled = Funcionario::where('status_servisu', 'Ativu')->whereNotNull('fotografia')->where('fotografia', '!=', '')->count();
        $totalNotEnrolled = $totalActive - $totalEnrolled;

        $departamentos = Funcionario::whereNotNull('departamento')->where('departamento', '!=', '')->distinct()->orderBy('departamento')->pluck('departamento');

        $funcionarios = $query->orderBy('naran_kompletu', 'asc')->paginate(20)->withQueryString();

        return view('attendance.admin.face_enrollment', compact(
            'funcionarios',
            'totalActive',
            'totalEnrolled',
            'totalNotEnrolled',
            'departamentos',
            'search',
            'departamento',
            'status'
        ));
    }

    /**
     * Enroll or Update Face Photo for an Employee (API / AJAX / Form POST)
     */
    public function enrollFace(Request $request)
    {
        $request->validate([
            'funcionario_id' => 'required|exists:funcionarios,id',
            'fotografia' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'photo_data' => 'nullable|string',
        ]);

        $funcionario = Funcionario::findOrFail($request->funcionario_id);

        $savedPath = null;

        // 1. If uploaded as standard file
        if ($request->hasFile('fotografia')) {
            $file = $request->file('fotografia');
            $filename = 'foto_face_' . $funcionario->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $dir = public_path('uploads/fotografias');
            if (!file_exists($dir)) {
                mkdir($dir, 0777, true);
            }
            if (!empty($funcionario->fotografia) && file_exists(public_path($funcionario->fotografia))) {
                @unlink(public_path($funcionario->fotografia));
            }
            $file->move($dir, $filename);
            $savedPath = 'uploads/fotografias/' . $filename;
        }
        // 2. If uploaded as webcam/selfie base64 data
        elseif ($request->filled('photo_data')) {
            $base64 = $request->input('photo_data');
            if (preg_match('/^data:image\/(\w+);base64,/', $base64, $matches)) {
                $ext = strtolower($matches[1]);
                $allowed = ['jpg', 'jpeg', 'png', 'webp'];
                $ext = in_array($ext, $allowed) ? ($ext === 'jpeg' ? 'jpg' : $ext) : 'jpg';
                $imageData = substr($base64, strpos($base64, ',') + 1);
                $imageData = base64_decode($imageData);
                if ($imageData !== false) {
                    $filename = 'foto_face_' . $funcionario->id . '_' . time() . '.' . $ext;
                    $dir = public_path('uploads/fotografias');
                    if (!file_exists($dir)) {
                        mkdir($dir, 0777, true);
                    }
                    if (!empty($funcionario->fotografia) && file_exists(public_path($funcionario->fotografia))) {
                        @unlink(public_path($funcionario->fotografia));
                    }
                    file_put_contents($dir . '/' . $filename, $imageData);
                    $savedPath = 'uploads/fotografias/' . $filename;
                }
            }
        }

        if (!$savedPath) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'La iha foto ne\'ebé simu. Favor foti foto ka hili file.'], 422);
            }
            return redirect()->back()->with('error', 'La iha foto ne\'ebé simu. Favor foti foto ka hili file.');
        }

        $funcionario->fotografia = $savedPath;
        $funcionario->save();

        AttendanceAuditLog::log(
            'FACE_ENROLLMENT',
            "Superadmin/Admin " . auth()->user()->name . " matrikula / atualiza foto oin (Face ID) ba funsionáriu {$funcionario->naran_kompletu} ({$funcionario->numero_id})",
            ['funcionario_id' => $funcionario->id, 'photo_path' => $savedPath]
        );

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Foto oin ba {$funcionario->naran_kompletu} rejistadu ho susessu!",
                'photo_url' => asset($savedPath),
                'funcionario_id' => $funcionario->id
            ]);
        }

        return redirect()->back()->with('success', "Foto oin ba {$funcionario->naran_kompletu} rejistadu ho susessu!");
    }
}
