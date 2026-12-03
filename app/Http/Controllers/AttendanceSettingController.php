<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AttendanceSetting;
use App\Models\AttendanceIpAddress;
use App\Models\WorkingDay;
use App\Models\PublicHoliday;
use App\Models\AttendancePermission;
use App\Models\EmergencyAttendanceAuthorization;
use App\Models\EmergencyAuthorizationEmployee;
use App\Models\SpecialWorkdayAuthorization;
use App\Models\SpecialWorkdayEmployee;
use App\Models\AttendanceAuditLog;
use App\Models\SystemSetting;
use App\Services\AttendanceService;
use App\Models\User;
use App\Models\Funcionario;

class AttendanceSettingController extends Controller
{
    // =========================================================================
    // 1. GENERAL ATTENDANCE SETTINGS
    // =========================================================================

    public function settings()
    {
        $settings = AttendanceSetting::getSettings();
        return view('attendance.admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'office_name' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius_meters' => 'required|integer|min:10|max:10000',
            'verification_mode' => 'required|in:AND,OR',
        ]);

        $settings = AttendanceSetting::getSettings();
        $settings->update([
            'office_name' => $request->office_name,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'radius_meters' => $request->radius_meters,
            'verification_mode' => $request->verification_mode,
            'enable_gps' => $request->boolean('enable_gps'),
            'enable_camera' => $request->boolean('enable_camera'),
            'enable_ip' => $request->boolean('enable_ip'),
            'enable_button' => $request->boolean('enable_button'),
            'timezone' => $request->input('timezone', 'Asia/Dili'),
        ]);

        AttendanceAuditLog::log('UPDATE_SETTINGS', 'Atualiza konfigurasaun jerál absénsia', $request->all());

