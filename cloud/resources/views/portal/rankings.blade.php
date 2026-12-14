@extends('layouts.app')
@section('title', 'Clasament Google '.$site->domain)
@section('content')
@php
  $num = fn ($n) => number_format((float) $n, 0, ',', '.');
  $pos = fn ($p) => $p > 0 ? number_format((float) $p, 1, ',', '.') : '—';
  $delta = function ($now, $old) { if ($old === null || (float) $old == 0.0) return null; return (int) round(((float) $now - (float) $old) / (float) $old * 100); };
@endphp
<div class="head"><div><h1>Clasament Google</h1>
  <p>{{ $site->domain }} · @if ($day)săptămâna {{ $day->subDays(\App\Seo\RankTracker::WINDOW - 1)->format('d.m') }} – {{ $day->format('d.m.Y') }}@else nicio citire încă @endif
    · <a href="{{ route('portal.sites.report', [$organization->slug, $site->id]) }}">raportul site-ului</a></p></div>
  @can('manage_sites')@if ($configured)<form method="post" action="{{ route('portal.sites.rankings.refresh', [$organization->slug, $site->id]) }}">@csrf<button class="btn">Verifică acum</button></form>@endif @endcan
</div>

@if (! $configured)
  <div class="card"><h2>Agentul de clasament nu este pornit încă</h2>
    <p class="muted" style="margin:0">{{ $staff ? 'Încarcă cheia contului de serviciu Google în Admin → Agent AI → Google Drive (aceeași cheie citește și Search Console) și pornește „Google Search Console API” în proiectul Google.' : 'Echipa VITIM îl configurează. Nu ai nimic de făcut.' }}</p></div>
@elseif ($state !== 'ok' && ! $day)
  <div class="card"><h2>Site-ul nu este legat încă de Google Search Console</h2>
    @if ($staff)
      <p>Agentul citește cifrele raportate de Google pentru acest site. Ca să aibă acces:</p>
      <ol style="margin:0 0 10px 18px;padding:0">
        <li>Deschide Google Search Console la proprietatea <strong>{{ $site->domain }}</strong> → Setări → Utilizatori și permisiuni.</li>
        <li>Adaugă utilizatorul <span class="mono">{{ $email }}</span>, cu permisiunea „Restricționat” (doar citire).</li>
        <li>Apasă „Verifică acum”.</li>
      </ol>
      @if (! empty($site->search_console['message']))<p class="small muted" style="margin:0">Ultima verificare: {{ $site->search_console['message'] }}</p>@endif
    @else
      <p class="muted" style="margin:0">Echipa VITIM face legătura. Nu ai nimic de făcut; cifrele apar aici după prima citire.</p>
    @endif
  </div>
