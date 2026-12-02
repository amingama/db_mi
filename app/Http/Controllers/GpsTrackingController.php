<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GpsOfficeGeofence;
use App\Models\GpsFieldWorkRequest;
use App\Models\GpsTrackingSession;
use App\Models\GpsLocationLog;
use App\Models\GpsTrackingPermission;
use App\Models\GpsTrackingAuditLog;
use App\Models\Funcionario;
use App\Models\DiresaunGeral;
use App\Models\DiresaunNacional;
use App\Models\Departamento;
use App\Models\Seccao;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class GpsTrackingController extends Controller
{
    /**
     * 1. Dashboard GPS Tracking
     */
    public function dashboard(Request $request)
    {
        $user = auth()->user();
        $geofence = GpsOfficeGeofence::getDefault();

        // Accessible sessions
        $sessionsQuery = GpsTrackingSession::accessibleBy($user)
            ->with(['funcionario', 'user', 'fieldWorkRequest', 'officeGeofence']);

        // Today's sessions
        $todaySessions = (clone $sessionsQuery)
            ->whereDate('start_time', now()->toDateString())
            ->get();

        // Active sessions right now
        $activeSessions = (clone $sessionsQuery)
            ->where('is_active', true)
            ->orderBy('last_ping_at', 'desc')
            ->get();

        // KPI Counts
        $totalFuncionarios = Funcionario::count();
        $countInOffice = $activeSessions->where('status', GpsTrackingSession::STATUS_IN_OFFICE)->count();
        $countOutside = $activeSessions->where('status', GpsTrackingSession::STATUS_OUTSIDE_OFFICE)->count();
        $countOfficialDuty = $activeSessions->where('status', GpsTrackingSession::STATUS_ON_OFFICIAL_DUTY)->count();
        $countActiveGps = $activeSessions->count();
        $countUnavailable = $activeSessions->where('status', GpsTrackingSession::STATUS_LOCATION_UNAVAILABLE)->count();

        // Pending field work requests
        $pendingFieldWorkQuery = GpsFieldWorkRequest::accessibleBy($user)
            ->where('status', GpsFieldWorkRequest::STATUS_PENDENTE);
        $pendingFieldWorkCount = $pendingFieldWorkQuery->count();

        // Recent Notifications (status changes / movements)
        $recentLogs = GpsLocationLog::whereHas('session', function ($q) use ($user) {
                GpsTrackingSession::accessibleBy($user);
            })
            ->with(['funcionario', 'session'])
            ->whereIn('status_at_time', [
                GpsTrackingSession::STATUS_OUTSIDE_OFFICE,
                GpsTrackingSession::STATUS_ON_OFFICIAL_DUTY,
                GpsTrackingSession::STATUS_RETURNED_TO_OFFICE
            ])
            ->orderBy('recorded_at', 'desc')
            ->take(8)
            ->get();

        // Organic Unit breakdown of active personnel
        $unitBreakdown = Funcionario::selectRaw('COALESCE(diresaun_geral, "Seluk") as unidade, count(*) as total')
            ->groupBy('unidade')
            ->orderBy('total', 'desc')
            ->get();

        // Audit log
        GpsTrackingAuditLog::log('VIEW_DASHBOARD', null, null, ['user_id' => $user->id]);

        return view('gps.dashboard', compact(
            'geofence',
            'activeSessions',
            'todaySessions',
            'totalFuncionarios',
            'countInOffice',
            'countOutside',
            'countOfficialDuty',
            'countActiveGps',
            'countUnavailable',
            'pendingFieldWorkCount',
            'recentLogs',
            'unitBreakdown'
        ));
    }

    /**
     * 2. Live GPS Tracking Map
     */
    public function live(Request $request)
    {
        $user = auth()->user();
        $geofences = GpsOfficeGeofence::where('is_active', true)->get();
        $defaultGeofence = GpsOfficeGeofence::getDefault();

        // Filter dropdowns
        $diresoensGerais = DiresaunGeral::where('status', 'Ativu')->orderBy('naran', 'asc')->get();
        $diresoensNacionais = DiresaunNacional::where('status', 'Ativu')->orderBy('naran', 'asc')->get();
        $departamentos = Departamento::where('status', 'Ativu')->orderBy('naran', 'asc')->get();

        GpsTrackingAuditLog::log('VIEW_LIVE_MAP', null, null, ['user_id' => $user->id]);

        return view('gps.live', compact(
            'geofences',
            'defaultGeofence',
            'diresoensGerais',
            'diresoensNacionais',
            'departamentos'
        ));
    }

    /**
     * 3. Historiku Viajen
     */
    public function history(Request $request)
    {
        $user = auth()->user();
        $query = GpsTrackingSession::accessibleBy($user)
            ->with(['funcionario', 'user', 'fieldWorkRequest', 'officeGeofence', 'locationLogs'])
            ->withCount('locationLogs');

        if ($search = $request->input('search')) {
            $query->whereHas('funcionario', function ($q) use ($search) {
                $q->where('naran_kompletu', 'like', "%{$search}%")
                  ->orWhere('numero_id', 'like', "%{$search}%");
            });
        }

        if ($dataInicio = $request->input('data_inicio')) {
            $query->whereDate('start_time', '>=', $dataInicio);
        }

        if ($dataFim = $request->input('data_fim')) {
            $query->whereDate('start_time', '<=', $dataFim);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($dg = $request->input('diresaun_geral')) {
            $query->whereHas('funcionario', function ($q) use ($dg) {
                $q->where('diresaun_geral', $dg);
            });
        }

        $sessions = $query->orderBy('start_time', 'desc')->paginate(12)->withQueryString();

        // Dropdowns for filtering
        $diresoensGerais = DiresaunGeral::where('status', 'Ativu')->orderBy('naran', 'asc')->get();
        $geofence = GpsOfficeGeofence::getDefault();

        return view('gps.history', compact('sessions', 'diresoensGerais', 'geofence'));
    }

    /**
     * 3b. Route Detail / Playback for a single session
     */
    public function routeDetail($sessionId)
    {
        $user = auth()->user();
        $session = GpsTrackingSession::accessibleBy($user)
            ->with(['funcionario', 'user', 'fieldWorkRequest', 'officeGeofence', 'locationLogs'])
            ->findOrFail($sessionId);

        $geofence = $session->officeGeofence ?: GpsOfficeGeofence::getDefault();
        $logs = $session->locationLogs;

        GpsTrackingAuditLog::log('VIEW_ROUTE_DETAIL', $session->funcionario_id, $session->funcionario->naran_kompletu ?? null, ['session_id' => $session->id]);

        return view('gps.route_detail', compact('session', 'geofence', 'logs'));
    }

    /**
     * 4. Relatóriu GPS
     */
    public function reports(Request $request)
    {
        $user = auth()->user();
        $query = GpsTrackingSession::accessibleBy($user)
            ->with(['funcionario', 'user', 'fieldWorkRequest', 'officeGeofence']);

        if ($search = $request->input('search')) {
            $query->whereHas('funcionario', function ($q) use ($search) {
                $q->where('naran_kompletu', 'like', "%{$search}%")
                  ->orWhere('numero_id', 'like', "%{$search}%");
            });
        }

        if ($dataInicio = $request->input('data_inicio')) {
            $query->whereDate('start_time', '>=', $dataInicio);
        }

        if ($dataFim = $request->input('data_fim')) {
            $query->whereDate('start_time', '<=', $dataFim);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $sessions = $query->orderBy('start_time', 'desc')->paginate(15)->withQueryString();

        // Summary stats
        $totalSessions = (clone $query)->count();
        $totalDistance = (clone $query)->sum('total_distance_km');
        $fieldWorkCount = (clone $query)->whereNotNull('field_work_request_id')->count();

        return view('gps.reports', compact('sessions', 'totalSessions', 'totalDistance', 'fieldWorkCount'));
    }

    /**
     * 4b. Export Reports / Print
     */
    public function exportPdf(Request $request)
    {
        $user = auth()->user();
        $query = GpsTrackingSession::accessibleBy($user)
            ->with(['funcionario', 'user', 'fieldWorkRequest', 'officeGeofence']);

        if ($search = $request->input('search')) {
            $query->whereHas('funcionario', function ($q) use ($search) {
                $q->where('naran_kompletu', 'like', "%{$search}%")
                  ->orWhere('numero_id', 'like', "%{$search}%");
            });
        }
        if ($dataInicio = $request->input('data_inicio')) {
            $query->whereDate('start_time', '>=', $dataInicio);
        }
        if ($dataFim = $request->input('data_fim')) {
            $query->whereDate('start_time', '<=', $dataFim);
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $sessions = $query->orderBy('start_time', 'desc')->get();

        return view('gps.print_report', compact('sessions', 'request'));
    }

    /**
     * 5. Konfigurasaun GPS & Geofencing
     */
    public function settings(Request $request)
    {
        $user = auth()->user();
        if (!$user->isAdmin() && !$user->isSuperAdmin()) {
            return redirect()->route('gps.dashboard')->with('error', 'Ita boot la iha permisaun atu asesu konfigurasaun GPS.');
        }

        $geofences = GpsOfficeGeofence::orderBy('id', 'asc')->get();
        $primaryGeofence = GpsOfficeGeofence::getDefault();
        $auditLogs = GpsTrackingAuditLog::orderBy('created_at', 'desc')->take(20)->get();

        return view('gps.settings', compact('geofences', 'primaryGeofence', 'auditLogs'));
    }

    /**
     * 5b. Update Geofence Configuration
     */
    public function updateGeofence(Request $request, $id = null)
    {
        $user = auth()->user();
        if (!$user->isAdmin() && !$user->isSuperAdmin()) {
            return redirect()->back()->with('error', 'Acessu negadu.');
        }

        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'latitude'      => 'required|numeric|between:-90,90',
            'longitude'     => 'required|numeric|between:-180,180',
            'radius_meters' => 'required|integer|min:20|max:5000',
            'address'       => 'nullable|string|max:255',
            'description'   => 'nullable|string',
        ]);

        $geofence = $id ? GpsOfficeGeofence::findOrFail($id) : GpsOfficeGeofence::getDefault();
        $geofence->update($validated);

        GpsTrackingAuditLog::log('UPDATE_GEOFENCE', null, null, [
            'geofence_id'   => $geofence->id,
            'name'          => $geofence->name,
            'radius_meters' => $geofence->radius_meters,
            'coordinates'   => [$geofence->latitude, $geofence->longitude],
        ]);

        return redirect()->back()->with('success', "Konfigurasaun Geofence '{$geofence->name}' atualiza ho susesu!");
    }

    /**
     * 6. Pedidu Servisu Liur (Field Work Requests)
     */
    public function fieldWorkIndex(Request $request)
    {
        $user = auth()->user();
        $query = GpsFieldWorkRequest::accessibleBy($user)
            ->with(['funcionario', 'user', 'superior', 'aprovadoPor']);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('naran_kompletu', 'like', "%{$search}%")
                  ->orWhere('destinu', 'like', "%{$search}%")
                  ->orWhere('objetivu_servisu', 'like', "%{$search}%");
            });
        }

        $requests = $query->orderBy('data_servisu', 'desc')->paginate(12)->withQueryString();

        return view('gps.field_work.index', compact('requests'));
    }

    /**
     * 6b. Create Field Work Request
     */
    public function fieldWorkCreate(Request $request)
    {
        $user = auth()->user();
        $myFunc = $user->getFuncionarioRecord();

        $allFuncionarios = [];
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            $allFuncionarios = Funcionario::orderBy('naran_kompletu', 'asc')->get();
        }

        $selectedFuncId = $request->input('funcionario_id', $myFunc ? $myFunc->id : null);
        $activeFunc = $selectedFuncId ? Funcionario::find($selectedFuncId) : $myFunc;

        $geofence = GpsOfficeGeofence::getDefault();

        return view('gps.field_work.create', compact('activeFunc', 'allFuncionarios', 'geofence'));
    }

    /**
     * 6c. Store Field Work Request
     */
    public function fieldWorkStore(Request $request)
    {
        $user = auth()->user();
        $validated = $request->validate([
            'funcionario_id'        => 'required|exists:funcionarios,id',
            'data_servisu'          => 'required|date',
            'oras_sai_estimadu'     => 'required|string|max:10',
            'oras_fila_estimadu'    => 'required|string|max:10',
            'destinu'               => 'required|string|max:255',
            'objetivu_servisu'      => 'required|string|max:255',
            'deskrisaun_atividade'  => 'required|string',
            'destinu_latitude'      => 'nullable|numeric|between:-90,90',
            'destinu_longitude'     => 'nullable|numeric|between:-180,180',
            'destinu_radius'        => 'nullable|integer|min:50|max:5000',
        ]);

        $funcionario = Funcionario::findOrFail($validated['funcionario_id']);
        
        // Auto resolve superior based on institutional hierarchy
        $superiorInfo = \App\Models\RelatorioAtividade::resolveSuperior($funcionario);

        $fw = GpsFieldWorkRequest::create([
            'funcionario_id'        => $funcionario->id,
            'user_id'               => $user->id,
            'naran_kompletu'        => $funcionario->naran_kompletu,
            'numero_id'             => $funcionario->numero_id,
            'kargo'                 => $funcionario->kargo_actual ?: $funcionario->cargo,
            'diresaun_geral'        => $funcionario->diresaun_geral,
            'diresaun_nacional'     => $funcionario->diresaun_nacional,
            'departamento'          => $funcionario->departamento,
            'seccao'                => $funcionario->seccao,
            'data_servisu'          => $validated['data_servisu'],
            'oras_sai_estimadu'     => $validated['oras_sai_estimadu'],
            'oras_fila_estimadu'    => $validated['oras_fila_estimadu'],
            'destinu'               => $validated['destinu'],
            'objetivu_servisu'      => $validated['objetivu_servisu'],
            'deskrisaun_atividade'  => $validated['deskrisaun_atividade'],
            'destinu_latitude'      => $validated['destinu_latitude'] ?? null,
            'destinu_longitude'     => $validated['destinu_longitude'] ?? null,
            'destinu_radius'        => $validated['destinu_radius'] ?? 200,
            'status'                => GpsFieldWorkRequest::STATUS_PENDENTE,
            'superior_id'           => $superiorInfo['superior_id'],
            'superior_kargo'        => $superiorInfo['superior_kargo'],
            'superior_naran'        => $superiorInfo['superior_naran'],
        ]);

        GpsTrackingAuditLog::log('CREATE_FIELD_WORK', $funcionario->id, $funcionario->naran_kompletu, ['request_id' => $fw->id]);

        return redirect()->route('gps.field_work.index')
            ->with('success', "Pedidu servisu liur ba destinu '{$fw->destinu}' submete ona ho susesu! Hein avaliasaun husi {$fw->superior_kargo}.");
    }

    /**
     * 6d. Approve Field Work Request
     */
    public function fieldWorkAprova(Request $request, $id)
    {
        $user = auth()->user();
        $fw = GpsFieldWorkRequest::findOrFail($id);

        if (!$fw->canBeApprovedBy($user)) {
            return redirect()->back()->with('error', 'Ita boot la iha permisaun jerárkika atu aprova pedidu ne\'e.');
        }

        $fw->status = GpsFieldWorkRequest::STATUS_APROVA;
        $fw->aprovado_por_user_id = $user->id;
        $fw->aprovado_em = now();
        $fw->nota_aprovador = $request->input('nota');
        $fw->save();

        GpsTrackingAuditLog::log('APPROVE_FIELD_WORK', $fw->funcionario_id, $fw->naran_kompletu, ['request_id' => $fw->id]);

        return redirect()->back()->with('success', "Pedidu servisu liur ba {$fw->naran_kompletu} APROVA ona!");
    }

    /**
     * 6e. Reject Field Work Request
     */
    public function fieldWorkRejeita(Request $request, $id)
    {
        $user = auth()->user();
        $fw = GpsFieldWorkRequest::findOrFail($id);

        if (!$fw->canBeApprovedBy($user)) {
            return redirect()->back()->with('error', 'Ita boot la iha permisaun jerárkika atu rejeita pedidu ne\'e.');
        }

        $fw->status = GpsFieldWorkRequest::STATUS_REJEITA;
        $fw->aprovado_por_user_id = $user->id;
        $fw->aprovado_em = now();
        $fw->nota_aprovador = $request->input('nota', 'Pedidu rejeitadu.');
        $fw->save();

        GpsTrackingAuditLog::log('REJECT_FIELD_WORK', $fw->funcionario_id, $fw->naran_kompletu, ['request_id' => $fw->id]);

        return redirect()->back()->with('warning', "Pedidu servisu liur ba {$fw->naran_kompletu} REJEITA ona.");
    }

    /**
     * 7. My GPS Tracker (Employee Personal Interface)
     */
    public function myTracker(Request $request)
    {
        $user = auth()->user();
        $myFunc = $user->getFuncionarioRecord();

        if (!$myFunc) {
            return redirect()->route('dashboard')
                ->with('error', 'Konta utilizadór ne\'e seidauk liga ho dadus funsionáriu.');
        }

        $geofence = GpsOfficeGeofence::getDefault();

        // Check if there is an active session
        $activeSession = GpsTrackingSession::where('funcionario_id', $myFunc->id)
            ->where('is_active', true)
            ->first();

        // Check approved field work for today
        $todayFieldWork = GpsFieldWorkRequest::where('funcionario_id', $myFunc->id)
            ->whereDate('data_servisu', now()->toDateString())
            ->whereIn('status', [GpsFieldWorkRequest::STATUS_APROVA, GpsFieldWorkRequest::STATUS_EM_ANDAMENTO])
            ->first();

        return view('gps.my_tracker', compact('myFunc', 'geofence', 'activeSession', 'todayFieldWork'));
    }

    /**
     * 7b. Start Tracking Session
     */
    public function startSession(Request $request)
    {
        $user = auth()->user();
        $myFunc = $user->getFuncionarioRecord();

        if (!$myFunc) {
            return response()->json(['success' => false, 'message' => 'Funsionáriu la eziste.'], 403);
        }

        // Close any old active sessions
        GpsTrackingSession::where('funcionario_id', $myFunc->id)
            ->where('is_active', true)
            ->update([
                'is_active' => false,
                'end_time'  => now(),
                'status'    => GpsTrackingSession::STATUS_COMPLETED
            ]);

        $geofence = GpsOfficeGeofence::getDefault();

        // Attach approved field work if any
        $fw = GpsFieldWorkRequest::where('funcionario_id', $myFunc->id)
            ->whereDate('data_servisu', now()->toDateString())
            ->where('status', GpsFieldWorkRequest::STATUS_APROVA)
            ->first();

        if ($fw) {
            $fw->status = GpsFieldWorkRequest::STATUS_EM_ANDAMENTO;
            $fw->oras_sai_real = now();
            $fw->save();
        }

        $session = GpsTrackingSession::create([
            'funcionario_id'        => $myFunc->id,
            'user_id'               => $user->id,
            'field_work_request_id' => $fw ? $fw->id : null,
            'office_geofence_id'    => $geofence->id,
            'start_time'            => now(),
            'status'                => $fw ? GpsTrackingSession::STATUS_ON_OFFICIAL_DUTY : GpsTrackingSession::STATUS_IN_OFFICE,
            'is_active'             => true,
            'device_info'           => $request->header('User-Agent'),
        ]);

        GpsTrackingAuditLog::log('START_TRACKING', $myFunc->id, $myFunc->naran_kompletu, ['session_id' => $session->id]);

        return response()->json([
            'success'    => true,
            'message'    => 'Tracking session hahú ona ho susesu.',
            'session_id' => $session->id,
            'status'     => $session->status,
        ]);
    }

    /**
     * 7c. Stop Tracking Session
     */
    public function stopSession(Request $request)
    {
        $user = auth()->user();
        $myFunc = $user->getFuncionarioRecord();

        if (!$myFunc) {
            return response()->json(['success' => false, 'message' => 'Funsionáriu la eziste.'], 403);
        }

        $session = GpsTrackingSession::where('funcionario_id', $myFunc->id)
            ->where('is_active', true)
            ->first();

        if ($session) {
            $session->is_active = false;
            $session->end_time  = now();
            $session->status    = GpsTrackingSession::STATUS_COMPLETED;
            $session->save();

            // If field work was attached, mark completed
            if ($session->field_work_request_id && $session->fieldWorkRequest) {
                $session->fieldWorkRequest->status = GpsFieldWorkRequest::STATUS_KOMPLETU;
                $session->fieldWorkRequest->oras_fila_real = now();
                $session->fieldWorkRequest->save();
            }

            GpsTrackingAuditLog::log('STOP_TRACKING', $myFunc->id, $myFunc->naran_kompletu, ['session_id' => $session->id]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Tracking session remata ona.',
        ]);
    }

    /**
     * 8. REST API: Receive GPS Location Ping
     */
    public function apiPing(Request $request)
    {
        $user = auth()->user();
        $myFunc = $user ? $user->getFuncionarioRecord() : null;

        $validated = $request->validate([
            'latitude'    => 'required|numeric|between:-90,90',
            'longitude'   => 'required|numeric|between:-180,180',
            'accuracy'    => 'nullable|numeric',
            'speed'       => 'nullable|numeric',
            'altitude'    => 'nullable|numeric',
            'heading'     => 'nullable|numeric',
            'battery'     => 'nullable|integer',
            'session_id'  => 'nullable|integer',
        ]);

        if (!$myFunc) {
            return response()->json(['success' => false, 'message' => 'Konta utilizadór la iha relasaun ho funsionáriu.'], 403);
        }

        // Find active session or create auto-session
        $session = null;
        if (!empty($validated['session_id'])) {
            $session = GpsTrackingSession::where('id', $validated['session_id'])
                ->where('funcionario_id', $myFunc->id)
                ->where('is_active', true)
                ->first();
        }

        if (!$session) {
            $session = GpsTrackingSession::where('funcionario_id', $myFunc->id)
                ->where('is_active', true)
                ->first();
        }

        // If still no session, create one automatically
        if (!$session) {
            $geofence = GpsOfficeGeofence::getDefault();
            $session = GpsTrackingSession::create([
                'funcionario_id'     => $myFunc->id,
                'user_id'            => $user->id,
                'office_geofence_id' => $geofence->id,
                'start_time'         => now(),
                'status'             => GpsTrackingSession::STATUS_IN_OFFICE,
                'is_active'          => true,
            ]);
        }

        // Record ping
        $log = $session->recordPing(
            (float)$validated['latitude'],
            (float)$validated['longitude'],
            isset($validated['accuracy']) ? (float)$validated['accuracy'] : null,
            isset($validated['speed']) ? (float)$validated['speed'] : null,
            isset($validated['battery']) ? (int)$validated['battery'] : null,
            isset($validated['altitude']) ? (float)$validated['altitude'] : null,
            isset($validated['heading']) ? (float)$validated['heading'] : null
        );

        return response()->json([
            'success'               => true,
            'status'                => $session->status,
            'is_inside_office'      => $session->is_inside_office,
            'total_distance_km'     => round((float)$session->total_distance_km, 2),
            'last_ping'             => $session->last_ping_at ? $session->last_ping_at->format('H:i:s') : null,
            'distance_from_office'  => round((float)$log->distance_from_office_meters),
        ]);
    }

    /**
     * 9. REST API: Live Positions for Map Polling
     */
    public function apiLivePositions(Request $request)
    {
        $user = auth()->user();
        $geofences = GpsOfficeGeofence::where('is_active', true)->get();

        $query = GpsTrackingSession::accessibleBy($user)
            ->where('is_active', true)
            ->with(['funcionario', 'fieldWorkRequest', 'officeGeofence']);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($dg = $request->input('diresaun_geral')) {
            $query->whereHas('funcionario', function ($q) use ($dg) {
                $q->where('diresaun_geral', $dg);
            });
        }

        if ($search = $request->input('search')) {
            $query->whereHas('funcionario', function ($q) use ($search) {
                $q->where('naran_kompletu', 'like', "%{$search}%")
                  ->orWhere('numero_id', 'like', "%{$search}%");
            });
        }

        $sessions = $query->get();

        $positions = $sessions->map(function ($s) {
            $f = $s->funcionario;
            return [
                'session_id'        => $s->id,
                'funcionario_id'    => $s->funcionario_id,
                'naran'             => $f ? $f->naran_kompletu : 'N/A',
                'numero_id'         => $f ? $f->numero_id : '-',
                'kargo'             => $f ? ($f->kargo_actual ?: $f->cargo) : 'Staff',
                'diresaun_geral'    => $f ? $f->diresaun_geral : '-',
                'diresaun_nacional' => $f ? $f->diresaun_nacional : '-',
                'departamento'      => $f ? $f->departamento : '-',
                'seccao'            => $f ? $f->seccao : '-',
                'latitude'          => (float)$s->current_latitude,
                'longitude'         => (float)$s->current_longitude,
                'accuracy'          => (float)$s->current_accuracy,
                'speed'             => (float)$s->current_speed,
                'battery'           => $s->current_battery,
                'status'            => $s->status,
                'total_distance_km' => round((float)$s->total_distance_km, 2),
                'last_ping'         => $s->last_ping_at ? $s->last_ping_at->diffForHumans() : 'Seidauk iha ping',
                'last_ping_exact'   => $s->last_ping_at ? $s->last_ping_at->format('H:i:s') : '-',
                'destinu'           => $s->fieldWorkRequest ? $s->fieldWorkRequest->destinu : null,
                'objetivu'          => $s->fieldWorkRequest ? $s->fieldWorkRequest->objetivu_servisu : null,
            ];
        });

        return response()->json([
            'geofences' => $geofences,
            'positions' => $positions,
            'count'     => $positions->count(),
            'timestamp' => now()->format('H:i:s'),
        ]);
    }

    /**
     * 10. REST API: Route Polyline Points for Playback
     */
    public function apiSessionRoute($sessionId)
    {
        $user = auth()->user();
        $session = GpsTrackingSession::accessibleBy($user)->findOrFail($sessionId);

        $logs = GpsLocationLog::where('session_id', $session->id)
            ->orderBy('recorded_at', 'asc')
            ->get(['latitude', 'longitude', 'accuracy', 'speed', 'battery_level', 'status_at_time', 'recorded_at']);

        $points = $logs->map(function ($l) {
            return [
                'lat'         => (float)$l->latitude,
                'lng'         => (float)$l->longitude,
                'accuracy'    => (float)$l->accuracy,
                'speed'       => (float)$l->speed,
                'status'      => $l->status_at_time,
                'recorded_at' => $l->recorded_at->format('H:i:s'),
            ];
        });

        return response()->json([
            'session_id' => $session->id,
            'points'     => $points,
            'count'      => $points->count(),
        ]);
    }
}
