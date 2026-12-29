<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PkkAnnouncement;
use App\Models\PkkGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = PkkAnnouncement::query()
            ->with('pkkGroup')
            ->orderByDesc('event_date')
            ->orderByDesc('id')
            ->get();
        $groups = PkkGroup::query()->orderBy('id')->get();

        return view('admin.announcements', compact('announcements', 'groups'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pkk_group_id' => ['nullable', 'exists:pkk_groups,id'],
            'emoji' => ['nullable', 'string', 'max:16'],
            'title' => ['required', 'string', 'max:160'],
            'body' => ['required', 'string', 'max:1000'],
            'tone' => ['required', 'in:primary,neutral,warning'],
            'event_date' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        PkkAnnouncement::create([
            'pkk_group_id' => $validated['pkk_group_id'] ?: null,
            'emoji' => trim((string) ($validated['emoji'] ?? '🌸')) ?: '🌸',
            'title' => trim($validated['title']),
            'body' => trim($validated['body']),
            'tone' => $validated['tone'],
            'event_date' => $validated['event_date'] ?: null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('toast', '✅ Pengumuman PKK berhasil ditambahkan.');
    }

    public function update(Request $request, PkkAnnouncement $announcement): RedirectResponse
    {
        $validated = $request->validate([
            'pkk_group_id' => ['nullable', 'exists:pkk_groups,id'],
            'emoji' => ['nullable', 'string', 'max:16'],
            'title' => ['required', 'string', 'max:160'],
            'body' => ['required', 'string', 'max:1000'],
            'tone' => ['required', 'in:primary,neutral,warning'],
            'event_date' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $announcement->update([
            'pkk_group_id' => $validated['pkk_group_id'] ?: null,
            'emoji' => trim((string) ($validated['emoji'] ?? '🌸')) ?: '🌸',
            'title' => trim($validated['title']),
            'body' => trim($validated['body']),
            'tone' => $validated['tone'],
            'event_date' => $validated['event_date'] ?: null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('toast', '✅ Pengumuman PKK berhasil diperbarui.');
    }

    public function destroy(PkkAnnouncement $announcement): RedirectResponse
    {
        $announcement->delete();

        return back()->with('toast', '🗑️ Pengumuman berhasil dihapus.');
    }
}
