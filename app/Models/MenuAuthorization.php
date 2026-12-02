<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuAuthorization extends Model
{
    use HasFactory;

    protected $table = 'menu_authorizations';

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    public const MENU_KARTA_DIGITAL = 'karta_digital';
    public const MENU_GPS_TRACKING = 'gps_tracking';
    public const MENU_AGENDA_MINISTRU = 'agenda_ministru';

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public const UNAUTHORIZED_MESSAGE = 'Persija Hetan Autorizasaun Husi Administrator Hodi Bele iha Konhesementu bá asesu, Obrigado';

    public const MENUS = [
        self::MENU_KARTA_DIGITAL => [
            'label' => 'Karta Digital',
            'icon'  => 'bi-envelope-paper-fill',
        ],
        self::MENU_GPS_TRACKING => [
            'label' => 'GPS Tracking',
            'icon'  => 'bi-geo-alt-fill',
        ],
        self::MENU_AGENDA_MINISTRU => [
            'label' => 'Agenda Ministru',
            'icon'  => 'bi-calendar-check-fill',
        ],
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Check whether a user is authorized to access a restricted menu.
     * Superadmin always has full access. Admin & User require explicit approval + active flag.
     */
    public static function isAuthorized(?User $user, string $menuKey): bool
    {
        if (!$user) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        return self::where('user_id', $user->id)
            ->where('menu_key', $menuKey)
            ->where('status', self::STATUS_APPROVED)
            ->where('is_active', true)
            ->exists();
    }

    /**
     * Record a pending access request in MySQL when an unauthorized user tries to access a menu.
     */
    public static function recordAttemptIfMissing(User $user, string $menuKey): ?self
    {
        if ($user->isSuperAdmin() || !array_key_exists($menuKey, self::MENUS)) {
            return null;
        }

        return self::firstOrCreate(
            [
                'user_id'  => $user->id,
                'menu_key' => $menuKey,
            ],
            [
                'status'    => self::STATUS_PENDING,
                'is_active' => false,
            ]
        );
    }

    /**
     * Sync legacy module permission tables when Superadmin updates menu authorization.
     */
    public static function syncModulePermission(int $userId, string $menuKey, bool $allow, int $actorId): void
    {
        if ($menuKey === self::MENU_KARTA_DIGITAL) {
            $existing = CorrespondenceUserPermission::where('user_id', $userId)->first();
            if ($allow) {
                if ($existing) {
                    $existing->update([
                        'is_active'     => true,
                        'can_view_menu' => true,
                        'authorized_by' => $actorId,
                    ]);
                } else {
                    $targetUser = User::find($userId);
                    CorrespondenceUserPermission::create([
                        'user_id'             => $userId,
                        'role_type'           => ($targetUser && $targetUser->isAdmin()) ? 'admin_dn' : 'staff',
                        'can_view_menu'       => true,
                        'view_correspondence' => true,
                        'is_active'           => true,
                        'authorized_by'       => $actorId,
                        'notes'               => 'Autorizadu husi Sentru Kontrolu Menu',
                    ]);
                }
            } elseif ($existing) {
                $existing->update([
                    'is_active'     => false,
                    'can_view_menu' => false,
                    'authorized_by' => $actorId,
                ]);
            }
        }
    }
}
