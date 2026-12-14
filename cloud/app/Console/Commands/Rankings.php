<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Site;
use App\Seo\RankTracker;
use App\Tenancy\TenantContext;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Throwable;

/** Agentul de clasament: câteva site-uri pe rulare, fiecare o dată pe zi. */
#[Signature('vitim:rankings {--site= : ID-ul unui site anume, chiar dacă a fost citit azi}')]
#[Description('Citește clasamentul site-urilor în Google (Search Console)')]
final class Rankings extends Command
{
    public function handle(TenantContext $context, RankTracker $tracker): int
    {
        if (! RankTracker::configured()) {
            return self::SUCCESS;
        }
        $forced = $this->option('site');
        // cod de platformă: alege site-urile tuturor firmelor; fiecare rulează apoi în contextul firmei lui
        $sites = Site::withoutTenancy()->with('organization')->where('status', 'active')
            ->when($forced, fn ($q, $id) => $q->whereKey($id), fn ($q) => $q->where(fn ($q) => $q->whereNull('rankings_at')->orWhere('rankings_at', '<', now()->subHours(22))))
            ->orderByRaw('rankings_at IS NOT NULL')->orderBy('rankings_at')->limit(5)->get();

        foreach ($sites as $site) {
            if (! $site->organization->isActive()) {
                continue;
            }
            try {
                $this->line("{$site->domain}: ".$context->runAs($site->organization, fn () => $tracker->run($site)));
            } catch (Throwable $e) {
                report($e);
                $this->error("{$site->domain}: {$e->getMessage()}");
            }
        }

        return self::SUCCESS;
    }
}
