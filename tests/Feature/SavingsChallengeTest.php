<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\SavingsChallengeService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SavingsChallengeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_deposit_does_not_double_count_and_completes_week_at_target(): void
    {
        $buSiti = User::where('phone', '6281234567890')->firstOrFail();
        $service = app(SavingsChallengeService::class);

        $before = $service->summary($buSiti, 20);
        $this->assertSame(8450000, $before['community']['total']);
        $this->assertSame(50000, $before['saved_current_week']);
        $this->assertSame(5, $before['active_display_week']);

        $res = $this->actingAs($buSiti)->postJson(route('savings.deposit'), [
            'amount' => 50000,
            'week_number' => 5,
        ]);

        $res->assertOk()
            ->assertJsonPath('week_completed', true)
            ->assertJsonPath('savings.community.total', 8500000);

        $this->assertDatabaseHas('saving_weeks', [
            'user_id' => $buSiti->id,
            'week_number' => 5,
            'is_completed' => true,
        ]);
    }

    public function test_rejects_negative_or_invalid_deposit_with_422(): void
    {
        $buSiti = User::where('phone', '6281234567890')->firstOrFail();

        $this->actingAs($buSiti)
            ->postJson(route('savings.deposit'), ['amount' => -5000, 'week_number' => 5])
            ->assertStatus(422)
            ->assertJsonValidationErrors('amount');

        $this->actingAs($buSiti)
            ->postJson(route('savings.deposit'), ['amount' => 0, 'week_number' => 5])
            ->assertStatus(422)
            ->assertJsonValidationErrors('amount');

        $this->actingAs($buSiti)
            ->postJson(route('savings.deposit'), ['amount' => 'abc', 'week_number' => 5])
            ->assertStatus(422)
            ->assertJsonValidationErrors('amount');
    }

    public function test_toggle_week_preserves_deposit_records(): void
    {
        $buSiti = User::where('phone', '6281234567890')->firstOrFail();
        $service = app(SavingsChallengeService::class);

        $this->actingAs($buSiti)
            ->patchJson(route('savings.week.toggle', ['week' => 4]))
            ->assertOk()
            ->assertJsonPath('is_completed', false);

        // Total community remains unchanged because real deposit history is preserved
        $after = $service->summary($buSiti, 20);
        $this->assertSame(8450000, $after['community']['total']);
    }

    public function test_share_wa_unlocks_duta_literasi_badge(): void
    {
        $buSiti = User::where('phone', '6281234567890')->firstOrFail();
        $this->assertNull($buSiti->shared_wa_at);

        $res = $this->actingAs($buSiti)->postJson(route('savings.share-wa'));

        $res->assertOk()
            ->assertJsonPath('newly_unlocked', true)
            ->assertJsonPath('savings.shared_to_wa', true)
            ->assertJsonPath('savings.unlocked_count', 4);

        $buSiti->refresh();
        $this->assertNotNull($buSiti->shared_wa_at);
    }
}
