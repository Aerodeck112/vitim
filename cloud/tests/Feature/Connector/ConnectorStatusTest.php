<?php

declare(strict_types=1);

namespace Tests\Feature\Connector;

use App\Models\Site;
use App\Models\Subscription;
use App\Models\User;
use App\Monitoring\FleetMonitor;
use App\Services\ConnectorStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

/** Starea legăturii cu fiecare site, la fel de clară pentru WordPress și pentru site-urile pe cod propriu. */
final class ConnectorStatusTest extends TestCase
{
    use RefreshDatabase;

    private ?string $previous = null;

    private string $file;

    protected function setUp(): void
    {
        parent::setUp();
        File::ensureDirectoryExists(public_path('downloads'));
        $this->file = public_path('downloads/vitim-connector.json');
        $this->previous = is_file($this->file) ? (string) file_get_contents($this->file) : null;
        file_put_contents($this->file, json_encode(['version' => '1.7.0', 'laravel' => '2.0.1']));
    }

    protected function tearDown(): void
    {
        $this->previous === null ? @unlink($this->file) : file_put_contents($this->file, $this->previous);
        parent::tearDown();
    }

    /** @param  array<string, mixed>  $health */
    private function site(string $name, string $domain, string $platform, ?string $version, array $health = [], bool $seen = true): array
    {
        $org = $this->makeOrganization($name);
        Subscription::withoutTenancy()->where('organization_id', $org->id)->update(['status' => 'active', 'trial_ends_at' => null]);
        [$site] = $this->makeSite($org, $domain);
        $site->forceFill(['platform' => $platform, 'connector_version' => $version, 'health' => $seen ? $health + ['platform' => $platform] : [], 'last_seen_at' => $seen ? now() : null, 'last_audit_at' => now(),
            'verification_status' => 'verified'])->save();

        return [$org, $site->fresh()];
    }

    public function test_each_site_gets_one_clear_state(): void
    {
        $command = ['command_url' => 'https://x.ro/vitim/command'];
        $state = fn (Site $s) => ConnectorStatus::for($s)['key'];

        $this->assertSame('none', $state($this->site('A', 'a.ro', 'custom', null, [], false)[1]));
        $this->assertSame('signal', $state($this->site('B', 'b.ro', 'custom', '1.0.0')[1]), 'conectorul 1.x doar trimite date');
        $this->assertSame('signal', $state($this->site('C', 'c.ro', 'custom', '2.0.1')[1]), 'fără adresa de comenzi nu primește remedieri');
        $this->assertSame('locked', $state($this->site('D', 'd.ro', 'custom', '2.0.1', $command + ['remote_fixes' => false])[1]));
        $this->assertSame('old', $state($this->site('E', 'e.ro', 'custom', '2.0.0', $command)[1]));
        $this->assertSame('ok', $state($this->site('F', 'f.ro', 'custom', '2.0.1', $command)[1]));
        $this->assertSame('ok', $state($this->site('G', 'g.ro', 'wordpress', '1.7.0', $command)[1]));
        $this->assertSame('old', $state($this->site('H', 'h.ro', 'wordpress', '1.5.0', $command)[1]));

        [, $silent] = $this->site('I', 'i.ro', 'custom', '2.0.1', $command);
        $silent->forceFill(['last_seen_at' => now()->subDays(3)])->save();
        $this->assertSame('silent', $state($silent->fresh()));
        [, $moved] = $this->site('J', 'j.ro', 'custom', '2.0.1', $command);
        $moved->forceFill(['verification_status' => 'mismatch'])->save();
        $this->assertSame('mismatch', $state($moved->fresh()));
    }

