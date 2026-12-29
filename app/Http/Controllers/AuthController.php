<?php

namespace App\Http\Controllers;

use App\Models\PkkGroup;
use App\Models\User;
use App\Services\PhoneNormalizerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use InvalidArgumentException;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request, PhoneNormalizerService $normalizer): RedirectResponse
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
            'pin' => ['required', 'digits:4'],
        ], [
            'phone.required' => 'Nomor WhatsApp wajib diisi ya, Bu.',
            'pin.required' => 'PIN 4 angka wajib diisi.',
            'pin.digits' => 'PIN harus berupa tepat 4 angka.',
        ]);

        try {
            $canonicalPhone = $normalizer->normalize($validated['phone']);
        } catch (InvalidArgumentException $e) {
            return back()
                ->withInput($request->only('phone'))
                ->withErrors(['phone' => $e->getMessage()]);
        }

        $user = User::query()->where('phone', $canonicalPhone)->first();

        if (! $user || ! Hash::check($validated['pin'], $user->pin)) {
            return back()
                ->withInput($request->only('phone'))
                ->withErrors(['phone' => 'Nomor WhatsApp atau PIN 4 angka belum sesuai. Silakan coba lagi ya, Bu.']);
        }

        $request->session()->forget(['guest_mode', 'guest_health', 'guest_simulation', 'guest_savings']);
        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect()->intended(route('home'))
            ->with('toast', "👋 Assalamu'alaikum, selamat datang kembali {$user->name}!");
    }

    public function showRegister(): View
    {
        $groups = PkkGroup::query()->where('is_active', true)->orderBy('id')->get();

        return view('auth.register', compact('groups'));
    }

    public function register(Request $request, PhoneNormalizerService $normalizer): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'phone' => ['required', 'string', 'max:30'],
            'pkk_group_id' => ['required', 'exists:pkk_groups,id'],
            'pin' => ['required', 'digits:4'],
            'agree' => ['accepted'],
        ], [
            'name.required' => 'Nama panggilan wajib diisi ya, Bu.',
            'name.min' => 'Nama panggilan minimal 2 huruf.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'pkk_group_id.required' => 'Pilih kelompok PKK / RT terlebih dahulu.',
            'pkk_group_id.exists' => 'Kelompok PKK yang dipilih tidak ditemukan.',
            'pin.required' => 'PIN 4 angka wajib dibuat.',
            'pin.digits' => 'PIN harus tepat 4 angka (0–9).',
            'agree.accepted' => 'Silakan centang persetujuan terlebih dahulu ya, Bu.',
        ]);

        try {
            $canonicalPhone = $normalizer->normalize($validated['phone']);
        } catch (InvalidArgumentException $e) {
            return back()
                ->withInput($request->except('pin'))
                ->withErrors(['phone' => $e->getMessage()]);
        }

        if (User::query()->where('phone', $canonicalPhone)->exists()) {
            return back()
                ->withInput($request->except('pin'))
                ->withErrors(['phone' => 'Nomor WhatsApp ini sudah terdaftar. Silakan masuk di halaman Masuk ya, Bu.']);
        }

        $group = PkkGroup::query()->findOrFail($validated['pkk_group_id']);

        $user = User::create([
            'pkk_group_id' => $group->id,
            'name' => trim($validated['name']),
            'phone' => $canonicalPhone,
            'phone_display' => $normalizer->formatDisplay($canonicalPhone),
            'pin' => Hash::make($validated['pin']),
            'role' => 'member',
            'weekly_target' => (int) config('dompetsehat.savings.default_weekly_target', 100000),
            'agreed_at' => now(),
        ]);

        $request->session()->forget(['guest_mode', 'guest_health', 'guest_simulation', 'guest_savings']);
        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect()->route('home')
            ->with('toast', "🎉 Selamat bergabung di {$group->name}, {$user->name}!");
    }

    public function enterGuest(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            Auth::logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $request->session()->put([
            'guest_mode' => true,
            'guest_health' => [
                'income' => (int) config('dompetsehat.defaults.income', 4500000),
                'needs' => (int) config('dompetsehat.defaults.needs', 2700000),
                'debt' => (int) config('dompetsehat.defaults.debt', 900000),
            ],
            'guest_simulation' => [
                'amount' => (int) config('dompetsehat.defaults.sim_amount', 3000000),
                'months' => (int) config('dompetsehat.defaults.sim_months', 3),
                'loan_type' => (string) config('dompetsehat.defaults.sim_type', 'ilegal'),
            ],
            'guest_savings' => [
                'weekly_target' => (int) config('dompetsehat.savings.default_weekly_target', 100000),
                'completed_weeks' => [],
                'deposits_by_week' => [],
                'shared_to_wa' => false,
            ],
        ]);

        return redirect()->route('home')
            ->with('toast', '🌿 Masuk sebagai Mode Tamu — progres tersimpan sementara di sesi ini.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('toast', '👋 Terima kasih sudah menggunakan DompetSehat PKK.');
    }
}
