<?php

declare(strict_types=1);

namespace App\Seo;

use App\Models\SearchRanking;
use App\Models\Site;
use App\Social\DriveError;
use App\Social\DriveLibrary;
use Carbon\CarbonImmutable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Agentul de clasament: citește din Google Search Console, prin contul de serviciu Google al platformei (doar citire),
 * pe ce căutări apare site-ul, pe ce poziție medie și câte clicuri primește. Nu interoghează Google ca un vizitator
 * și nu estimează nimic: afișează doar cifrele raportate de Google pentru proprietatea site-ului.
 */
final class RankTracker
{
    /** Zile într-o fereastră; fiecare instantaneu se compară cu cel de acum 7 zile. */
    public const WINDOW = 7;

    /** Google publică datele finale cu o întârziere de câteva zile. */
    public const LAG = 3;

    public const TOP = 100;

    public const STATES = ['ok' => 'conectat', 'no_access' => 'fără acces', 'error' => 'eroare'];

    private const SCOPE = 'https://www.googleapis.com/auth/webmasters.readonly';

    private const API = 'https://www.googleapis.com/webmasters/v3/sites';

    public static function configured(): bool
    {
        return DriveLibrary::configured();
    }

    /** Ultima zi a ferestrei curente (date finale la Google). */
    public static function latestDay(): CarbonImmutable
    {
        return CarbonImmutable::now('UTC')->startOfDay()->subDays(self::LAG);
    }

    /** Citește fereastra curentă (și pe cea de comparație, dacă lipsește). Întoarce un rând despre ce a făcut. */
    public function run(Site $site): string
    {
        $manual = (string) ($site->search_console['manual'] ?? '');
        try {
            $property = $manual !== '' ? $manual : $this->property($site);
            if ($property === null) {
                return $this->remember($site, 'no_access', null, $manual, 'Contul platformei nu are acces la proprietatea acestui site din Google Search Console.');
            }
            $day = self::latestDay();
            $rows = $this->snapshot($site, $property, $day);
            $previous = $day->subDays(self::WINDOW);
            if (! SearchRanking::query()->where('site_id', $site->id)->whereDate('day', $previous->toDateString())->exists()) {
                $this->snapshot($site, $property, $previous);
            }
        } catch (RankError $e) {
            return $this->remember($site, str_contains($e->getMessage(), 'acces') ? 'no_access' : 'error', $property ?? null, $manual, $e->getMessage());
        }
        SearchRanking::query()->where('site_id', $site->id)->queries()->whereDate('day', '<', $day->subDays(120)->toDateString())->delete();
        SearchRanking::query()->where('site_id', $site->id)->whereDate('day', '<', $day->subDays(400)->toDateString())->delete();

        return $this->remember($site, 'ok', $property, $manual, "{$rows} căutări citite");
    }

    /** Proprietatea din Search Console care corespunde domeniului, dintre cele la care contul platformei are acces. */
    public function property(Site $site): ?string
    {
        $domain = preg_replace('/^www\./', '', strtolower((string) $site->domain));
        $available = $this->properties();
        foreach (["sc-domain:{$domain}", "https://{$domain}/", "https://www.{$domain}/", "http://{$domain}/", "http://www.{$domain}/"] as $candidate) {
            if (in_array($candidate, $available, true)) {
                return $candidate;
            }
        }

        return null;
    }

    /** @return list<string> proprietățile la care contul de serviciu are acces de citire */
    private function properties(): array
    {
        return Cache::remember('rank.properties', 600, function (): array {
            $list = [];
            foreach ((array) $this->call('get', self::API)->json('siteEntry', []) as $entry) {
                if (is_array($entry) && ($entry['permissionLevel'] ?? '') !== 'siteUnverifiedUser' && is_string($entry['siteUrl'] ?? null)) {
                    $list[] = $entry['siteUrl'];
                }
            }

            return $list;
        });
    }

    /** Salvează fereastra de 7 zile care se termină în `$day`: totalul site-ului și primele căutări. */
    private function snapshot(Site $site, string $property, CarbonImmutable $day): int
    {
        $url = self::API.'/'.rawurlencode($property).'/searchAnalytics/query';
        $range = ['startDate' => $day->subDays(self::WINDOW - 1)->toDateString(), 'endDate' => $day->toDateString()];
        $total = (array) ($this->call('post', $url, $range)->json('rows.0') ?? []);
        $rows = (array) $this->call('post', $url, $range + ['dimensions' => ['query'], 'rowLimit' => self::TOP])->json('rows', []);

        $now = now();
        $base = ['organization_id' => $site->organization_id, 'site_id' => $site->id, 'day' => $day->toDateString(), 'created_at' => $now, 'updated_at' => $now];
        $insert = [$base + ['query' => '', 'clicks' => (int) ($total['clicks'] ?? 0), 'impressions' => (int) ($total['impressions'] ?? 0), 'position' => round((float) ($total['position'] ?? 0), 2)]];
        $seen = [];
        foreach ($rows as $row) {
            $query = mb_substr(trim((string) ($row['keys'][0] ?? '')), 0, 190);
            if ($query === '' || isset($seen[$query])) {
                continue;
            }
            $seen[$query] = true;
            $insert[] = $base + ['query' => $query, 'clicks' => (int) ($row['clicks'] ?? 0), 'impressions' => (int) ($row['impressions'] ?? 0), 'position' => round(min(9999, (float) ($row['position'] ?? 0)), 2)];
        }
        DB::transaction(function () use ($site, $day, $insert): void {
            SearchRanking::query()->where('site_id', $site->id)->whereDate('day', $day->toDateString())->delete();
            foreach (array_chunk($insert, 50) as $chunk) {
                SearchRanking::query()->insert($chunk);
            }
        });

        return count($insert) - 1;
    }

    /** @param  array<string, mixed>  $body */
    private function call(string $method, string $url, array $body = []): Response
    {
        try {
            $token = DriveLibrary::accessToken(self::SCOPE);
        } catch (DriveError $e) {
            throw new RankError($e->getMessage());
        }
        try {
            $request = Http::timeout(25)->withToken($token)->acceptJson();
            $response = $method === 'get' ? $request->get($url) : $request->post($url, $body);
        } catch (ConnectionException) {
            throw new RankError('Google nu a răspuns. Încercăm din nou la următoarea verificare.');
        }
        if ($response->status() === 403 || $response->status() === 404) {
            $reason = (string) $response->json('error.message', '');
            throw new RankError(str_contains($reason, 'has not been used') || str_contains($reason, 'disabled')
                ? 'Google Search Console API nu este pornit în proiectul Google al contului de serviciu.'
                : 'Contul platformei nu are acces la proprietatea acestui site din Google Search Console.');
        }
        if (! $response->successful()) {
            throw new RankError('Google a răspuns cu o eroare: '.Str::limit((string) ($response->json('error.message') ?? 'HTTP '.$response->status()), 180));
        }

        return $response;
    }

    private function remember(Site $site, string $state, ?string $property, string $manual, string $message): string
    {
        $site->forceFill([
            'search_console' => ['state' => $state, 'property' => $property, 'manual' => $manual, 'message' => $message],
            'rankings_at' => now(),
        ])->save();

        return $message;
    }
}
