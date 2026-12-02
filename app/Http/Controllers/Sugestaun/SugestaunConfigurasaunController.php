<?php

namespace App\Http\Controllers\Sugestaun;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sugestaun\SuggestionCategory;
use Illuminate\Support\Str;

class SugestaunConfigurasaunController extends Controller
{
    public function index()
    {
        $categories = SuggestionCategory::orderBy('order_index', 'asc')->get();
        return view('sugestaun.configurasaun', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'badge_color' => 'required|string|max:30',
            'icon' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:500',
        ]);

        $code = Str::slug($request->name, '_');
        if (SuggestionCategory::where('code', $code)->exists()) {
            $code .= '_' . time();
        }

        SuggestionCategory::create([
            'code' => $code,
            'name' => $request->name,
            'badge_color' => $request->badge_color,
            'icon' => $request->icon ?: 'bi-chat-left-text',
            'description' => $request->description,
            'is_active' => true,
            'order_index' => SuggestionCategory::max('order_index') + 1,
        ]);

        return back()->with('success', 'Kategoria foun rejistada ho susesu!');
    }

    public function toggleCategory($id)
    {
        $category = SuggestionCategory::findOrFail($id);
        $category->update(['is_active' => !$category->is_active]);

        return back()->with('success', 'Status kategoria atualizadu ho susesu!');
    }
}