@else
  @if ($state !== 'ok' && $staff)<div class="alert alert-err">Ultima citire nu a reușit: {{ $site->search_console['message'] ?? '' }} Cifrele de mai jos sunt din {{ $day->format('d.m.Y') }}.</div>@endif
  <div class="grid" style="margin-bottom:16px">
    @foreach ([['Clicuri din Google', $total?->clicks ?? 0, $before?->clicks], ['Afișări în Google', $total?->impressions ?? 0, $before?->impressions]] as [$label, $value, $old])
      @php $d = $delta($value, $old); @endphp
      <div class="kpi"><small>{{ $label }}</small><b>{{ $num($value) }}</b>
        <span class="muted small">@if ($d === null)7 zile @elseif ($d === 0)la fel ca săptămâna dinainte @else<span style="color:{{ $d >= 0 ? 'var(--ok,#16a34a)' : 'var(--err,#dc2626)' }}">{{ $d >= 0 ? '+' : '' }}{{ $d }}%</span> față de săptămâna dinainte @endif</span></div>
    @endforeach
    @php $pd = $before && $before->position > 0 && $total ? round($before->position - $total->position, 1) : null; @endphp
    <div class="kpi"><small>Poziția medie</small><b>{{ $pos($total?->position ?? 0) }}</b>
      <span class="muted small">@if ($pd === null)mai mic înseamnă mai sus @elseif ($pd == 0.0)neschimbată @else<span style="color:{{ $pd > 0 ? 'var(--ok,#16a34a)' : 'var(--err,#dc2626)' }}">{{ $pd > 0 ? 'a urcat cu ' : 'a coborât cu ' }}{{ number_format(abs($pd), 1, ',', '.') }}</span>@endif</span></div>
    <div class="kpi"><small>Căutări urmărite</small><b>{{ $rows->count() }}</b><span class="muted small">primele {{ \App\Seo\RankTracker::TOP }} după clicuri</span></div>
  </div>

  @if ($trend->count() > 2)
    @php
      $max = max(1, (int) $trend->max('clicks')); $n = $trend->count();
      $points = $trend->values()->map(fn ($t, $i) => round($i / max(1, $n - 1) * 600, 1).','.round(70 - ($t->clicks / $max) * 60, 1))->implode(' ');
    @endphp
    <div class="card"><h2>Clicuri din Google, pe ferestre de 7 zile</h2>
      <svg viewBox="0 0 600 80" preserveAspectRatio="none" style="width:100%;height:90px" role="img" aria-label="Evoluția clicurilor din Google"><polyline points="{{ $points }}" fill="none" stroke="currentColor" stroke-width="2" vector-effect="non-scaling-stroke" style="color:var(--brand,#2f6bff)"/></svg>
      <p class="small muted" style="margin:4px 0 0">{{ $trend->first()->day->format('d.m.Y') }} – {{ $trend->last()->day->format('d.m.Y') }} · maximum {{ $num($max) }} clicuri pe fereastră</p></div>
  @endif

  @if ($up->isNotEmpty() || $down->isNotEmpty())
  <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(280px,1fr));align-items:start">
    <div class="card"><h2>Au urcat</h2>
      @forelse ($up as $r)<p style="margin:6px 0"><span class="badge ok">+{{ number_format($r['change'], 1, ',', '.') }}</span> {{ $r['query'] }} <span class="small muted">· poziția {{ $pos($r['position']) }}</span></p>
      @empty<p class="muted" style="margin:0">Nicio urcare de cel puțin o poziție.</p>@endforelse</div>
    <div class="card"><h2>Au coborât</h2>
      @forelse ($down as $r)<p style="margin:6px 0"><span class="badge warn">{{ number_format($r['change'], 1, ',', '.') }}</span> {{ $r['query'] }} <span class="small muted">· poziția {{ $pos($r['position']) }}</span></p>
      @empty<p class="muted" style="margin:0">Nicio coborâre de cel puțin o poziție.</p>@endforelse</div>
  </div>
  @endif

  <div class="card">
    <h2>Căutările pe care apare site-ul ({{ $rows->count() }})</h2>
    @if ($rows->isEmpty())
      <p class="muted" style="margin:0">Google nu a raportat căutări pentru această săptămână. La site-urile noi, primele cifre apar după câteva zile.</p>
    @else
    <div class="table-wrap"><table>
      <thead><tr><th>Căutare</th><th style="text-align:right">Poziția medie</th><th style="text-align:right">Schimbare</th><th style="text-align:right">Clicuri</th><th style="text-align:right">Afișări</th></tr></thead>
      <tbody>
      @foreach ($rows as $r)
        <tr><td>{{ $r['query'] }}</td><td style="text-align:right">{{ $pos($r['position']) }}</td>
          <td style="text-align:right">@if ($r['new'])<span class="badge">nouă</span>@elseif ($r['change'] === null)—@elseif (abs($r['change']) < 0.1)=@else<span style="color:{{ $r['change'] > 0 ? 'var(--ok,#16a34a)' : 'var(--err,#dc2626)' }}">{{ $r['change'] > 0 ? '▲' : '▼' }} {{ number_format(abs($r['change']), 1, ',', '.') }}</span>@endif</td>
          <td style="text-align:right">{{ $num($r['clicks']) }}</td><td style="text-align:right">{{ $num($r['impressions']) }}</td></tr>
      @endforeach
      </tbody></table></div>
    @endif
    <p class="tag-note" style="margin:10px 0 0">Cifrele vin din Google Search Console și sunt cele raportate de Google, cu o întârziere de aproximativ {{ \App\Seo\RankTracker::LAG }} zile. Poziția este media pe 7 zile, pentru toți vizitatorii și toate dispozitivele; poziția văzută de o persoană anume poate fi diferită.</p>
  </div>
@endif

@if ($staff && $configured)
  @can('manage_sites')
  <details class="card"><summary>Proprietatea din Search Console (echipa VITIM)</summary>
    <p class="small muted">Agentul potrivește singur domeniul cu o proprietate la care are acces ({{ $site->search_console['property'] ?? 'niciuna găsită' }}). Completează doar dacă proprietatea are altă adresă. Contul platformei: <span class="mono">{{ $email }}</span>.</p>
    <form method="post" action="{{ route('portal.sites.rankings.refresh', [$organization->slug, $site->id]) }}">@csrf
      <div class="fl"><label for="property">Proprietate</label><input id="property" name="property" value="{{ old('property', $site->search_console['manual'] ?? '') }}" maxlength="200" placeholder="sc-domain:{{ $site->domain }}"></div>
      <button class="btn">Salvează și verifică</button></form>
  </details>
  @endcan
@endif
@endsection
