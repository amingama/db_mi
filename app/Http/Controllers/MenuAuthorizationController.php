<?php

namespace App\Http\Controllers;

use App\Models\MenuAuthorization;
use App\Models\User;
use Illuminate\Http\Request;

class MenuAuthorizationController extends Controller
{
    /**
     * Record a pending access request when an Admin or User clicks a locked menu.
     */
    public function requestAccess(Request $request)
    {
        $request->validate([
            'menu_key' => 'required|in:karta_digital,gps_tracking,agenda_ministru',
        ]);

        $user = $request->user();
        if (!$user || $user->isSuperAdmin()) {
            return response()->json(['authorized' => true]);
        }

        $authorized = MenuAuthorization::isAuthorized($user, $request->menu_key);
        if (!$authorized) {
            MenuAuthorization::recordAttemptIfMissing($user, $request->menu_key);
        }

        return response()->json([
            'authorized' => $authorized,
            'message'    => $authorized ? 'Autorizadu' : MenuAuthorization::UNAUTHORIZED_MESSAGE,
        ]);
    }

    /**
     * Superadmin approves and activates menu access for a user/admin.
     */
    public function approve(Request $request)
    {
        $validated = $request->validate([
            'user_id'  => 'required|exists:users,id',
            'menu_key' => 'required|in:karta_digital,gps_tracking,agenda_ministru',
        ]);

        $targetUser = User::findOrFail($validated['user_id']);
        $menuLabel = MenuAuthorization::MENUS[$validated['menu_key']]['label'] ?? $validated['menu_key'];

        MenuAuthorization::updateOrCreate(
            [
                'user_id'  => $targetUser->id,
                'menu_key' => $validated['menu_key'],
            ],
            [
                'status'      => MenuAuthorization::STATUS_APPROVED,
                'is_active'   => true,
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'rejected_at' => null,
            ]
        );

        MenuAuthorization::syncModulePermission($targetUser->id, $validated['menu_key'], true, auth()->id());
        \App\Models\SystemAuditLog::record("Aprova Autorizasaun Menu ({$menuLabel})", 'permissions', null, ['target_user_id' => $targetUser->id, 'menu_key' => $validated['menu_key']]);

        return redirect()->route('users.index')
            ->with('success', "Autorizasaun menu \"{$menuLabel}\" ba {$targetUser->name} aprovadu no ativadu ho susesu!");
    }

    /**
     * Superadmin rejects menu access for a user/admin.
     */
    public function reject(Request $request)
    {
        $validated = $request->validate([
            'user_id'  => 'required|exists:users,id',
            'menu_key' => 'required|in:karta_digital,gps_tracking,agenda_ministru',
        ]);

        $targetUser = User::findOrFail($validated['user_id']);
        $menuLabel = MenuAuthorization::MENUS[$validated['menu_key']]['label'] ?? $validated['menu_key'];

        MenuAuthorization::updateOrCreate(
            [
                'user_id'  => $targetUser->id,
                'menu_key' => $validated['menu_key'],
            ],
            [
                'status'      => MenuAuthorization::STATUS_REJECTED,
                'is_active'   => false,
                'approved_by' => auth()->id(),
                'rejected_at' => now(),
            ]
        );

        MenuAuthorization::syncModulePermission($targetUser->id, $validated['menu_key'], false, auth()->id());
        \App\Models\SystemAuditLog::record("Rejeita Autorizasaun Menu ({$menuLabel})", 'permissions', null, ['target_user_id' => $targetUser->id, 'menu_key' => $validated['menu_key']]);

        return redirect()->route('users.index')
            ->with('success', "Autorizasaun menu \"{$menuLabel}\" ba {$targetUser->name} rejeitadu no dezativadu.");
    }

    /**
     * Superadmin toggles active/inactive status for a user/admin menu permission.
     */
    public function toggleActive(Request $request)
    {
        $validated = $request->validate([
            'user_id'  => 'required|exists:users,id',
            'menu_key' => 'required|in:karta_digital,gps_tracking,agenda_ministru',
        ]);

        $targetUser = User::findOrFail($validated['user_id']);
        $menuLabel = MenuAuthorization::MENUS[$validated['menu_key']]['label'] ?? $validated['menu_key'];

        $record = MenuAuthorization::firstOrNew([
            'user_id'  => $targetUser->id,
            'menu_key' => $validated['menu_key'],
        ]);

        $newActive = !$record->is_active;

        $record->status = $newActive
            ? MenuAuthorization::STATUS_APPROVED
            : ($record->status === MenuAuthorization::STATUS_REJECTED
                ? MenuAuthorization::STATUS_REJECTED
                : MenuAuthorization::STATUS_APPROVED);
        $record->is_active = $newActive;
        $record->approved_by = auth()->id();
        if ($newActive) {
            $record->approved_at = now();
            $record->rejected_at = null;
        }
        $record->save();

        MenuAuthorization::syncModulePermission($targetUser->id, $validated['menu_key'], $newActive, auth()->id());
        \App\Models\SystemAuditLog::record("Muda Status Menu ({$menuLabel})", 'permissions', null, ['target_user_id' => $targetUser->id, 'menu_key' => $validated['menu_key'], 'is_active' => $newActive]);

        $stateLabel = $newActive ? 'ativadu' : 'dezativadu';
        return redirect()->route('users.index')
            ->with('success', "Asesu menu \"{$menuLabel}\" ba {$targetUser->name} {$stateLabel} ho susesu!");
    }
}
