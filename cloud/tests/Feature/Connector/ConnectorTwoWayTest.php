<?php

declare(strict_types=1);

namespace Tests\Feature\Connector;

use App\Enums\SitePlatform;
use App\Models\Organization;
use App\Models\Site;
use App\Models\SiteCommand;
use App\Models\SiteIssue;
use App\Models\WorkLog;
use App\Services\ConnectionCode;
use App\Services\Remediation;
use App\Services\SeoAutopilot;
use App\Services\SiteCommandService;
use App\Services\UpdateAutopilot;
use App\Support\Vitim;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

/** Conectorul în două sensuri pentru site-urile pe cod propriu: panoul trimite remedieri semnate, site-ul le aplică. */
final class ConnectorTwoWayTest extends TestCase
{
    use RefreshDatabase;

    private string $storage;

    protected function setUp(): void
    {
        parent::setUp();
        require_once base_path('../connectors/laravel/Vitim.php');
        // „site-ul” își ține starea în propriul director de stocare, separat de al panoului
        $this->storage = sys_get_temp_dir().'/vitim-site-'.Str::random(8);
        mkdir($this->storage.'/app', 0755, true);
        $this->app->useStoragePath($this->storage);
        Vitim::forget();
    }

    protected function tearDown(): void
    {
        @unlink($this->storage.'/app/vitim.json');
        @rmdir($this->storage.'/app');
        @rmdir($this->storage);
        Vitim::forget();
        parent::tearDown();
    }

    /** Un site pe cod propriu, conectat: a trimis semnalul orar cu adresa de comenzi. */
    private function connectedSite(string $name = 'Sevalia', string $domain = 'sevalia.ro'): array
    {
        $org = $this->makeOrganization($name);
        [$site, $key] = $this->makeSite($org, $domain);
        $this->tenant()->runAs($org, fn () => $org->forceFill(['public_profile' => ['about' => 'Clinică de recuperare medicală în Târgu Mureș.', 'phone' => '0365 000 000', 'city' => 'Târgu Mureș', 'area' => 'județul Mureș']])->save());
        config(['services.vitim.code' => ConnectionCode::encode('https://ai.vitim.ro', $key->publicKey, $key->secret), 'app.url' => 'https://'.$domain]);
        Vitim::routes();
        Route::middleware(Vitim::class)->get('/pagina-site', fn () => response('<!doctype html><html><head><title></title></head><body><main><h1>Kinetoterapie</h1><p>Scurt.</p>'
            .'<p>Programe de recuperare medicală pentru coloană, genunchi și umăr, făcute de kinetoterapeuți cu experiență, după o evaluare la prima vizită în clinică.</p>'
            .'<img src="/media/sala-kinetoterapie-01.jpg"><img src="/x.png" alt="Deja descrisă"></main></body></html>'));
        $this->bridge();
        $this->assertTrue(Vitim::heartbeat());

        return [$org, $site->fresh(), $key];
    }

    /** Cererile HTTP dintre panou și site trec prin rutele reale, cu semnăturile lor. */
    private function bridge(): void
    {
        Http::fake(function ($request) {
            $server = ['CONTENT_TYPE' => 'application/json'];
            foreach (['X-Vitim-Key', 'X-Vitim-Timestamp', 'X-Vitim-Nonce', 'X-Vitim-Signature'] as $h) {
                $server['HTTP_'.strtoupper(str_replace('-', '_', $h))] = $request->header($h)[0] ?? '';
            }
            $response = $this->call('POST', (string) parse_url($request->url(), PHP_URL_PATH), [], [], [], $server, $request->body());

            return Http::response((string) $response->getContent(), $response->getStatusCode());
        });
    }

    private function issue(Organization $org, Site $site, string $code): void
    {
        $this->tenant()->runAs($org, fn () => SiteIssue::create(['site_id' => $site->id, 'code' => $code, 'category' => 'seo', 'source' => 'audit', 'severity' => 'warning',
            'title' => $code, 'status' => 'open', 'first_seen_at' => now(), 'last_seen_at' => now(), 'fix' => Remediation::forAudit($code, $site->connector_version, $site->platform?->value)]));
    }

