<?php

namespace App\Http\Controllers\Agenda;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agenda\MinisterAgendaCategory;
use App\Models\Agenda\MinisterAgendaPermission;
use App\Models\Agenda\MinisterAgendaAuditLog;
use App\Models\User;
use Illuminate\Support\Str;

class MinisterAgendaConfigurasaunController extends Controller
{
    public function index()
    {
        $categories = MinisterAgendaCategory::orderBy('order_index', 'asc')->get();
        $permissions = MinisterAgendaPermission::with('user')->get();
        $users = User::orderBy('name', 'asc')->get();
        $auditLogs = MinisterAgendaAuditLog::with(['agenda', 'user'])->orderBy('created_at', 'desc')->take(50)->get();

        return view('agenda.configurasaun', compact('categories', 'permissions', 'users', 'auditLogs'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'color' => 'required|string|max:50',
            'icon' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:500',
        ]);

        $slug = Str::slug($request->name);
        if (MinisterAgendaCategory::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        MinisterAgendaCategory::create([
            'name' => $request->name,
            'slug' => $slug,
            'color' => $request->color,
            'icon' => $request->icon ?: 'bi-calendar-event',
            'description' => $request->description,
            'is_active' => true,
            'order_index' => MinisterAgendaCategory::max('order_index') + 1,
        ]);

        return back()->with('success', 'Kategoria foun kriadu ho susesu!');
    }

    public function toggleCategory($id)
    {
        $category = MinisterAgendaCategory::findOrFail($id);
        $category->update(['is_active' => !$category->is_active]);

        return back()->with('success', 'Status kategoria atualizadu!');
    }

    public function updatePermissions(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'can_manage' => 'nullable|boolean',
            'can_view_confidential' => 'nullable|boolean',
        ]);

        MinisterAgendaPermission::updateOrCreate(
            ['user_id' => $request->user_id],
            [
                'can_manage' => $request->boolean('can_manage'),
                'can_view_confidential' => $request->boolean('can_view_confidential'),
                'can_view_draft' => $request->boolean('can_manage'),
            ]
        );

        return back()->with('success', 'Autorizasaun utilizadór ba Agenda atualizadu ho susesu!');
    }
}
