<?php

namespace App\Models\Agenda;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class MinisterAgendaPermission extends Model
{
    protected $table = 'minister_agenda_permissions';

    protected $fillable = [
        'user_id',
        'can_manage',
        'can_view_confidential',
        'can_view_draft',
    ];

    protected $casts = [
        'can_manage' => 'boolean',
        'can_view_confidential' => 'boolean',
        'can_view_draft' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Check if user has permission to manage (create, edit, publish) agendas.
     */
    public static function canUserManage($user): bool
    {
        if (!$user) return false;
        if ($user->isSuperAdmin() || $user->isAdmin()) return true;

        $perm = self::where('user_id', $user->id)->first();
        return $perm ? $perm->can_manage : false;
    }

    /**
     * Check if user can view confidential cabinet agendas.
     */
    public static function canUserViewConfidential($user): bool
    {
        if (!$user) return false;
        if ($user->isSuperAdmin()) return true;

        $perm = self::where('user_id', $user->id)->first();
        return $perm ? $perm->can_view_confidential : false;
    }
}
