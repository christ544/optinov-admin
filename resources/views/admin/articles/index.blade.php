@extends('admin.layout')
@section('title', 'Articles du blog')
@section('content')
<div class="head">
  <div><h1>Articles du blog</h1><p>Guides, analyses et actualités publiés sur le blog.</p></div>
  <div class="actions"><a class="btn btn-primary" href="{{ route('admin.articles.create') }}"><x-icon name="plus" size="16"/>Nouvel article</a></div>
</div>
<div class="card">
  <form class="toolbar">
    <div class="tabs">
      <a href="?" class="{{ !request('statut') ? 'on' : '' }}">Tous</a>
      <a href="?statut=publie" class="{{ request('statut') === 'publie' ? 'on' : '' }}">Publiés</a>
      <a href="?statut=brouillon" class="{{ request('statut') === 'brouillon' ? 'on' : '' }}">Brouillons</a>
    </div>
    <label class="field-s" style="margin-left:auto"><x-icon name="search" size="16"/><input name="q" value="{{ request('q') }}" placeholder="Rechercher un titre"></label>
  </form>
  <table class="t">
    <thead><tr><th>Article</th><th>Catégorie</th><th>Auteur</th><th>Date</th><th>Statut</th><th style="width:90px"></th></tr></thead>
    <tbody>
    @foreach($articles as $a)
      <tr>
        <td class="strong">{{ $a->titre_Art }}</td>
        <td><span class="tag">{{ $a->categorie->lib_Cat }}</span></td>
        <td>{{ $a->auteur->nom_complet }}</td>
        <td class="sub">{{ $a->dt_Art->format('d/m/Y') }}</td>
        <td>@include('admin._pub', ['s' => $a->statut_Art])</td>
        <td><a class="icon-act" href="{{ route('admin.articles.edit', $a) }}"><x-icon name="edit" size="16"/></a>
          <form method="post" action="{{ route('admin.articles.destroy', $a) }}" style="display:inline" onsubmit="return confirm('Supprimer cet article ?')">@csrf @method('delete')<button class="icon-act danger"><x-icon name="trash" size="16"/></button></form></td>
      </tr>
    @endforeach
    </tbody>
  </table>
  <div class="pager"><span>{{ $articles->total() }} article(s)</span><span>Page {{ $articles->currentPage() }} / {{ $articles->lastPage() }}</span></div>
</div>
@endsection