    public function test_the_heartbeat_makes_a_custom_site_fixable_but_only_for_what_the_connector_can_do(): void
    {
        [, $site] = $this->connectedSite();

        $this->assertSame(SitePlatform::Custom, $site->platform);
        $this->assertSame(Vitim::VERSION, $site->connector_version);
        $this->assertSame('https://sevalia.ro/vitim/command', $site->health['command_url']);
        $this->assertTrue(SeoAutopilot::supported($site));
        $this->assertFalse(SeoAutopilot::wordpress($site));
        // doar remedierile din lista conectorului; ce schimbă serverul (robots, HTTPS, antete) rămâne cu pașii din ghid
        $this->assertSame('seo_fix:meta', Remediation::forAudit('seo.description_missing', '2.0.0', 'custom'));
        $this->assertSame('seo_fix:llms', Remediation::forAudit('ai.llms_missing', '2.0.0', 'custom'));
        $this->assertNull(Remediation::forAudit('seo.robots_missing', '2.0.0', 'custom'));
        $this->assertNull(Remediation::forAudit('sec.headers_missing', '2.0.0', 'custom'));
        $this->assertNull(Remediation::forAudit('seo.description_missing', '1.0.0', 'custom'));
        // WordPress rămâne neschimbat
        $this->assertSame('seo_fix:robots', Remediation::forAudit('seo.robots_missing', '1.7.0', 'wordpress'));
        // actualizările de pluginuri nu se pornesc niciodată pe un site pe cod propriu
        $site->forceFill(['update_autopilot' => true])->save();
        $this->assertFalse(app(UpdateAutopilot::class)->due($site->fresh()));
    }

    public function test_the_panel_sends_a_fix_and_the_site_fills_in_only_what_is_missing(): void
    {
        [$org, $site] = $this->connectedSite();
        $before = (string) $this->get('/pagina-site')->getContent();
        $this->assertStringNotContainsString('description', $before);

        $command = $this->tenant()->runAs($org, fn () => app(SiteCommandService::class)->run($site, 'seo_fix:title.meta.lang.viewport.alt.schema.llms', null));

        $this->assertSame('done', $command->status);
        $this->assertStringContainsString('Remedieri pornite', (string) $command->result);
        $html = (string) $this->get('/pagina-site')->getContent();
        $this->assertStringContainsString('<title>Kinetoterapie | Sevalia</title>', $html);
        $this->assertStringContainsString('<meta name="description" content="Programe de recuperare medicală pentru coloană, genunchi și umăr', $html);
        $this->assertStringContainsString('<link rel="canonical" href="'.url('/pagina-site').'">', $html);
        $this->assertStringContainsString('property="og:title" content="Kinetoterapie | Sevalia"', $html);
        $this->assertStringContainsString('<html lang="'.app()->getLocale().'"', $html);
        $this->assertStringContainsString('name="viewport"', $html);
        $this->assertStringContainsString('<img alt="Sala kinetoterapie" src="/media/sala-kinetoterapie-01.jpg">', $html);
        $this->assertStringContainsString('alt="Deja descrisă"', $html);
        $this->assertStringNotContainsString('ld+json', $html, 'datele structurate ale firmei stau doar pe prima pagină');
        // rezumatul pentru asistenții AI, din profilul public al firmei
        $this->get('/llms.txt')->assertOk()->assertSee('# Sevalia')->assertSee('Clinică de recuperare medicală')->assertSee('0365 000 000');
        // fiecare remediere apare în „Lucrări VITIM”
        $this->assertSame(7, $this->tenant()->runAs($org, fn () => WorkLog::query()->where('site_id', $site->id)->count()));
    }

    public function test_nothing_the_site_already_wrote_is_replaced(): void
    {
        $page = '<html lang="hu"><head><title>Titlul meu</title><meta name="description" content="Descrierea mea."><link rel="canonical" href="https://ex.ro/a"><meta property="og:title" content="OG"><meta name="viewport" content="width=device-width"></head><body><p>'.str_repeat('text ', 30).'</p><img src="/a.jpg" alt=""></body></html>';

        $this->assertSame($page, Vitim::apply($page, Vitim::FIXES, 'https://ex.ro/b', false, ['name' => 'Firma']));

        // paginile „noindex” (confirmări, linkuri personale) nu sunt atinse
        Route::middleware(Vitim::class)->get('/programarea-mea', fn () => response('<html><head><meta name="robots" content="noindex, nofollow"></head><body><p>'.str_repeat('date personale ', 10).'</p><img src="/a.jpg"></body></html>'));
        Vitim::routes();
        config(['services.vitim.code' => null]);
        file_put_contents($this->storage.'/app/vitim.json', (string) json_encode(['fixes' => ['meta' => true, 'alt' => true, 'title' => true]]));
        Vitim::forget();
        $this->assertStringNotContainsString('canonical', (string) $this->get('/programarea-mea')->getContent());
        $this->assertStringNotContainsString('alt=', (string) $this->get('/programarea-mea')->getContent());

        // prima pagină fără date structurate le primește; cu ele deja puse, rămâne neatinsă
        $home = Vitim::apply($page, ['schema'], 'https://ex.ro', true, ['name' => 'Firma', 'city' => 'Cluj-Napoca', 'about' => 'Text </script><b>x']);
        $this->assertStringContainsString('"@type":"LocalBusiness"', $home);
        $this->assertStringNotContainsString('</script><b>', $home);
        $this->assertSame($home, Vitim::apply($home, ['schema'], 'https://ex.ro', true, ['name' => 'Firma']));
    }

