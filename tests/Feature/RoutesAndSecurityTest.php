<?php

namespace Tests\Feature;

use App\Models\PkkGroup;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoutesAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_public_routes_return_http_200(): void
    {
        $urls = [
            '/',
            '/masuk',
            '/daftar',
            '/cek-keuangan',
            '/simulasi-pinjol',
            '/nabung-pkk',
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_prototype_routes_are_removed(): void
    {
        $this->get('/showcase')->assertNotFound();
        $this->get('/design-system')->assertNotFound();
    }

    public function test_pages_contain_no_prototype_or_specific_location_text(): void
    {
        $forbidden = [
            'Kanvas 7 Frame',
            'HP 390×844',
            '01. Masuk',
            '03. Beranda',
            'Lihat Design System',
            'Panongan',
            'Cirebon',
            'Universitas Kuningan',
        ];

        foreach (['/', '/cek-keuangan', '/simulasi-pinjol', '/nabung-pkk'] as $url) {
            $response = $this->get($url)->assertOk();
            foreach ($forbidden as $term) {
                $response->assertDontSee($term);
            }
        }
    }

    public function test_admin_routes_enforce_role_authorization(): void
    {
        $member = User::where('phone', '6281234567890')->firstOrFail();
        $admin = User::where('phone', '6281122334455')->firstOrFail();

        $this->get('/admin')->assertRedirect(route('login'));
        $this->actingAs($member)->get('/admin')->assertStatus(403);
        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_ojk_check_handles_xss_and_does_not_pass_koperasi_ilegal(): void
    {
        $xss = $this->getJson('/api/ojk-check?q='.urlencode('<script>alert(1)</script>'));
        $xss->assertOk();
        $this->assertStringNotContainsString('<script>', $xss->getContent());

        $fakeCoop = $this->getJson('/api/ojk-check?q='.urlencode('koperasi ilegal'));
        $fakeCoop->assertOk()
            ->assertJsonPath('status', 'tidak_terdaftar');

        $official = $this->getJson('/api/ojk-check?q='.urlencode('Koperasi PKK'));
        $official->assertOk()
            ->assertJsonPath('status', 'resmi');
    }

    public function test_no_hardcoded_bu_siti_leaks_to_new_user(): void
    {
        $otherGroup = PkkGroup::where('slug', 'pkk-mawar-rt-02')->firstOrFail();
        $newUser = User::create([
            'pkk_group_id' => $otherGroup->id,
            'name' => 'Bu Ratna',
            'phone' => '6281512345678',
            'phone_display' => '0815-1234-5678',
            'pin' => Hash::make('4321'),
            'role' => 'member',
            'weekly_target' => 100000,
            'agreed_at' => now(),
        ]);

        $this->actingAs($newUser)
            ->get('/')
            ->assertOk()
            ->assertSee('Bu Ratna')
            ->assertSee('PKK Mawar RT 02')
            ->assertDontSee('Bu Siti');

        $this->actingAs($newUser)
            ->get('/nabung-pkk')
            ->assertOk()
            ->assertSee('Bu Ratna')
            ->assertDontSee('Bu Siti');
    }
}
