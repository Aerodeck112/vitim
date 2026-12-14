<?php

declare(strict_types=1);

namespace Tests\Feature\Audit;

use App\Enums\OrgRole;
use App\Models\Membership;
use App\Models\Organization;
use App\Models\SearchRanking;
use App\Models\Site;
use App\Models\User;
use App\Office\Office;
use App\Seo\RankTracker;
use App\Social\DriveLibrary;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** Agentul de clasament: pozițiile din Google Search Console, citite cu contul de serviciu al platformei. */
final class RankTrackerTest extends TestCase
{
    use RefreshDatabase;

    private function serviceAccount(): void
    {
        $key = openssl_pkey_new(['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
        openssl_pkey_export($key, $pem);
        DriveLibrary::saveKey((string) json_encode(['type' => 'service_account', 'client_email' => 'citire@platforma.iam.gserviceaccount.com', 'private_key' => $pem]));
    }

    /** @return array{0: Organization, 1: User, 2: Site} */
    private function firm(string $name, string $domain): array
    {
        $owner = User::factory()->create(['last_login_at' => now()]);
        $org = $this->makeOrganization($name, $owner);
        [$site] = $this->makeSite($org, $domain);

        return [$org, $owner, $site->fresh()];
    }

    /** @param  list<string>  $properties */
    private function fakeGoogle(array $properties, int $shift = 0): void
    {
        Http::fake(function (Request $r) use ($properties, $shift) {
            if ($r->url() === 'https://oauth2.googleapis.com/token') {
                return str_contains((string) $r['assertion'], '.') ? Http::response(['access_token' => 'jeton', 'expires_in' => 3600]) : Http::response([], 400);
            }
            if (! $r->hasHeader('Authorization', 'Bearer jeton')) {
                return Http::response(['error' => ['message' => 'Unauthorized']], 401);
            }
            if ($r->method() === 'GET') {
                return Http::response(['siteEntry' => array_map(fn ($p) => ['siteUrl' => $p, 'permissionLevel' => 'siteRestrictedUser'], $properties)]);
            }
            if (! collect($properties)->contains(fn ($p) => str_contains($r->url(), rawurlencode($p)))) {
                return Http::response(['error' => ['message' => 'User does not have sufficient permission for site']], 403);
            }
            $current = $r['endDate'] === RankTracker::latestDay()->toDateString();
            if (! isset($r['dimensions'])) {
                return Http::response(['rows' => [['clicks' => $current ? 120 : 100, 'impressions' => 3000, 'ctr' => 0.04, 'position' => $current ? 8.4 : 9.9]]]);
            }

            return Http::response(['rows' => $current
                ? [['keys' => ['configurator podele'], 'clicks' => 60, 'impressions' => 900, 'position' => 2.1 + $shift], ['keys' => ['pardoseli epoxidice'], 'clicks' => 30, 'impressions' => 700, 'position' => 7.5], ['keys' => ['podele industriale pret'], 'clicks' => 5, 'impressions' => 200, 'position' => 14.0]]
                : [['keys' => ['configurator podele'], 'clicks' => 50, 'impressions' => 850, 'position' => 4.6], ['keys' => ['pardoseli epoxidice'], 'clicks' => 35, 'impressions' => 690, 'position' => 5.5]]]);
        });
    }

    public function test_reads_the_current_and_the_previous_week_and_shows_the_changes(): void
    {
        $this->serviceAccount();
        [$org, $owner, $site] = $this->firm('Podreg', 'www.podreg.ro');
        $this->fakeGoogle(['sc-domain:podreg.ro', 'https://altsite.ro/']);

        $this->artisan('vitim:rankings')->assertSuccessful();

        $site->refresh();
        $this->assertSame('ok', $site->search_console['state']);
        $this->assertSame('sc-domain:podreg.ro', $site->search_console['property']);
        $rows = SearchRanking::withoutTenancy()->where('site_id', $site->id)->get();
        $this->assertSame(2, $rows->where('query', '')->count()); // totalul pe cele două ferestre
        $this->assertSame(5, $rows->where('query', '!=', '')->count());
        $this->assertTrue($rows->every(fn ($r) => $r->organization_id === $org->id));

        $this->actingAs($owner)->get("/app/{$org->slug}/site-uri/{$site->id}/clasament")->assertOk()
            ->assertSee('configurator podele')->assertSee('▲ 2,5')   // 4,6 → 2,1
            ->assertSee('▼ 2,0')                                      // 5,5 → 7,5
            ->assertSee('nouă')->assertSee('+20%')->assertSee('a urcat cu 1,5')
            ->assertSee('Cifrele vin din Google Search Console');

        // a doua rulare în aceeași zi nu dublează nimic și nu mai cheamă Google pentru site-ul deja citit
        Http::fake(fn () => Http::response([], 500));
        $this->artisan('vitim:rankings')->assertSuccessful();
        $this->assertSame(7, SearchRanking::withoutTenancy()->where('site_id', $site->id)->count());

        $desk = collect($this->tenant()->runAs($org, fn () => app(Office::class)->desks()))->firstWhere('key', 'rank');
        $this->assertSame('working', $desk['state']);
        $this->assertStringContainsString('3 căutări urmărite, 120 clicuri', $desk['line']);
    }

    public function test_a_site_without_access_says_so_and_stores_nothing(): void
    {
        $this->serviceAccount();
        [$org, $owner, $site] = $this->firm('Podreg', 'podreg.ro');
        $this->fakeGoogle(['https://altsite.ro/']);

        $this->artisan('vitim:rankings')->assertSuccessful();

        $this->assertSame('no_access', $site->fresh()->search_console['state']);
        $this->assertSame(0, SearchRanking::withoutTenancy()->count());
        // clientul vede de bine; pașii tehnici îi vede doar echipa VITIM
        $this->actingAs($owner)->get("/app/{$org->slug}/site-uri/{$site->id}/clasament")->assertOk()
            ->assertSee('nu este legat încă de Google Search Console')->assertSee('Echipa VITIM face legătura')->assertDontSee('citire@platforma');
        $states = array_column($this->tenant()->runAs($org, fn () => app(Office::class)->desks(true)), 'state', 'key');
        $this->assertSame('care', $states['rank']);
    }

    public function test_the_property_can_be_set_by_hand_and_checked_on_demand(): void
    {
        $this->serviceAccount();
        [$org, $owner, $site] = $this->firm('Podreg', 'podreg.ro');
        $this->fakeGoogle(['https://magazin.podreg.ro/']);

        $this->actingAs($owner)->post("/app/{$org->slug}/site-uri/{$site->id}/clasament", ['property' => 'javascript:alert(1)'])->assertSessionHasErrors('property');
        $this->actingAs($owner)->post("/app/{$org->slug}/site-uri/{$site->id}/clasament", ['property' => 'https://magazin.podreg.ro/'])->assertRedirect();

        $site->refresh();
        $this->assertSame('ok', $site->search_console['state']);
        $this->assertSame('https://magazin.podreg.ro/', $site->search_console['manual']);
        $this->assertSame(3, SearchRanking::withoutTenancy()->where('site_id', $site->id)->where('query', '!=', '')->whereDate('day', RankTracker::latestDay()->toDateString())->count());
        $this->assertDatabaseHas('audit_logs', ['action' => 'site.rankings_refreshed', 'organization_id' => $org->id]);
    }

    public function test_without_the_platform_key_nothing_is_called(): void
    {
        [$org, $owner, $site] = $this->firm('Podreg', 'podreg.ro');
        Http::fake();

        $this->artisan('vitim:rankings')->assertSuccessful();

        Http::assertNothingSent();
        $this->assertNull($site->fresh()->rankings_at);
        $this->actingAs($owner)->get("/app/{$org->slug}/site-uri/{$site->id}/clasament")->assertOk()->assertSee('nu este pornit încă');
    }

    public function test_rankings_are_isolated_between_organizations(): void
    {
        $this->serviceAccount();
        [$podreg, $podregOwner, $podregSite] = $this->firm('Podreg', 'podreg.ro');
        [$westcar, $westcarOwner, $westcarSite] = $this->firm('Autohaus Westcar', 'autohauswestcar.ro');
        $this->fakeGoogle(['sc-domain:podreg.ro']);
        $this->artisan('vitim:rankings')->assertSuccessful();
        Cache::flush();

        // altă firmă: nici pagina, nici verificarea site-ului străin
        $this->actingAs($westcarOwner)->get("/app/{$westcar->slug}/site-uri/{$podregSite->id}/clasament")->assertNotFound();
        $this->actingAs($westcarOwner)->post("/app/{$westcar->slug}/site-uri/{$podregSite->id}/clasament")->assertNotFound();
        $this->actingAs($westcarOwner)->get("/app/{$podreg->slug}/site-uri/{$podregSite->id}/clasament")->assertNotFound();
        $this->actingAs($westcarOwner)->get("/app/{$westcar->slug}/site-uri/{$westcarSite->id}/clasament")->assertOk()->assertDontSee('configurator podele');
        $this->assertSame(0, $this->tenant()->runAs($westcar, fn () => SearchRanking::query()->count()));

        // un coleg fără drept de administrare a site-urilor vede, dar nu pornește verificarea
        $viewer = User::factory()->create(['last_login_at' => now()]);
        $this->tenant()->runAs($podreg, fn () => Membership::create(['user_id' => $viewer->id, 'role' => OrgRole::Viewer]));
        $this->actingAs($viewer)->get("/app/{$podreg->slug}/site-uri/{$podregSite->id}/clasament")->assertOk()->assertSee('configurator podele')->assertDontSee('Verifică acum');
        $this->actingAs($viewer)->post("/app/{$podreg->slug}/site-uri/{$podregSite->id}/clasament")->assertForbidden();
    }
}
