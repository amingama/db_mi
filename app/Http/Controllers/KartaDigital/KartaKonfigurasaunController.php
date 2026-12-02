<?php

namespace App\Http\Controllers\KartaDigital;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CorrespondenceUserPermission;
use App\Models\CorrespondenceExternalInstitution;
use App\Models\CorrespondenceAuditLog;
use App\Models\CorrespondenceAttachment;
use App\Models\MenuAuthorization;
use App\Models\User;
use App\Models\DiresaunGeral;
use App\Models\DiresaunNacional;
use App\Models\Departamento;
use App\Models\Seccao;
use Illuminate\Support\Facades\Storage;

class KartaKonfigurasaunController extends Controller
{
    public function index(Request $request)
    {
        // Enforce Super Admin for Configuration
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Aksesu ne\'e de\'it ba Super Administrador.');
        }

        $activeTab = $request->query('tab', 'permissions');

        // 1. Permissions list
        $permissions = CorrespondenceUserPermission::with(['user', 'diresaunGeral', 'diresaunNacional', 'departamento', 'seccao', 'authorizer'])
            ->latest()
            ->paginate(15, ['*'], 'perm_page');

        $users = User::where('status', 'Ativu')->orderBy('name')->get();
        $diresoensGerais = DiresaunGeral::where('status', 'Ativu')->orderBy('naran')->get();
        $diresoensNacionais = DiresaunNacional::where('status', 'Ativu')->orderBy('naran')->get();
        $departamentos = Departamento::where('status', 'Ativu')->orderBy('naran')->get();
        $seccaos = Seccao::where('status', 'Ativu')->orderBy('naran')->get();

        // 2. External Institutions list
        $instType = $request->query('inst_type');
        $institutionsQ = CorrespondenceExternalInstitution::query();
        if ($instType) $institutionsQ->where('type', $instType);
        $institutions = $institutionsQ->orderBy('name')->paginate(15, ['*'], 'inst_page');

        // 3. Audit Logs
        $auditAction = $request->query('audit_action');
        $auditQ = CorrespondenceAuditLog::query();
        if ($auditAction) $auditQ->where('action', $auditAction);
        $auditLogs = $auditQ->latest('created_at')->paginate(20, ['*'], 'audit_page');

        return view('karta_digital.konfigurasaun.index', compact(
            'activeTab',
            'permissions',
            'users',
            'diresoensGerais',
            'diresoensNacionais',
            'departamentos',
            'seccaos',
            'institutions',
            'instType',
            'auditLogs',
            'auditAction'
        ));
    }

    public function storePermission(Request $request)
    {
        if (!auth()->user()->isSuperAdmin()) abort(403);

        // Normalize role_type from either role_type or correspondence_role
        $rawRole = $request->role_type ?: $request->correspondence_role;
        $roleMap = [
            'operador' => 'staff',
            'chefe_seccao' => 'admin_sec',
            'chefe_departamento' => 'admin_dep',
            'diretor_nacional' => 'admin_dn',
            'diretor_geral' => 'admin_dg',
            'gabinete_ministro' => 'superadmin',
            'arquivista' => 'staff',
            'auditor' => 'staff',
        ];
        $roleType = isset($roleMap[$rawRole]) ? $roleMap[$rawRole] : ($rawRole ?: 'staff');
        $request->merge(['role_type' => $roleType]);

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'role_type' => 'required|in:superadmin,admin_dg,admin_dn,admin_dep,admin_sec,staff',
            'diresaun_geral_id' => 'nullable|exists:diresaun_gerals,id',
            'diresaun_nacional_id' => 'nullable|exists:diresaun_nacionals,id',
            'departamento_id' => 'nullable|exists:departamentos,id',
            'seccao_id' => 'nullable|exists:seccaos,id',
            'notes' => 'nullable|string',
        ]);

        $canView = $request->has('view_correspondence') || $request->has('can_view_incoming') || true;
        $canCreateIn = $request->has('create_incoming') || $request->has('can_register_incoming');
        $canCreateOut = $request->has('create_outgoing') || $request->has('can_create_outgoing');
        $canApprove = $request->has('approve_outgoing') || $request->has('can_approve');
        $canDistribute = $request->has('distribute_incoming') || $request->has('can_distribute');
        $canArchive = $request->has('archive_correspondence') || $request->has('can_archive');
        $canViewConfidential = $request->has('view_confidential') || $request->has('can_view_confidential');

        $perm = CorrespondenceUserPermission::updateOrCreate(
            ['user_id' => $request->user_id],
            [
                'role_type' => $roleType,
                'diresaun_geral_id' => $request->diresaun_geral_id,
                'diresaun_nacional_id' => $request->diresaun_nacional_id,
                'departamento_id' => $request->departamento_id,
                'seccao_id' => $request->seccao_id,
                'can_view_menu' => true,
                'view_correspondence' => $canView,
                'create_incoming' => $canCreateIn,
                'create_outgoing' => $canCreateOut,
                'edit_correspondence' => $request->has('edit_correspondence') || $canCreateIn || $canCreateOut,
                'approve_outgoing' => $canApprove,
                'distribute_incoming' => $canDistribute,
                'archive_correspondence' => $canArchive,
                'manage_folders' => $request->has('manage_folders') || in_array($roleType, ['superadmin', 'admin_dg']),
                'view_reports' => $request->has('view_reports') || in_array($roleType, ['superadmin', 'admin_dg', 'admin_dn']),
                'manage_permissions' => $request->has('manage_permissions') || ($roleType === 'superadmin'),
                'is_active' => true,
                'authorized_by' => auth()->id(),
                'notes' => $request->notes,
            ]
        );

        $targetUser = User::find($request->user_id);

        MenuAuthorization::updateOrCreate(
            [
                'user_id'  => $request->user_id,
                'menu_key' => MenuAuthorization::MENU_KARTA_DIGITAL,
            ],
            [
                'status'      => MenuAuthorization::STATUS_APPROVED,
                'is_active'   => true,
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'rejected_at' => null,
            ]
        );

        CorrespondenceAuditLog::log(
            'permission_change',
            "Super Admin fó/atualiza autorizasaun Karta Digital ba utilizadór '{$targetUser?->name}' ho kargu '{$request->role_type}'.",
            'permission',
            $perm->id
        );

        return redirect()->route('karta_digital.konfigurasaun.index', ['tab' => 'permissions'])
            ->with('success', "Autorizasaun Karta Digital ba {$targetUser?->name} salva ho susesu.");
    }

    public function revokePermission($id)
    {
        if (!auth()->user()->isSuperAdmin()) abort(403);

        $perm = CorrespondenceUserPermission::findOrFail($id);
        $userId = $perm->user_id;
        $userName = $perm->user?->name;
        $perm->delete();

        MenuAuthorization::where('user_id', $userId)
            ->where('menu_key', MenuAuthorization::MENU_KARTA_DIGITAL)
            ->update([
                'status'      => MenuAuthorization::STATUS_REJECTED,
                'is_active'   => false,
                'approved_by' => auth()->id(),
                'rejected_at' => now(),
            ]);

        CorrespondenceAuditLog::log(
            'permission_change',
            "Super Admin revoga (hasai) autorizasaun Karta Digital husi utilizadór '{$userName}'.",
            'permission',
            $id
        );

        return redirect()->back()->with('warning', "Autorizasaun Karta Digital ba {$userName} revoga ona. Menu sei subar.");
    }

    public function storeInstitution(Request $request)
    {
        if (!auth()->user()->isSuperAdmin()) abort(403);

        $validated = $request->validate([
            'type' => 'required|in:ministry,embassy,other',
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'leader_title' => 'nullable|string|max:100',
            'leader_name' => 'nullable|string|max:200',
            'country' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'email' => 'nullable|email|max:150',
            'phone' => 'nullable|string|max:100',
            'status' => 'required|in:Ativu,Inativu',
        ]);

        $inst = CorrespondenceExternalInstitution::create(array_merge($validated, [
            'created_by' => auth()->id(),
        ]));

        CorrespondenceAuditLog::log(
            'create_institution',
            "Super Admin aumenta instituisaun esterna foun '{$inst->name}' ({$inst->type}).",
            'institution',
            $inst->id
        );

        return redirect()->route('karta_digital.konfigurasaun.index', ['tab' => 'institutions'])
            ->with('success', "Instituisaun esterna '{$inst->name}' rejista ho susesu.");
    }

    public function updateInstitution(Request $request, $id)
    {
        if (!auth()->user()->isSuperAdmin()) abort(403);

        $inst = CorrespondenceExternalInstitution::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'leader_title' => 'nullable|string|max:100',
            'leader_name' => 'nullable|string|max:200',
            'country' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'email' => 'nullable|email|max:150',
            'phone' => 'nullable|string|max:100',
            'status' => 'required|in:Ativu,Inativu',
        ]);

        $inst->update(array_merge($validated, ['updated_by' => auth()->id()]));

        CorrespondenceAuditLog::log(
            'update_institution',
            "Super Admin atualiza dadus instituisaun esterna '{$inst->name}'.",
            'institution',
            $inst->id
        );

        return redirect()->route('karta_digital.konfigurasaun.index', ['tab' => 'institutions'])
            ->with('success', "Dadus instituisaun esterna '{$inst->name}' atualiza ho susesu.");
    }

    public function downloadAttachment($id)
    {
        $attachment = CorrespondenceAttachment::findOrFail($id);

        if (!Storage::exists($attachment->file_path)) {
            abort(404, 'Dokumentu fiziku la hetan iha storage.');
        }

        CorrespondenceAuditLog::log(
            'download',
            "Utilizador " . auth()->user()->name . " halo download dokumentu anexu '{$attachment->original_name}'.",
            $attachment->correspondence_type,
            $attachment->correspondence_id
        );

        return Storage::download($attachment->file_path, $attachment->original_name);
    }

    public function previewAttachment($id)
    {
        $attachment = CorrespondenceAttachment::findOrFail($id);

        if (!Storage::exists($attachment->file_path)) {
            abort(404, 'Dokumentu fiziku la hetan iha storage.');
        }

        $mimeType = Storage::mimeType($attachment->file_path);

        return response()->file(Storage::path($attachment->file_path), [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $attachment->original_name . '"'
        ]);
    }
}