        return redirect()->route('attendance.settings.index')->with('success', 'Konfigurasaun absénsia atualizadu ho susessu!');
    }

    // =========================================================================
    // 1B. EDIT ATTENDANCE SCHEDULE (ORÁRIU ABSÉNSIA - SUPERADMIN ONLY)
    // =========================================================================

    public function scheduleIndex()
    {
        $schedules = AttendanceService::getSchedules();

        $scheduleConfig = [
            'morning_start'   => substr($schedules['clock_in_morning']['start'], 0, 5),
            'morning_end'     => substr($schedules['clock_in_morning']['end'], 0, 5),
            'lunch_start'     => substr($schedules['clock_out_lunch']['start'], 0, 5),
            'lunch_end'       => substr($schedules['clock_out_lunch']['end'], 0, 5),
            'afternoon_start' => substr($schedules['clock_in_afternoon']['start'], 0, 5),
            'afternoon_end'   => substr($schedules['clock_in_afternoon']['end'], 0, 5),
            'evening_start'   => substr($schedules['clock_out_evening']['start'], 0, 5),
            'evening_end'     => substr($schedules['clock_out_evening']['end'], 0, 5),
        ];

        return view('attendance.admin.schedule_edit', compact('schedules', 'scheduleConfig'));
    }

    public function scheduleUpdate(Request $request)
    {
        $request->validate([
            'morning_start'   => 'required|date_format:H:i',
            'morning_end'     => 'required|date_format:H:i|after:morning_start',
            'lunch_start'     => 'required|date_format:H:i',
            'lunch_end'       => 'required|date_format:H:i|after:lunch_start',
            'afternoon_start' => 'required|date_format:H:i',
            'afternoon_end'   => 'required|date_format:H:i|after:afternoon_start',
            'evening_start'   => 'required|date_format:H:i',
            'evening_end'     => 'required|date_format:H:i|after:evening_start',
        ], [
            'morning_end.after'   => 'Oras remata Dadéer tenke liu husi oras hahú.',
            'lunch_end.after'     => 'Oras remata Almoço tenke liu husi oras hahú.',
            'afternoon_end.after' => 'Oras remata Loraik tenke liu husi oras hahú.',
            'evening_end.after'   => 'Oras remata Kalan tenke liu husi oras hahú.',
        ]);

        // Save to SystemSetting
        SystemSetting::set('attendance_sched_morning_start', $request->morning_start, 'attendance', 'string');
        SystemSetting::set('attendance_sched_morning_end', $request->morning_end, 'attendance', 'string');
        SystemSetting::set('attendance_sched_lunch_start', $request->lunch_start, 'attendance', 'string');
        SystemSetting::set('attendance_sched_lunch_end', $request->lunch_end, 'attendance', 'string');
        SystemSetting::set('attendance_sched_afternoon_start', $request->afternoon_start, 'attendance', 'string');
        SystemSetting::set('attendance_sched_afternoon_end', $request->afternoon_end, 'attendance', 'string');
        SystemSetting::set('attendance_sched_evening_start', $request->evening_start, 'attendance', 'string');
        SystemSetting::set('attendance_sched_evening_end', $request->evening_end, 'attendance', 'string');

        // Sync with active working days in working_days table
        WorkingDay::where('is_active', true)->update([
            'clock_in_start'           => $request->morning_start . ':00',
            'clock_in_end'             => $request->morning_end . ':00',
            'clock_out_lunch_start'    => $request->lunch_start . ':00',
            'clock_out_lunch_end'      => $request->lunch_end . ':00',
            'clock_in_afternoon_start' => $request->afternoon_start . ':00',
            'clock_in_afternoon_end'   => $request->afternoon_end . ':00',
            'clock_out_evening_start'  => $request->evening_start . ':00',
            'clock_out_evening_end'    => $request->evening_end . ':00',
        ]);

        AttendanceAuditLog::log('UPDATE_ATTENDANCE_SCHEDULE', 'Atualiza oráriu ofisiál absénsia: Dadéer (' . $request->morning_start . '-' . $request->morning_end . '), Almoço (' . $request->lunch_start . '-' . $request->lunch_end . '), Loraik (' . $request->afternoon_start . '-' . $request->afternoon_end . '), Kalan (' . $request->evening_start . '-' . $request->evening_end . ')', $request->all());

        return redirect()->route('attendance.schedule.index')->with('success', 'Oráriu absénsia atualizadu ho susessu!');
    }

    // =========================================================================
    // 2. IP ADDRESS WHITELIST
    // =========================================================================

    public function ipIndex()
    {
        $ips = AttendanceIpAddress::orderBy('id', 'desc')->get();
        return view('attendance.admin.ip_whitelist', compact('ips'));
    }

    public function ipStore(Request $request)
    {
        $request->validate([
            'label' => 'required|string|max:100',
            'ip_address' => 'required|string|max:50',
            'notes' => 'nullable|string',
        ]);

        AttendanceIpAddress::create([
            'label' => $request->label,
            'ip_address' => trim($request->ip_address),
            'notes' => $request->notes,
            'is_active' => true,
        ]);

        AttendanceAuditLog::log('CREATE_IP', "Aumenta IP autorizadu: {$request->ip_address}");

        return redirect()->route('attendance.ip.index')->with('success', 'IP Address autorizadu aumenta ona!');
    }

    public function ipDestroy($id)
    {
        $ip = AttendanceIpAddress::findOrFail($id);
        $ip->delete();

        AttendanceAuditLog::log('DELETE_IP', "Hasai IP autorizadu ID: {$id}");

        return redirect()->route('attendance.ip.index')->with('success', 'IP Address hasai ona!');
    }

    // =========================================================================
    // 3. WORKING DAYS & SCHEDULES
    // =========================================================================

    public function workingDaysIndex()
    {
        $days = WorkingDay::orderBy('day_of_week', 'asc')->get();
        return view('attendance.admin.working_days', compact('days'));
    }

    public function workingDaysUpdate(Request $request)
    {
        $daysData = $request->input('days', []);

        foreach ($daysData as $dayId => $data) {
            $day = WorkingDay::find($dayId);
            if ($day) {
                $day->update([
                    'is_active' => isset($data['is_active']),
                    'clock_in_start' => $data['clock_in_start'] ?? '07:00:00',
                    'clock_in_time' => $data['clock_in_time'] ?? '08:00:00',
                    'clock_in_end' => $data['clock_in_end'] ?? '09:30:00',
                    'clock_out_lunch_start' => $data['clock_out_lunch_start'] ?? '12:00:00',
                    'clock_out_lunch_time' => $data['clock_out_lunch_time'] ?? '12:00:00',
                    'clock_out_lunch_end' => $data['clock_out_lunch_end'] ?? '13:00:00',
                    'clock_in_afternoon_start' => $data['clock_in_afternoon_start'] ?? '13:00:00',
                    'clock_in_afternoon_time' => $data['clock_in_afternoon_time'] ?? '14:00:00',
                    'clock_in_afternoon_end' => $data['clock_in_afternoon_end'] ?? '14:30:00',
                    'clock_out_evening_start' => $data['clock_out_evening_start'] ?? '17:00:00',
                    'clock_out_evening_time' => $data['clock_out_evening_time'] ?? '17:30:00',
                    'clock_out_evening_end' => $data['clock_out_evening_end'] ?? '20:00:00',
                    'late_tolerance_minutes' => (int)($data['late_tolerance_minutes'] ?? 15),
                    'remarks' => $data['remarks'] ?? null,
                ]);
            }
        }

        AttendanceAuditLog::log('UPDATE_WORKING_DAYS', 'Atualiza kalendáriu no oráriu servisu semana nian');

        return redirect()->route('attendance.working_days.index')->with('success', 'Kalendáriu servisu atualizadu ho susessu!');
    }

    // =========================================================================
    // 4. PUBLIC HOLIDAYS
    // =========================================================================

    public function holidaysIndex()
    {
        $holidays = PublicHoliday::orderBy('holiday_date', 'asc')->get();
        return view('attendance.admin.holidays', compact('holidays'));
    }

    public function holidaysStore(Request $request)
    {
        $request->validate([
            'holiday_name' => 'required|string|max:200',
            'holiday_date' => 'required|date',
            'holiday_type' => 'required|string',
            'description' => 'nullable|string',
        ]);

        PublicHoliday::create([
            'holiday_name' => $request->holiday_name,
            'holiday_date' => $request->holiday_date,
            'holiday_type' => $request->holiday_type,
            'description' => $request->description,
            'is_active' => true,
        ]);

        AttendanceAuditLog::log('CREATE_HOLIDAY', "Rejista loron feriadu: {$request->holiday_name} ({$request->holiday_date})");
        app(\App\Services\MapaFeriasService::class)->recalculateAll();

        return redirect()->route('attendance.holidays.index')->with('success', 'Feriadu foun rejistadu ho susessu!');
    }

    public function holidaysDestroy($id)
    {
        $h = PublicHoliday::findOrFail($id);
        $h->delete();

        AttendanceAuditLog::log('DELETE_HOLIDAY', "Hasai feriadu ID: {$id}");
        app(\App\Services\MapaFeriasService::class)->recalculateAll();

        return redirect()->route('attendance.holidays.index')->with('success', 'Feriadu hasai ona!');
    }

    // =========================================================================
    // 5. SUPERADMIN ATTENDANCE MENU PERMISSIONS (Section 6)
    // =========================================================================

    public function permissionsIndex()
    {
        $permissions = AttendancePermission::with(['user', 'authorizer'])->orderBy('id', 'desc')->get();
        $users = User::orderBy('name', 'asc')->get();
        $departamentos = Funcionario::whereNotNull('departamento')->where('departamento', '!=', '')->distinct()->pluck('departamento');

        return view('attendance.admin.permissions', compact('permissions', 'users', 'departamentos'));
    }

    public function permissionsStore(Request $request)
    {
        $request->validate([
            'target_type' => 'required|in:user,department',
            'user_id' => 'required_if:target_type,user|nullable|exists:users,id',
            'departamento_name' => 'required_if:target_type,department|nullable|string',
            'remarks' => 'nullable|string',
        ]);

        if ($request->target_type === 'user') {
            AttendancePermission::updateOrCreate(
                ['user_id' => $request->user_id],
                [
                    'departamento_name' => null,
                    'can_view_menu' => true,
                    'can_clock' => true,
                    'can_manage_settings' => $request->boolean('can_manage_settings'),
                    'is_active' => true,
                    'authorized_by' => auth()->id(),
                    'remarks' => $request->remarks,
                ]
            );
        } else {
            AttendancePermission::updateOrCreate(
                ['departamento_name' => $request->departamento_name, 'user_id' => null],
                [
                    'can_view_menu' => true,
                    'can_clock' => true,
                    'can_manage_settings' => false,
                    'is_active' => true,
                    'authorized_by' => auth()->id(),
                    'remarks' => $request->remarks,
                ]
            );
        }

        AttendanceAuditLog::log('GRANT_PERMISSION', 'Fó autorizasaun asesu menu absénsia', $request->all());

        return redirect()->route('attendance.permissions.index')->with('success', 'Autorizasaun asesu menu absénsia salva ho susessu!');
    }

    public function permissionsToggle($id)
    {
        $perm = AttendancePermission::findOrFail($id);
        $perm->update(['is_active' => !$perm->is_active]);

        AttendanceAuditLog::log('TOGGLE_PERMISSION', "Muda status autorizasaun ID: {$id} ba " . ($perm->is_active ? 'Ativu' : 'Inativu'));

        return redirect()->route('attendance.permissions.index')->with('success', 'Status autorizasaun atualizadu!');
    }

    public function permissionsDestroy($id)
    {
        $perm = AttendancePermission::findOrFail($id);
        $perm->delete();

        AttendanceAuditLog::log('REVOKE_PERMISSION', "Hasai autorizasaun ID: {$id}");

        return redirect()->route('attendance.permissions.index')->with('success', 'Autorizasaun hasai ona!');
    }

    // =========================================================================
    // 6. EMERGENCY MEETING & OFFICIAL DUTY AUTHORIZATION (Section 8)
    // =========================================================================

    public function emergencyIndex()
    {
        $authorizations = EmergencyAttendanceAuthorization::with(['employees.funcionario', 'superadmin'])
            ->orderBy('meeting_date', 'desc')
            ->orderBy('start_time', 'desc')
            ->paginate(15);

        $funcionarios = Funcionario::where('status_servisu', 'Ativu')->orderBy('naran_kompletu', 'asc')->get();

        return view('attendance.admin.emergency_authorizations', compact('authorizations', 'funcionarios'));
    }

    public function emergencyStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'objective' => 'nullable|string',
            'authorization_type' => 'required|in:Emergency Meeting,Official Duty',
            'meeting_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'location_name' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'radius_meters' => 'nullable|integer|min:20',
            'employee_ids' => 'required|array|min:1',
            'superadmin_lat' => 'nullable|numeric',
            'superadmin_lng' => 'nullable|numeric',
            'superadmin_gps_accuracy' => 'nullable|numeric',
            'remarks' => 'nullable|string',
        ]);

        $auth = EmergencyAttendanceAuthorization::create([
            'title' => $request->title,
            'objective' => $request->objective,
            'authorization_type' => $request->authorization_type,
            'status' => 'Approved',
            'meeting_date' => $request->meeting_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'location_name' => $request->location_name,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'radius_meters' => $request->input('radius_meters', 100),
            'superadmin_lat' => $request->superadmin_lat,
            'superadmin_lng' => $request->superadmin_lng,
            'superadmin_gps_accuracy' => $request->superadmin_gps_accuracy,
            'superadmin_id' => auth()->id(),
            'remarks' => $request->remarks,
        ]);

        foreach ($request->employee_ids as $empId) {
            $user = User::where('employee_id', $empId)->first();
            EmergencyAuthorizationEmployee::create([
                'authorization_id' => $auth->id,
                'funcionario_id' => $empId,
                'user_id' => $user?->id,
            ]);
        }

        AttendanceAuditLog::log('CREATE_EMERGENCY_AUTH', "Kria autorizasaun reuniaun/servisu: {$request->title}");

        return redirect()->route('attendance.emergency.index')->with('success', 'Autorizasaun emerjénsia/ofisiál kria ho susessu!');
    }

    public function emergencyUpdateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:Approved,Active,Completed,Cancelled,Expired']);
        $auth = EmergencyAttendanceAuthorization::findOrFail($id);
        $auth->update(['status' => $request->status]);

        AttendanceAuditLog::log('UPDATE_EMERGENCY_STATUS', "Muda status autorizasaun #{$id} ba {$request->status}");

        return redirect()->route('attendance.emergency.index')->with('success', "Status autorizasaun atualizadu ba {$request->status}!");
    }

    // =========================================================================
    // 7. SPECIAL WORKDAY AUTHORIZATION (Holiday / Weekend) (Section 10)
    // =========================================================================

    public function specialWorkIndex()
    {
        $authorizations = SpecialWorkdayAuthorization::with(['employees.funcionario', 'authorizer'])
            ->orderBy('work_date', 'desc')
            ->paginate(15);

        $funcionarios = Funcionario::where('status_servisu', 'Ativu')->orderBy('naran_kompletu', 'asc')->get();

        return view('attendance.admin.special_work', compact('authorizations', 'funcionarios'));
    }

    public function specialWorkStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'work_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'reason' => 'required|string',
            'location_name' => 'nullable|string',
            'employee_ids' => 'required|array|min:1',
            'remarks' => 'nullable|string',
        ]);

        $auth = SpecialWorkdayAuthorization::create([
            'title' => $request->title,
            'work_date' => $request->work_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'reason' => $request->reason,
            'location_name' => $request->location_name ?? 'Ministério do Interior',
            'status' => 'Approved',
            'authorized_by' => auth()->id(),
            'remarks' => $request->remarks,
        ]);

        foreach ($request->employee_ids as $empId) {
            $user = User::where('employee_id', $empId)->first();
            SpecialWorkdayEmployee::create([
                'special_workday_id' => $auth->id,
                'funcionario_id' => $empId,
                'user_id' => $user?->id,
            ]);
        }

        AttendanceAuditLog::log('CREATE_SPECIAL_WORK', "Kria autorizasaun servisu feriadu: {$request->title}");

        return redirect()->route('attendance.special_work.index')->with('success', 'Autorizasaun servisu espesiál feriadu kria ho susessu!');
    }

    // =========================================================================
    // 8. AUDIT LOGS (Section 18)
    // =========================================================================

    public function auditLogs()
    {
        $logs = AttendanceAuditLog::with('user')->orderBy('id', 'desc')->paginate(30);
        return view('attendance.admin.audit_logs', compact('logs'));
    }
}
