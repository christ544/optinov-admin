@extends('admin.layout')
@section('title', 'Réalisations')
@section('content')
<div class="head">
  <div><h1>Réalisations</h1><p>Les projets présentés dans le portfolio du site.</p></div>
  <div class="actions"><a class="btn btn-primary" href="{{ route('admin.realisations.create') }}"><x-icon name="plus" size="16"/>Nouvelle réalisation</a></div>
</div>
<div class="card">
  <form class="toolbar">
    <div class="tabs">
      <a href="?" class="{{ !request('statut') ? 'on' : '' }}">Toutes</a>
      <a href="?statut=publie" class="{{ request('statut') === 'publie' ? 'on' : '' }}">Publiées</a>
      <a href="?statut=brouillon" class="{{ request('statut') === 'brouillon' ? 'on' : '' }}">Brouillons</a>
    </div>
    <label class="field-s" style="margin-left:auto"><x-icon name="search" size="16"/><input name="q" value="{{ request('q') }}" placeholder="Rechercher un titre"></label>
  </form>
  <table class="t">
    <thead><tr><th>Réalisation</th><th>Client</th><th>Prestations</th><th>Date</th><th>Statut</th><th style="width:90px"></th></tr></thead>
    <tbody>
    @foreach($realisations as $re)
      <tr>
        <td><div style="display:flex;gap:12px;align-items:center"><div class="thumb"></div><span class="strong">{{ $re->titre_Real }}</span></div></td>
        <td>{{ $re->client->nom_Cli }}</td>
        <td>@foreach($re->prestations as $p)<span class="tag">{{ $p->lib_Prest }}</span>@endforeach</td>
        <td class="sub">{{ $re->dt_Real->format('d/m/Y') }}</td>
        <td>@include('admin._pub', ['s' => $re->statut_Real])</td>
        <td><a class="icon-act" href="{{ route('admin.realisations.edit', $re) }}"><x-icon name="edit" size="16"/></a>
          <form method="post" action="{{ route('admin.realisations.destroy', $re) }}" style="display:inline" onsubmit="return confirm('Supprimer cette réalisation ?')">@csrf @method('delete')<button class="icon-act danger"><x-icon name="trash" size="16"/></button></form></td>
      </tr>
    @endforeach
    </tbody>
  </table>
  <div class="pager"><span>{{ $realisations->total() }} réalisation(s)</span><span>Page {{ $realisations->currentPage() }} / {{ $realisations->lastPage() }}</span></div>
</div>
@endsection
