<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OjkEntity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OjkEntityController extends Controller
{
    public function index(): View
    {
        $entities = OjkEntity::query()->orderBy('status')->orderBy('name')->get();

        return view('admin.ojk-entities', compact('entities'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'category' => ['required', 'in:cooperative,bank,legal_fintech,unverified_warning'],
            'status' => ['required', 'in:resmi,waspada,tidak_terdaftar'],
            'description' => ['required', 'string', 'max:1000'],
            'is_verified_demo' => ['nullable', 'boolean'],
        ]);

        OjkEntity::create([
            'name' => trim($validated['name']),
            'normalized_name' => Str::of($validated['name'])->lower()->trim()->replaceMatches('/\s+/', ' ')->toString(),
            'category' => $validated['category'],
            'status' => $validated['status'],
            'description' => trim($validated['description']),
            'is_verified_demo' => $request->boolean('is_verified_demo'),
        ]);

        return back()->with('toast', '✅ Referensi OJK berhasil ditambahkan.');
    }

    public function update(Request $request, OjkEntity $entity): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'category' => ['required', 'in:cooperative,bank,legal_fintech,unverified_warning'],
            'status' => ['required', 'in:resmi,waspada,tidak_terdaftar'],
            'description' => ['required', 'string', 'max:1000'],
            'is_verified_demo' => ['nullable', 'boolean'],
        ]);

        $entity->update([
            'name' => trim($validated['name']),
            'normalized_name' => Str::of($validated['name'])->lower()->trim()->replaceMatches('/\s+/', ' ')->toString(),
            'category' => $validated['category'],
            'status' => $validated['status'],
            'description' => trim($validated['description']),
            'is_verified_demo' => $request->boolean('is_verified_demo'),
        ]);

        return back()->with('toast', '✅ Referensi OJK berhasil diperbarui.');
    }

    public function destroy(OjkEntity $entity): RedirectResponse
    {
        $entity->delete();

        return back()->with('toast', '🗑️ Referensi OJK berhasil dihapus.');
    }
}
