<?php

namespace App\Providers;

use App\Models\DailyTip;
use App\Models\PkkAnnouncement;
use App\Models\PkkGroup;
use App\Services\PhoneNormalizerService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('login', function (Request $request) {
            $normalizer = app(PhoneNormalizerService::class);
            $rawPhone = (string) $request->input('phone', '');
            $phoneKey = $normalizer->tryNormalize($rawPhone) ?? preg_replace('/\D+/', '', $rawPhone) ?: 'unknown';

            return Limit::perMinute(5)
                ->by($phoneKey.'|'.$request->ip())
                ->response(function (Request $request, array $headers) {
                    $message = 'Terlalu banyak percobaan masuk yang salah. Demi keamanan, silakan tunggu 1 menit lalu coba lagi ya, Bu.';

                    if ($request->expectsJson()) {
                        return response()->json(['message' => $message], 429, $headers);
                    }

                    return back()
                        ->withInput($request->only('phone'))
                        ->withErrors(['phone' => $message])
                        ->setStatusCode(429);
                });
        });

        // Shared dynamic navigation & shell context (zero hardcoded names/groups)
        View::composer([
            'layouts.app',
            'home',
            'financial-check',
            'loan-simulation',
            'savings',
            'design-system',
            'admin.*',
        ], function ($view): void {
            $user = Auth::user();
            $isGuest = $user === null;

            $groupName = 'Mode Tamu';
            $groupActiveMembers = 0;
            $announcements = collect();

            if (Schema::hasTable('pkk_groups')) {
                if ($user && $user->pkk_group_id) {
                    $user->loadMissing('pkkGroup');
                    if ($user->pkkGroup) {
                        $groupName = $user->pkkGroup->name;
                        $groupActiveMembers = $user->pkkGroup->activeMemberCount();
                    }
                } else {
                    $groupName = 'Mode Tamu';
                    $firstGroup = PkkGroup::query()->where('is_active', true)->orderBy('id')->first();
                    $groupActiveMembers = $firstGroup ? $firstGroup->activeMemberCount() : 0;
                }
            }

            if (Schema::hasTable('pkk_announcements')) {
                $announcements = PkkAnnouncement::query()
                    ->where('is_active', true)
                    ->where(function ($q) use ($user) {
                        $q->whereNull('pkk_group_id');
                        if ($user && $user->pkk_group_id) {
                            $q->orWhere('pkk_group_id', $user->pkk_group_id);
                        }
                    })
                    ->orderByDesc('event_date')
                    ->orderByDesc('id')
                    ->limit(5)
                    ->get();
            }

            $displayName = $user ? $user->name : 'Ibu';
            $greetingName = $user ? $user->name : 'Ibu';
            $initials = $user ? $user->initials : 'MT';

            $view->with('shell', [
                'is_guest' => $isGuest,
                'is_admin' => $user?->isAdmin() ?? false,
                'display_name' => $displayName,
                'greeting_name' => $greetingName,
                'initials' => $initials,
                'group_name' => $groupName,
                'group_active_members' => $groupActiveMembers,
                'announcements' => $announcements,
                'show_proto_toolbar' => (bool) config('dompetsehat.show_proto_toolbar', true),
                'ojk' => config('dompetsehat.ojk'),
            ]);
        });

        View::composer('components.modals-global', function ($view): void {
            if (Schema::hasTable('daily_tips')) {
                $view->with('globalTipsCount', DailyTip::where('is_active', true)->count());
            }
        });
    }
}
