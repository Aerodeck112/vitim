<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Site;

/**
 * Starea legăturii dintre panou și un site, pe înțelesul echipei: neconectat, doar semnal, primește remedieri,
 * conector vechi. Aceeași evaluare pentru pluginul WordPress și pentru conectorul site-urilor pe cod propriu.
 */
final class ConnectorStatus
{
    /** Ordinea în care stările cer atenție în lista de site-uri. */
    public const LABELS = [
        'silent' => 'fără semnal', 'mismatch' => 'altă adresă', 'none' => 'neconectat', 'signal' => 'doar semnal',
        'locked' => 'remedieri oprite pe site', 'old' => 'conector vechi', 'ok' => 'primește remedieri',
    ];

    /** @return array{wordpress: ?string, laravel: ?string} ultimele versiuni livrate odată cu panoul */
    public static function latest(): array
    {
        $info = json_decode((string) @file_get_contents(public_path('downloads/vitim-connector.json')), true);

        return [
            'wordpress' => is_array($info) && ! empty($info['version']) ? (string) $info['version'] : null,
            'laravel' => is_array($info) && ! empty($info['laravel']) ? (string) $info['laravel'] : null,
        ];
    }

    /** Ultima versiune a conectorului potrivit platformei site-ului. */
    public static function latestFor(Site $site): ?string
    {
        return self::latest()[self::wordpress($site) ? 'wordpress' : 'laravel'];
    }

    /** @return array{key: string, label: string, class: string, hint: string} */
    public static function for(Site $site): array
    {
        $health = (array) ($site->health ?? []);
        $version = $site->connector_version;
        $wordpress = self::wordpress($site);
        $name = $wordpress ? 'Pluginul' : 'Conectorul';
        $latest = self::latestFor($site);

        [$key, $hint] = match (true) {
            $site->last_seen_at === null => ['none', $wordpress
                ? 'Instalează pluginul VITIM Connector și lipește codul de conectare.'
                : 'Site-ul nu a trimis încă niciun semnal. Are nevoie de conector și de codul de conectare pus pe server.'],
            ! $site->isOnline() => ['silent', 'Ultimul semnal: '.$site->last_seen_at->diffForHumans().'. Site-ul poate fi căzut sau cronul lui oprit.'],
            ($site->verification_status ?? '') === 'mismatch' => ['mismatch', 'Semnalul vine de la altă adresă decât '.$site->domain.'. Verifică unde a fost pus codul de conectare.'],
            ! SeoAutopilot::supported($site) && ($health['remote_fixes'] ?? true) === false => ['locked', 'Site-ul raportează, dar are remedierile de la distanță oprite din configurarea lui.'],
            ! SeoAutopilot::supported($site) => ['signal', $wordpress
                ? "Pluginul {$version} trimite date, dar nu primește remedieri. Are nevoie de versiunea ".Remediation::SEO_PLUGIN_VERSION.'+.'
                : "Conectorul {$version} trimite date, dar nu primește remedieri. Are nevoie de versiunea ".Remediation::CONNECTOR_VERSION.'+ și de ruta de comenzi.'],
            $latest !== null && $version !== null && version_compare($version, $latest, '<') => ['old', "{$name} {$version} funcționează, dar există versiunea {$latest}."],
            default => ['ok', $wordpress
                ? "Pluginul {$version}: remedieri, backup și actualizări la buton."
                : "Conectorul {$version}: remedieri SEO la buton și prin pilotul automat."],
        };

        return ['key' => $key, 'label' => self::LABELS[$key], 'hint' => $hint,
            'class' => ['ok' => 'ok', 'old' => 'warn', 'signal' => 'warn', 'locked' => 'warn', 'none' => ''][$key] ?? 'err'];
    }

    /** WordPress: după platforma din panou sau după ce raportează chiar pluginul. */
    public static function wordpress(Site $site): bool
    {
        return in_array($site->platform?->value, ['wordpress', 'woocommerce'], true) || (($site->health['platform'] ?? null) === 'wordpress');
    }

    /** Site pe cod propriu care raportează prin conectorul lui (nu prin pluginul WordPress). */
    public static function custom(Site $site): bool
    {
        return ($site->health['platform'] ?? null) === 'custom' && ! in_array($site->platform?->value, ['wordpress', 'woocommerce'], true);
    }
}
