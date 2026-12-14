<?php

declare(strict_types=1);

namespace App\Http\Controllers\Portal;

use App\Models\SearchRanking;
use App\Models\Site;
use App\Seo\RankTracker;
use App\Services\AuditLogger;
use App\Social\DriveLibrary;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Clasamentul unui site în Google: căutările pe care apare, poziția medie și schimbarea față de săptămâna dinainte. */
final class RankingController extends PortalController
{
    public function show(Request $request, int $site): View
    {
        $model = Site::query()->findOrFail($site);
        $latest = SearchRanking::query()->where('site_id', $model->id)->max('day');
        $day = $latest ? CarbonImmutable::parse($latest)->startOfDay() : null;
        $rows = collect();
        $total = $before = null;
        if ($day) {
            $previous = $day->subDays(RankTracker::WINDOW);
            $old = SearchRanking::query()->where('site_id', $model->id)->whereDate('day', $previous->toDateString())->get()->keyBy('query');
            $current = SearchRanking::query()->where('site_id', $model->id)->whereDate('day', $day->toDateString())->orderByDesc('clicks')->orderByDesc('impressions')->get();
            $total = $current->firstWhere('query', '');
            $before = $old->get('');
            $rows = $current->where('query', '!=', '')->values()->map(fn (SearchRanking $r) => [
                'query' => $r->query, 'position' => $r->position, 'clicks' => $r->clicks, 'impressions' => $r->impressions,
                // pozitiv = a urcat (poziția e mai mică decât săptămâna dinainte)
                'change' => $old->has($r->query) ? round($old[$r->query]->position - $r->position, 1) : null,
                'new' => $old->isNotEmpty() && ! $old->has($r->query),
            ]);
        }
        $trend = SearchRanking::query()->where('site_id', $model->id)->totals()->orderBy('day')->get(['day', 'clicks', 'impressions', 'position'])->take(-60)->values();

        return view('portal.rankings', [
            'organization' => $this->organization(),
            'staff' => $request->user()->isPlatformStaff(),
            'site' => $model,
            'configured' => RankTracker::configured(),
            'email' => RankTracker::configured() ? DriveLibrary::email() : null,
            'state' => (string) ($model->search_console['state'] ?? ''),
            'day' => $day, 'rows' => $rows, 'total' => $total, 'before' => $before, 'trend' => $trend,
            'up' => $rows->filter(fn ($r) => $r['change'] !== null && $r['change'] >= 1)->sortByDesc('change')->take(5)->values(),
            'down' => $rows->filter(fn ($r) => $r['change'] !== null && $r['change'] <= -1)->sortBy('change')->take(5)->values(),
        ]);
    }

    /** Citește acum clasamentul; opțional fixează proprietatea din Search Console (când nu se potrivește singură). */
    public function refresh(Request $request, int $site, RankTracker $tracker, AuditLogger $audit): RedirectResponse
    {
        $model = Site::query()->findOrFail($site);
        $data = $request->validate(['property' => ['nullable', 'string', 'max:200', 'regex:/^(sc-domain:[a-z0-9.-]+|https?:\/\/[a-z0-9.-]+\/)$/i']],
            ['property.regex' => 'Proprietatea arată ca „sc-domain:exemplu.ro” sau „https://exemplu.ro/”.']);
        if (! RankTracker::configured()) {
            return $this->to('portal.sites.rankings', ['site' => $model->id], 'Legătura cu Google nu este configurată încă pentru platformă.');
        }
        if ($request->has('property')) {
            $model->forceFill(['search_console' => ['manual' => (string) ($data['property'] ?? '')] + (array) $model->search_console])->save();
        }
        $message = $tracker->run($model);
        $audit->record('site.rankings_refreshed', $model, ['state' => $model->search_console['state'] ?? null]);

        return $this->to('portal.sites.rankings', ['site' => $model->id], 'Clasament: '.$message.'.');
    }
}
