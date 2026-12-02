<?php

namespace App\Services;

use App\Models\User;
use App\Models\Funcionario;
use App\Models\FuncionarioLicenca;
use App\Models\AttendanceSetting;
use App\Models\AttendanceIpAddress;
use App\Models\WorkingDay;
use App\Models\PublicHoliday;
use App\Models\AttendancePermission;
use App\Models\EmergencyAttendanceAuthorization;
use App\Models\SpecialWorkdayAuthorization;
use App\Models\AttendanceRecord;
use App\Models\AttendanceAuditLog;
use App\Models\SystemSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AttendanceService
{
    /**
     * Official Attendance Schedule Rules (Timor-Leste Government - Ministério do Interior)
     * Timezone: Asia/Dili
     */
    public const SCHEDULE = [
        'clock_in_morning' => [
            'key'           => 'clock_in_morning',
            'name'          => 'Clock In Dadéer',
            'subtitle'      => 'Absen Pagi (Entrada)',
            'icon'          => 'bi-box-arrow-in-right',
            'badge_color'   => 'success',
            'order'         => 1,
            'start'         => '07:00:00',
            'end'           => '08:45:00',
            'start_display' => '07:00',
            'end_display'   => '08:45',
            'time_hint'     => '07:00 - 08:45',
        ],
        'clock_out_lunch' => [
            'key'           => 'clock_out_lunch',
            'name'          => 'Clock Out Almoço',
            'subtitle'      => 'Absen Istirahat Siang',
            'icon'          => 'bi-cup-hot-fill',
            'badge_color'   => 'warning',
            'order'         => 2,
            'start'         => '11:45:00',
            'end'           => '13:00:00',
            'start_display' => '11:45',
            'end_display'   => '13:00',
            'time_hint'     => '11:45 - 13:00',
        ],
        'clock_in_afternoon' => [
            'key'           => 'clock_in_afternoon',
            'name'          => 'Clock In Loraik',
            'subtitle'      => 'Absen Masuk Siang',
            'icon'          => 'bi-arrow-clockwise',
            'badge_color'   => 'info',
            'order'         => 3,
            'start'         => '13:01:00',
            'end'           => '14:30:00',
            'start_display' => '13:01',
            'end_display'   => '14:30',
            'time_hint'     => '13:01 - 14:30',
        ],
        'clock_out_evening' => [
            'key'           => 'clock_out_evening',
            'name'          => 'Clock Out Kalan',
            'subtitle'      => 'Absen Pulang',
            'icon'          => 'bi-box-arrow-left',
            'badge_color'   => 'danger',
            'order'         => 4,
            'start'         => '17:15:00',
            'end'           => '19:00:00',
            'start_display' => '17:15',
            'end_display'   => '19:00',
            'time_hint'     => '17:15 - 19:00',
        ],
    ];

    /**
     * Get dynamic attendance schedule configured by Superadmin.
     * Defaults to official standard:
     * - Clock In Dadéer: 07:00 - 08:45
     * - Clock Out Almoço: 11:45 - 13:00
     * - Clock In Loraik: 13:01 - 14:30
     * - Clock Out Kalan: 17:15 - 19:00
     */
    public static function getSchedules(): array
    {
        $morningStart   = SystemSetting::get('attendance_sched_morning_start', '07:00');
        $morningEnd     = SystemSetting::get('attendance_sched_morning_end', '08:45');
        $lunchStart     = SystemSetting::get('attendance_sched_lunch_start', '11:45');
        $lunchEnd       = SystemSetting::get('attendance_sched_lunch_end', '13:00');
        $afternoonStart = SystemSetting::get('attendance_sched_afternoon_start', '13:01');
        $afternoonEnd   = SystemSetting::get('attendance_sched_afternoon_end', '14:30');
        $eveningStart   = SystemSetting::get('attendance_sched_evening_start', '17:15');
        $eveningEnd     = SystemSetting::get('attendance_sched_evening_end', '19:00');

        $formatSec = function ($val, $fallback) {
            $val = trim((string)($val ?: $fallback));
            return strlen($val) === 5 ? $val . ':00' : (strlen($val) >= 8 ? substr($val, 0, 8) : $val);
        };
        $formatDisp = function ($val, $fallback) {
            $val = trim((string)($val ?: $fallback));
            return substr($val, 0, 5);
        };

        $mStartSec = $formatSec($morningStart, '07:00:00');
        $mEndSec   = $formatSec($morningEnd, '08:45:00');
        $mStartDisp = $formatDisp($morningStart, '07:00');
        $mEndDisp   = $formatDisp($morningEnd, '08:45');

        $lStartSec = $formatSec($lunchStart, '11:45:00');
        $lEndSec   = $formatSec($lunchEnd, '13:00:00');
        $lStartDisp = $formatDisp($lunchStart, '11:45');
        $lEndDisp   = $formatDisp($lunchEnd, '13:00');

        $aStartSec = $formatSec($afternoonStart, '13:01:00');
        $aEndSec   = $formatSec($afternoonEnd, '14:30:00');
        $aStartDisp = $formatDisp($afternoonStart, '13:01');
        $aEndDisp   = $formatDisp($afternoonEnd, '14:30');

        $eStartSec = $formatSec($eveningStart, '17:15:00');
        $eEndSec   = $formatSec($eveningEnd, '19:00:00');
        $eStartDisp = $formatDisp($eveningStart, '17:15');
        $eEndDisp   = $formatDisp($eveningEnd, '19:00');

        return [
            'clock_in_morning' => [
                'key'           => 'clock_in_morning',
                'name'          => 'Clock In Dadéer',
                'subtitle'      => 'Absen Pagi (Entrada)',
                'icon'          => 'bi-box-arrow-in-right',
                'badge_color'   => 'success',
                'order'         => 1,
                'start'         => $mStartSec,
                'end'           => $mEndSec,
                'start_display' => $mStartDisp,
                'end_display'   => $mEndDisp,
                'time_hint'     => $mStartDisp . ' - ' . $mEndDisp,
            ],
            'clock_out_lunch' => [
                'key'           => 'clock_out_lunch',
                'name'          => 'Clock Out Almoço',
                'subtitle'      => 'Absen Istirahat Siang',
                'icon'          => 'bi-cup-hot-fill',
                'badge_color'   => 'warning',
                'order'         => 2,
                'start'         => $lStartSec,
                'end'           => $lEndSec,
                'start_display' => $lStartDisp,
                'end_display'   => $lEndDisp,
                'time_hint'     => $lStartDisp . ' - ' . $lEndDisp,
            ],
            'clock_in_afternoon' => [
                'key'           => 'clock_in_afternoon',
                'name'          => 'Clock In Loraik',
                'subtitle'      => 'Absen Masuk Siang',
                'icon'          => 'bi-arrow-clockwise',
                'badge_color'   => 'info',
                'order'         => 3,
                'start'         => $aStartSec,
                'end'           => $aEndSec,
                'start_display' => $aStartDisp,
                'end_display'   => $aEndDisp,
                'time_hint'     => $aStartDisp . ' - ' . $aEndDisp,
            ],
            'clock_out_evening' => [
                'key'           => 'clock_out_evening',
                'name'          => 'Clock Out Kalan',
                'subtitle'      => 'Absen Pulang',
                'icon'          => 'bi-box-arrow-left',
                'badge_color'   => 'danger',
                'order'         => 4,
                'start'         => $eStartSec,
                'end'           => $eEndSec,
                'start_display' => $eStartDisp,
                'end_display'   => $eEndDisp,
                'time_hint'     => $eStartDisp . ' - ' . $eEndDisp,
            ],
        ];
    }

    /**
     * Get the current time in Asia/Dili timezone.
     */
    public static function now(): Carbon
    {
        return Carbon::now('Asia/Dili');
    }

    /**
     * Get state of a single attendance button for today.
     */
    public function getEventButtonState(string $type, User $user, ?Carbon $now = null, ?array $eligibility = null): array
    {
        $now = $now ?? self::now();
        $currentTime = $now->format('H:i:s');
        $eligibility = $eligibility ?? $this->evaluateDailyEligibility($user, $now->format('Y-m-d'));

        $schedules = self::getSchedules();
        $schedule = $schedules[$type] ?? null;
        if (!$schedule) {
            return [
                'type' => $type,
                'is_enabled' => false,
                'status_code' => 'invalid',
                'status_label' => 'Inválidu',
                'badge_class' => 'bg-secondary',
                'reason' => 'Tipu absénsia la rekoñesidu.',
                'record' => null,
                'schedule' => null,
            ];
        }

        $todayRecords = $eligibility['today_records'] ?? [];
        $record = $todayRecords[$type] ?? null;

        // 1. If already completed today -> permanently DISABLE
        if ($record) {
            return [
                'type' => $type,
                'is_enabled' => false,
                'status_code' => 'completed',
                'status_label' => 'Kompletu Ona',
                'badge_class' => 'bg-success',
                'reason' => "Ita-boot halo ona {$schedule['name']} iha oras {$record->clock_time}.",
                'record' => $record,
                'schedule' => $schedule,
            ];
        }

        // Special authorization check
        $hasSpecialAuth = !empty($eligibility['special_work_info']) || !empty($eligibility['emergency_info']);

        // 2. Check general day eligibility (Leave, Holiday, Weekend)
        if (!$eligibility['allowed'] && !$hasSpecialAuth) {
            $isLeave = ($eligibility['status_type'] ?? '') === 'on_leave';
            return [
                'type' => $type,
                'is_enabled' => false,
                'status_code' => $isLeave ? 'on_leave' : 'day_disabled',
                'status_label' => $isLeave ? 'Licença' : 'Dezativadu',
                'badge_class' => 'bg-secondary',
                'reason' => $eligibility['reason'] ?? 'Absénsia dezativadu ohin loron.',
                'record' => null,
                'schedule' => $schedule,
            ];
        }

        // 3. If special authorization exists, allow outside standard schedule
        if ($hasSpecialAuth) {
            return [
                'type' => $type,
                'is_enabled' => true,
                'status_code' => 'active',
                'status_label' => 'REJISTA AGORA',
                'badge_class' => 'bg-primary',
                'reason' => 'Autorizasaun Espesiál Ativu.',
                'record' => null,
                'schedule' => $schedule,
            ];
        }

        $startTime = $schedule['start'];
        $endTime = $schedule['end'];

        // 4. Before start time -> DISABLE
        if ($currentTime < $startTime) {
            return [
                'type' => $type,
                'is_enabled' => false,
                'status_code' => 'before_time',
                'status_label' => 'Seidauk Loke (' . $schedule['start_display'] . ')',
                'badge_class' => 'bg-secondary',
                'reason' => "Botaun {$schedule['name']} sei loke iha oras {$schedule['start_display']} (Oras Server: {$currentTime}).",
                'record' => null,
                'schedule' => $schedule,
            ];
        }

        // 5. After end time -> DISABLE
        if ($currentTime > $endTime) {
            return [
                'type' => $type,
                'is_enabled' => false,
                'status_code' => 'after_time',
                'status_label' => 'Taka Ona (Expiradu)',
                'badge_class' => 'bg-danger',
                'reason' => "Oras ba {$schedule['name']} taka ona iha {$schedule['end_display']}. Ita-boot la bele halo tan absénsia ne'e.",
                'record' => null,
                'schedule' => $schedule,
            ];
        }

        // 6. Within active window -> ENABLE!
        return [
            'type' => $type,
            'is_enabled' => true,
            'status_code' => 'active',
            'status_label' => 'REJISTA AGORA',
            'badge_class' => 'bg-primary',
            'reason' => "Aberta to'o {$schedule['end_display']}.",
            'record' => null,
            'schedule' => $schedule,
        ];
    }

    /**
     * Get all button states evaluated for today with server time Asia/Dili.
     */
    public function getAllButtonStates(User $user, ?Carbon $now = null, ?array $eligibility = null): array
    {
        $now = $now ?? self::now();
        $eligibility = $eligibility ?? $this->evaluateDailyEligibility($user, $now->format('Y-m-d'));

        $states = [];
        $schedules = self::getSchedules();
        foreach ($schedules as $type => $sched) {
            $states[$type] = $this->getEventButtonState($type, $user, $now, $eligibility);
        }

        return $states;
    }

    /**
     * Check if a user has permission to view the Attendance menu.
     */
    public function canUserViewMenu(?User $user): bool
    {
        return AttendancePermission::isUserAuthorized($user);
    }

    /**
     * Check if user is currently on an active and approved leave.
     */
    public function getActiveLeaveForUser(User $user, ?string $date = null): ?FuncionarioLicenca
    {
        $funcionario = $user->getFuncionarioRecord();
        if (!$funcionario) {
            return null;
        }

        $checkDate = $date ?? self::now()->format('Y-m-d');

        return FuncionarioLicenca::where('funcionario_id', $funcionario->numero_id)
            ->where('status_licenca', 'Aprovada')
            ->whereDate('data_hahu', '<=', $checkDate)
            ->where(function ($query) use ($checkDate) {
                $query->whereNull('data_remata')
                      ->orWhereDate('data_remata', '>=', $checkDate);
            })
            ->first();
    }

    /**
     * Check if user is assigned to an active Emergency Meeting / Official Duty today.
     */
    public function getActiveEmergencyAuthorization(User $user, ?string $date = null): ?EmergencyAttendanceAuthorization
    {
        $funcionario = $user->getFuncionarioRecord();
        $empId = $funcionario ? $funcionario->numero_id : $user->employee_id;
        $checkDate = $date ?? self::now()->format('Y-m-d');

        return EmergencyAttendanceAuthorization::where('meeting_date', $checkDate)
            ->whereIn('status', ['Approved', 'Active'])
            ->whereHas('employees', function ($q) use ($user, $empId) {
                $q->where('user_id', $user->id)
                  ->orWhere('funcionario_id', $empId);
            })
            ->first();
    }

    /**
     * Check if user is assigned to an active Special Workday (e.g. on holiday or weekend).
     */
    public function getActiveSpecialWorkday(User $user, ?string $date = null): ?SpecialWorkdayAuthorization
    {
        $funcionario = $user->getFuncionarioRecord();
        $empId = $funcionario ? $funcionario->numero_id : $user->employee_id;
        $checkDate = $date ?? self::now()->format('Y-m-d');

        return SpecialWorkdayAuthorization::where('work_date', $checkDate)
            ->where('status', 'Approved')
            ->whereHas('employees', function ($q) use ($user, $empId) {
                $q->where('user_id', $user->id)
                  ->orWhere('funcionario_id', $empId);
            })
            ->first();
    }

    /**
     * Evaluate comprehensive daily eligibility for attendance.
     */
    public function evaluateDailyEligibility(User $user, ?string $date = null): array
    {
        $now = self::now();
        $checkDate = $date ?? $now->format('Y-m-d');
        $checkDayOfWeek = Carbon::parse($checkDate)->dayOfWeekIso; // 1 (Mon) to 7 (Sun)

        $settings = AttendanceSetting::getSettings();
        $funcionario = $user->getFuncionarioRecord();
        $empId = $funcionario ? $funcionario->numero_id : ($user->employee_id ?? 'EMP-' . $user->id);

        // Fetch today's records for this user/employee
        $todayRecords = AttendanceRecord::where('employee_id', $empId)
            ->whereDate('attendance_date', $checkDate)
            ->get()
            ->keyBy('attendance_type');

        // 1. Check Menu & Clock Authorization
        if (!$this->canUserViewMenu($user)) {
            return [
                'allowed' => false,
                'status_type' => 'unauthorized',
                'reason' => 'Ita-boot seidauk hetan autorizasaun husi Super Administrador atu asesu Módulo Absénsia.',
                'settings' => $settings,
                'today_records' => $todayRecords,
            ];
        }

        // 2. Check Approved Leave (Licença Aprovada)
        $leave = $this->getActiveLeaveForUser($user, $checkDate);
        if ($leave) {
            return [
                'allowed' => false,
                'status_type' => 'on_leave',
                'reason' => "Ita-Boot iha hela status LICENÇA ({$leave->tipo_licenca}). Períodu: " . 
                            $leave->data_hahu->format('d/m/Y') . 
                            ($leave->data_remata ? ' to\'o ' . $leave->data_remata->format('d/m/Y') : '') . 
                            ". Sistema Absénsia temporariamente dezativadu.",
                'leave_info' => $leave,
                'settings' => $settings,
                'today_records' => $todayRecords,
            ];
        }

        // 3. Check Special Work Authorization (can override holidays and weekends!)
        $specialWork = $this->getActiveSpecialWorkday($user, $checkDate);

        // 4. Check Emergency Meeting Authorization
        $emergencyMeeting = $this->getActiveEmergencyAuthorization($user, $checkDate);

        // 5. Check Public Holiday
        $holiday = PublicHoliday::isHoliday($checkDate);
        if ($holiday && !$specialWork) {
            return [
                'allowed' => false,
                'status_type' => 'holiday',
                'reason' => "Ohin loron feriadu: {$holiday->holiday_name} ({$holiday->holiday_type}). La presiza halo rejistu absénsia.",
                'holiday_info' => $holiday,
                'settings' => $settings,
                'today_records' => $todayRecords,
            ];
        }

        // 6. Check Working Days calendar
        $workingDay = WorkingDay::where('day_of_week', $checkDayOfWeek)->first();
        if ((!$workingDay || !$workingDay->is_active) && !$specialWork) {
            $dayLabel = $workingDay ? $workingDay->day_name : 'Fim de Semana';
            return [
                'allowed' => false,
                'status_type' => 'off_day',
                'reason' => "Ohin la'ós loron servisu ofisiál ({$dayLabel}). Absénsia dezativadu.",
                'working_day' => $workingDay,
                'settings' => $settings,
                'today_records' => $todayRecords,
            ];
        }

        return [
            'allowed' => true,
            'status_type' => $specialWork ? 'special_work' : ($emergencyMeeting ? 'emergency_meeting' : 'normal'),
            'reason' => null,
            'special_work_info' => $specialWork,
            'emergency_info' => $emergencyMeeting,
            'working_day' => $workingDay,
            'settings' => $settings,
            'today_records' => $todayRecords,
        ];
    }

    /**
     * Calculate distance between two GPS coordinates in meters (Haversine formula).
     */
    public static function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000; // in meters

        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lon2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));

        return round($angle * $earthRadius, 2);
    }

    /**
     * Verify if client IP matches authorized IPs or ranges.
     */
    public function verifyIpAddress(string $clientIp): bool
    {
        $whitelisted = AttendanceIpAddress::where('is_active', true)->get();
        if ($whitelisted->isEmpty()) {
            return true; // No restrictions if list empty
        }

        foreach ($whitelisted as $entry) {
            $allowed = trim($entry->ip_address);
            if ($clientIp === $allowed) {
                return true;
            }

            // Check CIDR subnet if provided (e.g. 192.168.1.0/24)
            if (str_contains($allowed, '/')) {
                if ($this->ipInCidr($clientIp, $allowed)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Check if IP is in CIDR subnet.
     */
    private function ipInCidr(string $ip, string $cidr): bool
    {
        list($subnet, $bits) = explode('/', $cidr);
        $ip = ip2long($ip);
        $subnet = ip2long($subnet);
        $mask = -1 << (32 - (int)$bits);
        $subnet &= $mask;
        return ($ip & $mask) == $subnet;
    }

    /**
     * Process Clock In / Clock Out Submission.
     */
    public function processClockEvent(User $user, array $data): array
    {
        $now = self::now();
        $today = $now->format('Y-m-d');
        $currentTime = $now->format('H:i:s');

        $eligibility = $this->evaluateDailyEligibility($user, $today);
        if (!$eligibility['allowed']) {
            return [
                'success' => false,
                'message' => $eligibility['reason'] ?? 'Ita-boot la bele halo absénsia ohin.',
            ];
        }

        $type = $data['attendance_type'] ?? null;
        $schedules = self::getSchedules();
        if (!isset($schedules[$type])) {
            return [
                'success' => false,
                'message' => 'Tipu absénsia la válidu.',
            ];
        }

        $schedule = $schedules[$type];
        $settings = $eligibility['settings'];
        $todayRecords = $eligibility['today_records'];
        $workingDay = $eligibility['working_day'];

        // 1. Double submission prevention (Backend)
        if (isset($todayRecords[$type])) {
            return [
                'success' => false,
                'message' => "Ita-boot rejista ona {$schedule['name']} ba ohin loron. Labele halo absénsia ganda.",
            ];
        }

        // 2. Strict Time Window Validation (Backend - Timezone Asia/Dili)
        $hasSpecialAuth = !empty($eligibility['special_work_info']) || !empty($eligibility['emergency_info']);

        if (!$hasSpecialAuth) {
            // Before start time
            if ($currentTime < $schedule['start']) {
                return [
                    'success' => false,
                    'message' => "Oras ba {$schedule['name']} seidauk loke. Botaun ativa husi {$schedule['start_display']} to'o {$schedule['end_display']} (Oras Server Asia/Dili: {$currentTime}).",
                ];
            }

            // After end time
            if ($currentTime > $schedule['end']) {
                return [
                    'success' => false,
                    'message' => "Oras ba {$schedule['name']} taka ona. Batas ikus mak {$schedule['end_display']} (Oras Server Asia/Dili: {$currentTime}). Ita-boot la bele halo tan absénsia ne'e.",
                ];
            }
        } else {
            // Special authorization override outside regular hours: record in audit log
            if ($currentTime < $schedule['start'] || $currentTime > $schedule['end']) {
                $authTitle = $eligibility['special_work_info'] ? $eligibility['special_work_info']->title : $eligibility['emergency_info']->title;
                AttendanceAuditLog::log(
                    'SPECIAL_SCHEDULE_OVERRIDE',
                    "Absénsia {$schedule['name']} liur oráriu normal ({$currentTime}) uza autorizasaun espesiál: {$authTitle}",
                    [
                        'user_id' => $user->id,
                        'type' => $type,
                        'clock_time' => $currentTime,
                    ]
                );
            }
        }

        // Determine Office / Destination Coordinates
        $targetLat = (float)$settings->latitude;
        $targetLng = (float)$settings->longitude;
        $targetRadius = (int)$settings->radius_meters;
        $authId = null;
        $verificationStatus = 'On Time';

        // Check if there is active emergency meeting with custom location
        if ($eligibility['emergency_info'] && $eligibility['emergency_info']->latitude) {
            $targetLat = (float)$eligibility['emergency_info']->latitude;
            $targetLng = (float)$eligibility['emergency_info']->longitude;
            $targetRadius = (int)$eligibility['emergency_info']->radius_meters;
            $authId = $eligibility['emergency_info']->id;
            $verificationStatus = 'Emergency Meeting';
        } elseif ($eligibility['special_work_info']) {
            $authId = $eligibility['special_work_info']->id;
            $verificationStatus = 'Special Work';
        }

        // Verification Methods Check
        $userLat = isset($data['latitude']) && $data['latitude'] !== '' ? (float)$data['latitude'] : null;
        $userLng = isset($data['longitude']) && $data['longitude'] !== '' ? (float)$data['longitude'] : null;
        $userGpsAcc = isset($data['gps_accuracy']) && $data['gps_accuracy'] !== '' ? (float)$data['gps_accuracy'] : null;
        $clientIp = request()->ip();

        $gpsPassed = false;
        $distance = null;
        if ($userLat !== null && $userLng !== null) {
            $distance = self::calculateDistance($userLat, $userLng, $targetLat, $targetLng);
            $gpsPassed = ($distance <= $targetRadius);
        }

        $cameraPassed = false;
        $photoPath = null;
        if (!empty($data['photo_data'])) {
            $photoPath = $this->saveAttendancePhoto($data['photo_data'], $user->id, $type);
            $cameraPassed = ($photoPath !== null);
        }

        $ipPassed = $this->verifyIpAddress($clientIp);
        $buttonPassed = true; // Clicked the button

        $mode = $settings->verification_mode; // 'AND' or 'OR'
        $methodLabels = [];

        if ($settings->enable_gps) {
            $methodLabels[] = 'GPS';
        }
        if ($settings->enable_camera) {
            $methodLabels[] = 'Camera';
        }
        if ($settings->enable_ip) {
            $methodLabels[] = 'IP';
        }
        if ($settings->enable_button) {
            $methodLabels[] = 'Direct Button';
        }

        if ($mode === 'AND') {
            if ($settings->enable_gps && !$gpsPassed) {
                return [
                    'success' => false,
                    'message' => "GPS inválidu ka distánsia (" . round($distance) . "m) liu radius autorizadu ({$targetRadius}m).",
                ];
            }
            if ($settings->enable_camera && !$cameraPassed) {
                return [
                    'success' => false,
                    'message' => "Fotografia selfie obrigatória ba métodu verifikasaun ne'e.",
                ];
            }
            if ($settings->enable_ip && !$ipPassed) {
                return [
                    'success' => false,
                    'message' => "IP Address ({$clientIp}) la autorizadu ba sistema absénsia.",
                ];
            }
        } else {
            // OR Mode: At least one active method must pass
            $passedAny = false;
            if ($settings->enable_button && $buttonPassed) {
                $passedAny = true;
            }
            if ($settings->enable_gps && $gpsPassed) {
                $passedAny = true;
            }
            if ($settings->enable_camera && $cameraPassed) {
                $passedAny = true;
            }
            if ($settings->enable_ip && $ipPassed) {
                $passedAny = true;
            }

            if (!$passedAny) {
                return [
                    'success' => false,
                    'message' => "Nenhum métodu verifikasaun mak pasa. Favor ativa GPS ka Kamera.",
                ];
            }
        }

        // Calculate On Time / Late status for morning clock in
        if ($type === 'clock_in_morning' && $workingDay && $verificationStatus === 'On Time') {
            $standardTime = $workingDay->clock_in_time ?? '08:00:00';
            $tolerance = (int)($workingDay->late_tolerance_minutes ?? 15);
            $lateThreshold = Carbon::parse($today . ' ' . $standardTime)->addMinutes($tolerance)->format('H:i:s');

            if ($currentTime > $lateThreshold) {
                $verificationStatus = 'Late';
            }
        }

        // Calculate Early Departure for evening clock out
        if ($type === 'clock_out_evening' && $workingDay && $verificationStatus === 'On Time') {
            $standardLeaveTime = $workingDay->clock_out_evening_time ?? '17:30:00';
            if ($currentTime < $standardLeaveTime) {
                $verificationStatus = 'Early Departure';
            }
        }

        $funcionario = $user->getFuncionarioRecord();
        $empId = $funcionario ? $funcionario->numero_id : ($user->employee_id ?? 'EMP-' . $user->id);

        $record = AttendanceRecord::create([
            'user_id' => $user->id,
            'employee_id' => $empId,
            'funcionario_id' => $funcionario?->id,
            'attendance_date' => $today,
            'attendance_type' => $type,
            'clock_time' => $currentTime,
            'latitude' => $userLat,
            'longitude' => $userLng,
            'gps_accuracy' => $userGpsAcc,
            'distance_from_office' => $distance,
            'ip_address' => $clientIp,
            'photo_path' => $photoPath,
            'verification_method' => implode(' + ', $methodLabels),
            'verification_status' => $verificationStatus,
            'authorization_id' => $authId,
            'device_info' => request()->header('User-Agent'),
            'remarks' => $data['remarks'] ?? null,
        ]);

        AttendanceAuditLog::log(
            'CLOCK_EVENT',
            "Utilizador {$user->name} ({$empId}) halo " . AttendanceRecord::getTypeLabel($type) . " ho status {$verificationStatus}.",
            [
                'attendance_id' => $record->id,
                'type' => $type,
                'distance' => $distance,
                'verification_status' => $verificationStatus,
            ]
        );

        return [
            'success' => true,
            'message' => AttendanceRecord::getTypeLabel($type) . " rejistadu ho susessu! Status: {$verificationStatus}.",
            'record' => $record,
        ];
    }

    /**
     * Save base64 captured photo into secure storage.
     */
    private function saveAttendancePhoto(string $base64Data, int $userId, string $type): ?string
    {
        try {
            if (preg_match('/^data:image\/(\w+);base64,/', $base64Data, $typeMatch)) {
                $data = substr($base64Data, strpos($base64Data, ',') + 1);
                $ext = strtolower($typeMatch[1]);
            } else {
                $data = $base64Data;
                $ext = 'jpg';
            }

            $decoded = base64_decode($data);
            if ($decoded === false) {
                return null;
            }

            $fileName = 'attendance_' . $userId . '_' . date('Ymd_His') . '_' . Str::random(6) . '.' . $ext;
            $path = 'public/attendance_photos/' . $fileName;

            Storage::disk('local')->put($path, $decoded);

            return 'storage/attendance_photos/' . $fileName;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