    public function test_the_team_sees_the_rollout_at_a_glance_and_the_right_buttons_on_each_site(): void
    {
        $command = ['command_url' => 'https://sevalia.ro/vitim/command'];
        [$sevalia, $custom] = $this->site('Sevalia', 'sevalia.ro', 'custom', '2.0.1', $command);
        $this->site('HiKeVet', 'hikevet.ro', 'custom', null, [], false);
        [$fp, $wp] = $this->site('FerestrePartner.ro', 'ferestrepartner.ro', 'wordpress', '1.7.0', ['command_url' => 'https://ferestrepartner.ro/wp-json/vitim/v1/command']);
        $admin = $this->staff();

        $this->actingAs($admin)->get('/admin/site-uri')->assertOk()
            ->assertSee('2 · primește remedieri')->assertSee('1 · neconectat')
            ->assertSee('conector pentru cod propriu (Laravel) 2.0.1')->assertSee('downloads/vitim-laravel.php.txt')->assertSee('conector 2.0.1');

        // site pe cod propriu: doar verificarea legăturii; fără backup și actualizări de pluginuri
        $this->actingAs($admin)->get("/admin/clienti/{$sevalia->slug}/site-uri/{$custom->id}")->assertOk()
            ->assertSee('Legătura cu site-ul')->assertSee('primește remedieri')->assertSee('Verifică legătura cu site-ul')
            ->assertDontSee('Backup acum')->assertDontSee('Actualizează toate pluginurile');
        // WordPress rămâne cu butoanele lui
        $this->actingAs($admin)->get("/admin/clienti/{$fp->slug}/site-uri/{$wp->id}")->assertOk()
            ->assertSee('Backup acum')->assertSee('Actualizează toate pluginurile')->assertDontSee('Verifică legătura cu site-ul');
        // un client nu ajunge la lista echipei
        $owner = User::factory()->create(['last_login_at' => now()]);
        $this->actingAs($owner)->get('/admin/site-uri')->assertNotFound();
    }

    public function test_monitoring_flags_an_outdated_connector_on_a_custom_site(): void
    {
        $command = ['command_url' => 'https://x.ro/vitim/command'];
        $this->site('Optoplus', 'optoplus.ro', 'custom', '1.0.0');
        $this->site('Sevalia', 'sevalia.ro', 'custom', '2.0.1', $command);

        $titles = collect(app(FleetMonitor::class)->report()['items'] ?? [])->pluck('title')->implode(' | ');

        $this->assertStringContainsString('optoplus.ro: conector vechi (1.0.0, disponibil 2.0.1)', $titles);
        $this->assertStringNotContainsString('sevalia.ro: conector vechi', $titles);
    }

    public function test_the_heartbeat_corrects_the_platform_chosen_in_the_panel(): void
    {
        $org = $this->makeOrganization('Podreg');
        [$site, $key] = $this->makeSite($org, 'podreg.ro');
        $site->forceFill(['platform' => 'wordpress'])->save();
        $beat = function (string $platform) use ($key) {
            $body = (string) json_encode(['platform' => $platform, 'site_url' => 'https://podreg.ro', 'connector_version' => $platform === 'custom' ? '2.0.1' : '1.7.0']);
            $ts = (string) time();
            $nonce = Str::random(24);

            return $this->call('POST', '/connector/v1/heartbeat', [], [], [], ['CONTENT_TYPE' => 'application/json', 'HTTP_X_VITIM_KEY' => $key->publicKey, 'HTTP_X_VITIM_TIMESTAMP' => $ts,
                'HTTP_X_VITIM_NONCE' => $nonce, 'HTTP_X_VITIM_SIGNATURE' => hash_hmac('sha256', $ts.'.'.$nonce.'.'.$body, $key->secret)], $body);
        };

        // site-ul a fost refăcut pe cod propriu: primul semnal al conectorului îl trece pe „custom”
        $beat('custom')->assertOk();
        $this->assertSame('custom', Site::withoutTenancy()->find($site->id)->platform->value);
        // și invers, dacă raportează pluginul WordPress
        $beat('wordpress')->assertOk();
        $this->assertSame('wordpress', Site::withoutTenancy()->find($site->id)->platform->value);
    }
}
