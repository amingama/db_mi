<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Funcionario;
use App\Models\DiresaunGeral;
use App\Models\DiresaunNacional;
use App\Models\MenuAuthorization;
use App\Models\SystemAuditLog;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->get();
        $funcionarios = Funcionario::orderBy('naran_kompletu')->get(['numero_id', 'naran_kompletu']);
        $managedMenus = MenuAuthorization::MENUS;
        $menuAuthorizations = MenuAuthorization::with('approver')
            ->get()
            ->groupBy('user_id')
            ->map(fn($rows) => $rows->keyBy('menu_key'));

        $cascadeData = $this->getDiresaunCascadeData();

        return view('users.index', array_merge(
            compact('users', 'funcionarios', 'managedMenus', 'menuAuthorizations'),
            $cascadeData
        ));
    }

    /**
     * Build Diresaun Jerál -> Diresaun Nasionál cascade data for Admin (DNRH) role fields.
     */
    private function getDiresaunCascadeData(): array
    {
        $diresoensGerais = DiresaunGeral::where('status', 'Ativu')
            ->orderBy('naran', 'asc')
            ->get(['id', 'codigo', 'naran']);

        $diresoensNacionais = DiresaunNacional::with('diresaunGeral:id,naran')
            ->where('status', 'Ativu')
            ->orderBy('naran', 'asc')
            ->get(['id', 'diresaun_geral_id', 'codigo', 'naran']);

        $orgTree = [];
        $dnToDg = [];

        foreach ($diresoensGerais as $dg) {
            $orgTree[$dg->naran] = [];
        }

        foreach ($diresoensNacionais as $dn) {
            $dgName = $dn->diresaunGeral ? $dn->diresaunGeral->naran : 'Diretu ba Ministériu / Gabinete';
            if (!isset($orgTree[$dgName])) {
                $orgTree[$dgName] = [];
            }
            $orgTree[$dgName][] = $dn->naran;
            $dnToDg[$dn->naran] = $dgName;
        }

        return compact('diresoensGerais', 'diresoensNacionais', 'orgTree', 'dnToDg');
    }

    /**
     * Retain Diresaun Jerál & Diresaun Nasionál only when role is 'admin'.
     */
    private function normalizeAdminDiresaun(array $validated): array
    {
        if (($validated['role'] ?? '') !== 'admin') {
            $validated['diresaun_geral'] = null;
            $validated['diresaun_nacional'] = null;
            return $validated;
        }

        $dg = trim((string) ($validated['diresaun_geral'] ?? ''));
        $dn = trim((string) ($validated['diresaun_nacional'] ?? ''));

        $validated['diresaun_geral'] = $dg !== '' ? $dg : null;
        $validated['diresaun_nacional'] = $dn !== '' ? $dn : null;

        return $validated;
    }

    private function strongPasswordRule(): Password
    {
        $minLen = 12;
        try {
            $minLen = max(12, (int) SystemSetting::get('password_min_length', 12));
        } catch (\Throwable $e) {
            $minLen = 12;
        }
        return Password::min($minLen)->mixedCase()->numbers()->symbols();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', 'string', $this->strongPasswordRule()],
            'role' => 'required|in:superadmin,admin,user',
            'employee_id' => 'nullable|string',
            'diresaun_geral' => 'nullable|string|max:255',
            'diresaun_nacional' => 'nullable|string|max:255',
            'status' => 'required|in:Ativu,Inativu',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'username.unique' => "Naran utilizador ne'e iha ona utilizador seluk.",
            'email.unique' => "Email ne'e rejistadu ona iha sistema.",
            'password.min' => 'Password tenke iha pelomenus karáter 12 (letra boot, ki\'ik, númeru no símbolu).',
            'avatar.image' => 'Dokumentu tenke foto/imajen.',
            'avatar.max' => 'Medida foto labele liu 3MB.',
        ]);

        $validated = $this->normalizeAdminDiresaun($validated);
        $validated['password'] = Hash::make($validated['password']);

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $dir = public_path('uploads/avatars');
            if (!file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = 'avatar_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $validated['avatar'] = 'uploads/avatars/' . $filename;
        }

        $created = User::create($validated);
        SystemAuditLog::record('Kria Utilizador Foun', 'users', null, [
            'user_id' => $created->id,
            'username' => $created->username,
            'role' => $created->role,
            'diresaun_geral' => $created->diresaun_geral,
            'diresaun_nacional' => $created->diresaun_nacional,
            'status' => $created->status,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Utilizador foun (' . $validated['name'] . ') kria ho susessu!');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $oldRole = $user->role;
        $oldStatus = $user->status;

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username,' . $user->id,
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => ['nullable', 'string', $this->strongPasswordRule()],
            'role' => 'required|in:superadmin,admin,user',
            'employee_id' => 'nullable|string',
            'diresaun_geral' => 'nullable|string|max:255',
            'diresaun_nacional' => 'nullable|string|max:255',
            'status' => 'required|in:Ativu,Inativu',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'avatar.image' => 'Dokumentu tenke foto/imajen.',
            'avatar.max' => 'Medida foto labele liu 3MB.',
        ]);

        $validated = $this->normalizeAdminDiresaun($validated);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $dir = public_path('uploads/avatars');
            if (!file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = 'avatar_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $validated['avatar'] = 'uploads/avatars/' . $filename;
        }

        $user->update($validated);
        SystemAuditLog::record('Atualiza Utilizador', 'users', ['role' => $oldRole, 'status' => $oldStatus], [
            'user_id' => $user->id,
            'role' => $user->role,
            'diresaun_geral' => $user->diresaun_geral,
            'diresaun_nacional' => $user->diresaun_nacional,
            'status' => $user->status,
            'password_changed' => !empty($request->password),
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Dadus utilizador (' . $user->name . ') atualizadu ho susessu!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Ita-boot la bele apaga ita-boot nia konta rasik.');
        }

        $name = $user->name;
        $userId = $user->id;
        $user->delete();
        SystemAuditLog::record('Apaga Utilizador', 'users', ['user_id' => $userId, 'name' => $name], null);

        return redirect()->route('users.index')
            ->with('success', 'Utilizador (' . $name . ') apaga tiha ona.');
    }

    // Show password edit form for current user
    public function editPassword()
    {
        return view('users.edit-password');
    }

    // Update password & profile photo for current user
    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $rules = [
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ];

        if ($request->filled('password') || $request->filled('current_password')) {
            $rules['current_password'] = ['required', 'current_password'];
            $rules['password'] = ['required', 'confirmed', $this->strongPasswordRule()];
        }

        $validated = $request->validate($rules, [
            'current_password.current_password' => 'Password atual la loos.',
            'password.confirmed' => 'Konfirmasaun password foun la hanesan.',
            'avatar.image' => 'Dokumentu tenke foto/imajen.',
            'avatar.max' => 'Foto nia medida labele liu 3MB.',
        ]);

        $updatedThings = [];

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $dir = public_path('uploads/avatars');
            if (!file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = 'avatar_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $user->avatar = 'uploads/avatars/' . $filename;
            $updatedThings[] = 'foto perfil';
        }

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
            $updatedThings[] = 'password';
            SystemAuditLog::record('Troka Password Rasik', 'auth', null, ['user_id' => $user->id]);
        }

        $user->save();

        $msg = count($updatedThings) > 0
            ? 'Atualizadu ho susessu: ' . implode(' no ', $updatedThings) . '!'
            : 'Dadus konta atualizadu ho susessu!';

        return back()->with('status', $msg);
    }

    /**
     * Toggle Two-Factor Authentication (2FA/MFA) for self or (as Superadmin) another user.
     */
    public function toggleTwoFactor(Request $request, $id = null)
    {
        $actor = $request->user();
        $target = $id ? User::findOrFail($id) : $actor;

        if ($target->id !== $actor->id && !$actor->isSuperAdmin()) {
            abort(403, 'Aksesu la autorizadu.');
        }

        $target->two_factor_enabled = !$target->two_factor_enabled;
        $target->two_factor_method = $target->two_factor_enabled ? 'email_otp' : null;
        if (!$target->two_factor_enabled) {
            $target->two_factor_otp_code = null;
            $target->two_factor_otp_expires_at = null;
        }
        $target->save();

        SystemAuditLog::record(
            $target->two_factor_enabled ? 'Ativa 2FA/MFA' : 'Dezativa 2FA/MFA',
            'auth',
            null,
            ['target_user_id' => $target->id, 'two_factor_enabled' => $target->two_factor_enabled]
        );

        return back()->with('status', 'Autentikasaun 2FA ba ' . $target->name . ' ' . ($target->two_factor_enabled ? 'ativadu' : 'dezativadu') . ' ona.');
    }
}
