<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyTip;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DailyTipController extends Controller
{
    public function index(): View
    {
        $tips = DailyTip::query()->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.tips', compact('tips'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tag' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:160'],
            'body' => ['required', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DailyTip::create([
            'tag' => trim($validated['tag']),
            'title' => trim($validated['title']),
            'body' => trim($validated['body']),
            'sort_order' => (int) ($validated['sort_order'] ?? 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('toast', '✅ Tips harian berhasil ditambahkan.');
    }

    public function update(Request $request, DailyTip $tip): RedirectResponse
    {
        $validated = $request->validate([
            'tag' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:160'],
            'body' => ['required', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $tip->update([
            'tag' => trim($validated['tag']),
            'title' => trim($validated['title']),
            'body' => trim($validated['body']),
            'sort_order' => (int) ($validated['sort_order'] ?? 1),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('toast', '✅ Tips harian berhasil diperbarui.');
    }

    public function destroy(DailyTip $tip): RedirectResponse
    {
        $tip->delete();

        return back()->with('toast', '🗑️ Tips harian berhasil dihapus.');
    }
}
