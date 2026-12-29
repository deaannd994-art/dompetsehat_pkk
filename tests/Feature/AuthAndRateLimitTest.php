<?php

namespace Tests\Feature;

use App\Models\PkkGroup;
use App\Models\User;
use App\Services\PhoneNormalizerService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndRateLimitTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_phone_normalizer_unifies_indonesian_formats(): void
    {
        $normalizer = new PhoneNormalizerService;

        $this->assertSame('6281234567890', $normalizer->normalize('0812-3456-7890'));
        $this->assertSame('6281234567890', $normalizer->normalize('+6281234567890'));
        $this->assertSame('6281234567890', $normalizer->normalize('6281234567890'));
        $this->assertSame('0812-3456-7890', $normalizer->formatDisplay('6281234567890'));
    }

    public function test_register_requires_agree_checkbox(): void
    {
        $group = PkkGroup::firstOrFail();

        $res = $this->post(route('register.store'), [
            'name' => 'Bu Aminah',
            'phone' => '0813-9999-0001',
            'pkk_group_id' => $group->id,
            'pin' => '4567',
            // agree omitted
        ]);

        $res->assertSessionHasErrors('agree');
        $this->assertGuest();
    }

    public function test_register_creates_hashed_pin_and_logs_in(): void
    {
        $group = PkkGroup::firstOrFail();

        $res = $this->post(route('register.store'), [
            'name' => 'Bu Aminah',
            'phone' => '+6281399990002',
            'pkk_group_id' => $group->id,
            'pin' => '4567',
            'agree' => '1',
        ]);

        $res->assertRedirect(route('home'));
        $this->assertAuthenticated();

        $user = User::where('phone', '6281399990002')->firstOrFail();
        $this->assertSame('Bu Aminah', $user->name);
        $this->assertTrue(Hash::check('4567', $user->pin));
        $this->assertNotSame('4567', $user->pin);
    }

    public function test_login_succeeds_and_fails_with_wrong_pin(): void
    {
        $bad = $this->post(route('login.store'), [
            'phone' => '0812-3456-7890',
            'pin' => '9999',
        ]);
        $bad->assertSessionHasErrors('phone');
        $this->assertGuest();

        $ok = $this->post(route('login.store'), [
            'phone' => '+6281234567890',
            'pin' => '1234',
        ]);
        $ok->assertRedirect(route('home'));
        $this->assertAuthenticated();
    }

    public function test_login_is_rate_limited_after_five_attempts(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), [
                'phone' => '0819-0000-1111',
                'pin' => '0000',
            ]);
        }

        $blocked = $this->post(route('login.store'), [
            'phone' => '0819-0000-1111',
            'pin' => '0000',
        ]);

        $blocked->assertStatus(429);
    }

    public function test_guest_mode_and_logout_flow(): void
    {
        $guest = $this->post(route('guest.enter'));
        $guest->assertRedirect(route('home'));
        $this->assertTrue(session('guest_mode'));

        $this->post(route('login.store'), [
            'phone' => '0812-3456-7890',
            'pin' => '1234',
        ])->assertRedirect(route('home'));

        $logout = $this->post(route('logout'));
        $logout->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
