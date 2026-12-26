@extends('layouts.app')
@section('title', 'Site-uri')
@section('content')
<div class="head"><div><h1>Site-uri</h1><p>Toate site-urile clienților și legătura fiecăruia cu panoul.</p></div></div>
<div class="card">
  <h2>Legătura cu site-urile</h2>
  <p style="margin:0 0 8px">
    @foreach (\App\Services\ConnectorStatus::LABELS as $key => $label)
      @if (($links[$key] ?? 0) > 0)<span class="badge {{ ['ok' => 'ok', 'old' => 'warn', 'signal' => 'warn', 'locked' => 'warn', 'none' => ''][$key] ?? 'err' }}">{{ $links[$key] }} · {{ $label }}</span> @endif
    @endforeach
    @if ($links->isEmpty())<span class="muted">Niciun site activ.</span>@endif
  </p>
  <p class="small muted" style="margin:0">Versiuni livrate cu panoul: plugin WordPress {{ $latest['wordpress'] ?? 'lipsește' }} · conector pentru cod propriu (Laravel) {{ $latest['laravel'] ?? 'lipsește' }}.
    <a href="{{ asset('downloads/vitim-connector.zip') }}">Plugin WordPress</a> · <a href="{{ asset('downloads/vitim-laravel.php.txt') }}" download="Vitim.php">Conector Laravel</a> · <a href="{{ asset('downloads/vitim-laravel-instalare.md') }}" download="INSTALARE-VITIM.md">Pașii de instalare</a></p>
</div>
<div class="table-wrap"><table>
  <thead><tr><th>Domeniu</th><th>Organizație</th><th>Platformă</th><th>Status</th><th>Legătura</th><th>Conector</th></tr></thead>
  <tbody>
  @forelse ($sites as $site)
    @php($issues = $openIssues[$site->id] ?? null)
    <tr><td><a href="{{ route('admin.sites.health', [$site->organization->slug, $site->id]) }}"><strong>{{ $site->domain }}</strong></a><div class="small muted">{{ $site->name }}</div>
      @if ($issues)<span class="badge {{ $issues->critical ? 'err' : 'warn' }}">{{ $issues->total }} {{ $issues->total == 1 ? 'problemă' : 'probleme' }}</span>@endif</td>
      <td><a href="{{ route('admin.organizations.show', $site->organization->slug) }}">{{ $site->organization->name }}</a></td>
      <td>{{ $site->platform->label() }}</td><td><span class="badge">{{ $site->status }}</span></td>@php($link = \App\Services\ConnectorStatus::for($site))<td><span class="badge {{ $link['class'] }}" title="{{ $link['hint'] }}">{{ $link['label'] }}</span>@if ($site->connector_version)<div class="small muted">{{ \App\Services\ConnectorStatus::wordpress($site) ? 'plugin' : 'conector' }} {{ $site->connector_version }}</div>@endif</td>
      <td>@include('partials.site-health', ['site' => $site])</td></tr>
  @empty
    <tr><td colspan="6" class="empty">Niciun site.</td></tr>
  @endforelse
  </tbody>
</table></div>
@include('partials.pager', ['paginator' => $sites])
@endsection
