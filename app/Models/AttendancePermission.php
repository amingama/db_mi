<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendancePermission extends Model
{
    use HasFactory;

    protected $table = 'attendance_permissions';

    protected $guarded = ['id'];

    protected $casts = [
        'can_view_menu' => 'boolean',
        'can_clock' => 'boolean',
        'can_manage_settings' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function authorizer()
    {
        return $this->belongsTo(User::class, 'authorized_by');
    }

    /**
     * Check if a user is authorized to access attendance.
     * Superadmin always authorized.
     */
    public static function isUserAuthorized(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        // Superadmin and Admin always have access
        if ($user->isSuperAdmin() || $user->isAdmin()) {
            return true;
        }

        // If Superadmin explicitly configured a user-level permission, honor its active/menu flags
        $userPerm = self::where('user_id', $user->id)->first();
        if ($userPerm) {
            return (bool) ($userPerm->is_active && $userPerm->can_view_menu);
        }

        // If Superadmin explicitly configured a department-level permission, honor its active/menu flags
        $funcionario = $user->getFuncionarioRecord();
        if ($funcionario && !empty($funcionario->departamento)) {
            $deptPerm = self::whereNull('user_id')
                ->where('departamento_name', $funcionario->departamento)
                ->first();

            if ($deptPerm) {
                return (bool) ($deptPerm->is_active && $deptPerm->can_view_menu);
            }
        }

        // Default: active authenticated Users can view and access their personal Absénsia Digital menu
        return $user->status === 'Ativu';
    }
}
