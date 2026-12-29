<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PkkGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PkkGroupController extends Controller
{
    public function index(): View
    {
        $groups = PkkGroup::query()
            ->withCount('users')
            ->withSum('savingDeposits as deposits_sum_amount', 'amount')
            ->withCount(['savingDeposits as active_depositors_count' => fn ($q) => $q->select(DB::raw('COUNT(DISTINCT user_id)'))])
            ->orderBy('id')
            ->get();

        return view('admin.groups', compact('groups'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'target_amount' => ['required', 'integer', 'min:100000'],
            'seed_amount' => ['nullable', 'integer', 'min:0'],
            'seed_active_members' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = Str::slug($validated['name']);
        $baseSlug = $slug;
        $counter = 1;
        while (PkkGroup::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter++;
        }

        PkkGroup::create([
            'name' => trim($validated['name']),
            'slug' => $slug,
            'target_amount' => (int) $validated['target_amount'],
            'seed_amount' => (int) ($validated['seed_amount'] ?? 0),
            'seed_active_members' => (int) ($validated['seed_active_members'] ?? 0),
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ]);

        return back()->with('toast', '✅ Kelompok PKK berhasil ditambahkan.');
    }

    public function update(Request $request, PkkGroup $group): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'target_amount' => ['required', 'integer', 'min:100000'],
            'seed_amount' => ['nullable', 'integer', 'min:0'],
            'seed_active_members' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $group->update([
            'name' => trim($validated['name']),
            'target_amount' => (int) $validated['target_amount'],
            'seed_amount' => (int) ($validated['seed_amount'] ?? 0),
            'seed_active_members' => (int) ($validated['seed_active_members'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('toast', '✅ Kelompok PKK berhasil diperbarui.');
    }

    public function destroy(PkkGroup $group): RedirectResponse
    {
        if ($group->users()->exists()) {
            return back()->withErrors(['group' => 'Kelompok masih memiliki anggota terdaftar dan tidak dapat dihapus.']);
        }

        $group->delete();

        return back()->with('toast', '🗑️ Kelompok PKK berhasil dihapus.');
    }
}