    public function test_the_site_refuses_anything_not_signed_or_not_on_the_list(): void
    {
        [$org, $site, $key] = $this->connectedSite();
        $send = function (string $body, ?string $secret = null, ?int $at = null, ?string $nonce = null) use ($key) {
            $ts = (string) ($at ?? time());
            $nonce ??= Str::random(32);

            return $this->call('POST', '/vitim/command', [], [], [], ['CONTENT_TYPE' => 'application/json', 'HTTP_X_VITIM_KEY' => $key->publicKey, 'HTTP_X_VITIM_TIMESTAMP' => $ts,
                'HTTP_X_VITIM_NONCE' => $nonce, 'HTTP_X_VITIM_SIGNATURE' => hash_hmac('sha256', $ts.'.'.$nonce.'.'.$body, $secret ?? $key->secret)], $body);
        };
        $fix = (string) json_encode(['action' => 'seo_fix', 'target' => 'meta']);

        $send($fix, 'alt-secret')->assertStatus(401);
        $send($fix, null, time() - 3600)->assertStatus(401);
        $this->post('/vitim/command', ['action' => 'seo_fix', 'target' => 'meta'])->assertStatus(401);
        $send((string) json_encode(['action' => 'update_core']))->assertStatus(422);
        $send((string) json_encode(['action' => 'seo_fix', 'target' => 'robots.https.headers']))->assertOk()->assertJson(['ok' => true, 'applied' => []]);
        $this->assertStringNotContainsString('description', (string) $this->get('/pagina-site')->getContent(), 'nicio remediere pornită până acum');

        // aceeași cerere semnată nu se acceptă de două ori
        $send($fix, null, null, 'unSingurNonce1234567890')->assertOk()->assertJson(['applied' => ['meta']]);
        $send($fix, null, null, 'unSingurNonce1234567890')->assertStatus(401);

        // site-ul poate opri remedierile de la distanță din configurarea lui
        config(['services.vitim.remote_fixes' => false]);
        $send($fix)->assertStatus(403);
        $this->assertTrue(Vitim::heartbeat());
        $this->assertFalse(SeoAutopilot::supported($site->fresh()));
    }

    public function test_the_weekly_autopilot_repairs_a_custom_site_and_another_firm_cannot_command_it(): void
    {
        [$org, $site] = $this->connectedSite();
        $this->issue($org, $site, 'seo.description_missing');
        $this->issue($org, $site, 'seo.robots_missing'); // fără remediere pe cod propriu: rămâne cu ghidul
        $site->forceFill(['seo_autopilot' => true])->save();

        $pending = $this->tenant()->runAs($org, fn () => app(SeoAutopilot::class)->pending($site));
        $this->assertSame(['meta'], $pending);
        $command = $this->tenant()->runAs($org, fn () => app(SeoAutopilot::class)->run($site));
        $this->assertInstanceOf(SiteCommand::class, $command);
        $this->assertSame('done', $command->status);
        $this->assertStringContainsString('<meta name="description"', (string) $this->get('/pagina-site')->getContent());

        // altă firmă nu vede site-ul și nu îi poate trimite comenzi
        $other = $this->makeOrganization('Altă firmă');
        $this->assertNull($this->tenant()->runAs($other, fn () => Site::query()->find($site->id)));
        $this->assertSame(0, $this->tenant()->runAs($other, fn () => SiteCommand::query()->count()));
        $this->expectException(ValidationException::class);
        $this->tenant()->runAs($other, fn () => app(SiteCommandService::class)->run($site->fresh(), 'seo_fix:meta', null));
    }
}
