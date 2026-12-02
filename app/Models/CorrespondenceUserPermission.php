<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CorrespondenceUserPermission extends Model
{
    use HasFactory;

    protected $table = 'correspondence_user_permissions';

    protected $guarded = ['id'];

    protected $casts = [
        'can_view_menu' => 'boolean',
        'view_correspondence' => 'boolean',
        'create_incoming' => 'boolean',
        'create_outgoing' => 'boolean',
        'edit_correspondence' => 'boolean',
        'approve_outgoing' => 'boolean',
        'distribute_incoming' => 'boolean',
        'archive_correspondence' => 'boolean',
        'manage_folders' => 'boolean',
        'view_reports' => 'boolean',
        'manage_permissions' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function authorizer()
    {
        return $this->belongsTo(User::class, 'authorized_by');
    }

    public function diresaunGeral()
    {
        return $this->belongsTo(DiresaunGeral::class, 'diresaun_geral_id');
    }

    public function diresaunNacional()
    {
        return $this->belongsTo(DiresaunNacional::class, 'diresaun_nacional_id');
    }

    public function departamento()
    {
        return $this->belongsTo(Departamento::class, 'departamento_id');
    }

    public function seccao()
    {
        return $this->belongsTo(Seccao::class, 'seccao_id');
    }

    /**
     * Determine if a user is authorized to see the Karta Digital menu in the sidebar.
     * Super Admin always has full access.
     */
    public static function isUserAuthorized(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        // Superadmin always has full access
        if ($user->isSuperAdmin()) {
            return true;
        }

        return MenuAuthorization::isAuthorized($user, MenuAuthorization::MENU_KARTA_DIGITAL);
    }

    /**
     * Check if user has a specific granular permission flag.
     */
    public static function userCan(?User $user, string $permission): bool
    {
        if (!$user) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        $perm = self::where('user_id', $user->id)
            ->where('is_active', true)
            ->first();

        if (!$perm) {
            return false;
        }

        return (bool) ($perm->{$permission} ?? false);
    }

    /**
     * Check if user can access a specific organic unit.
     */
    public static function canAccessUnit(?User $user, $dgId = null, $dnId = null, $depId = null, $secId = null): bool
    {
        if (!$user) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        $perms = self::where('user_id', $user->id)
            ->where('is_active', true)
            ->get();

        if ($perms->isEmpty()) {
            return false;
        }

        foreach ($perms as $p) {
            if ($p->role_type === 'superadmin') {
                return true;
            }

            // DG level admin can access everything within their DG
            if ($p->diresaun_geral_id && $dgId && (int)$p->diresaun_geral_id === (int)$dgId) {
                return true;
            }

            // DN level admin can access everything within their DN
            if ($p->diresaun_nacional_id && $dnId && (int)$p->diresaun_nacional_id === (int)$dnId) {
                return true;
            }

            // Dept level admin
            if ($p->departamento_id && $depId && (int)$p->departamento_id === (int)$depId) {
                return true;
            }

            // Secção level admin
            if ($p->seccao_id && $secId && (int)$p->seccao_id === (int)$secId) {
                return true;
            }

            // If no specific unit restriction set on permission record, user has broad access
            if (!$p->diresaun_geral_id && !$p->diresaun_nacional_id && !$p->departamento_id && !$p->seccao_id) {
                return true;
            }
        }

        return false;
    }
}
