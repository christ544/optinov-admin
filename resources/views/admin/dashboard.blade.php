@extends('admin.layout')
@section('title', 'Tableau de bord')
@section('content')
<div class="head">
  <div>
    <div class="eyebrow">Vue d'ensemble</div>
    <h1>Bonjour, {{ auth()->user()->pn_User }}</h1>
    <p>Voici l'activité du site OPTINOV en un coup d'œil.</p>
  </div>
  <div class="actions">
    <a class="btn btn-ghost" href="{{ route('admin.articles.create') }}"><x-icon name="file" size="16"/>Nouvel article</a>
    <a class="btn btn-primary" href="{{ route('admin.realisations.create') }}"><x-icon name="plus" size="16"/>Nouvelle réalisation</a>
  </div>
</div>

<div class="kpis">
  <div class="card kpi"><div class="ic" style="background:#eef2fb;color:var(--navy-3)"><x-icon name="briefcase" size="22"/></div>
    <div><div class="v">{{ $stats['realisations'] }}</div><div class="l">Réalisations</div><div class="d"><b>{{ $stats['realisationsPubliees'] }}</b> publiées sur le site</div></div></div>
  <div class="card kpi"><div class="ic" style="background:var(--orange-l);color:var(--orange)"><x-icon name="file" size="22"/></div>
    <div><div class="v">{{ $stats['articles'] }}</div><div class="l">Articles du blog</div><div class="d"><b>{{ $stats['articlesPublies'] }}</b> publiés · {{ $stats['articles'] - $stats['articlesPublies'] }} brouillon(s)</div></div></div>
  <div class="card kpi"><div class="ic" style="background:#fdecec;color:#c0362c"><x-icon name="mail" size="22"/></div>
    <div><div class="v">{{ $stats['messages'] }}</div><div class="l">Messages de contact</div><div class="d"><b class="o">{{ $stats['nouveaux'] }}</b> nouveaux à traiter</div></div></div>
  <div class="card kpi"><div class="ic" style="background:var(--ok-l);color:var(--ok)"><x-icon name="users" size="22"/></div>
    <div><div class="v">{{ $stats['abonnes'] }}</div><div class="l">Abonnés actifs</div><div class="d"><b>{{ $stats['lettres'] }}</b> lettres envoyées</div></div></div>
</div>

<div class="grid-2">
  <div class="card">
    <div class="ch"><h2>Derniers messages reçus</h2><a class="more" href="{{ route('admin.messages.index') }}">Tout voir <x-icon name="arrow" size="15"/></a></div>
    <table class="t">
      <thead><tr><th>Expéditeur</th><th>Sujet</th><th>Reçu le</th><th>Statut</th></tr></thead>
      <tbody>
      @foreach($derniersMessages as $m)
        <tr>
          <td><div class="strong">{{ $m->nom_Msg }}</div><div class="sub">{{ $m->email_Msg ?: $m->tel_Msg }}</div></td>
          <td>{{ $m->sujet->lib_Sujet }}</td>
          <td class="sub">{{ $m->dt_Msg->format('d/m/Y H:i') }}</td>
          <td>@include('admin.messages._statut', ['s' => $m->stat_Msg])</td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>
  <div class="card">
    <div class="ch"><h2>Demandes par sujet</h2></div>
    <div class="cb">
      @php $max = max(1, $parSujet->max('n')); @endphp
      <div class="bars">
      @foreach($parSujet as $s)
        <div class="bar"><div class="lb"><span>{{ $s['lib'] }}</span><b>{{ $s['n'] }}</b></div><div class="tr"><i style="width:{{ round($s['n'] / $max * 100) }}%"></i></div></div>
      @endforeach
      </div>
      <div class="quick" style="margin-top:22px">
        <a href="{{ route('admin.abonnes.index') }}#lettre"><span class="ic"><x-icon name="send" size="17"/></span>Envoyer une lettre</a>
        <a href="{{ route('admin.messages.index', ['statut' => 'nouveau']) }}"><span class="ic"><x-icon name="mail" size="17"/></span>Traiter les messages</a>
      </div>
    </div>
  </div>
</div>

<div class="grid-2" style="grid-template-columns:1fr 1fr">
  <div class="card">
    <div class="ch"><h2>Réalisations récentes</h2><a class="more" href="{{ route('admin.realisations.index') }}">Gérer <x-icon name="arrow" size="15"/></a></div>
    @foreach($dernieresRealisations as $re)
      <div class="mini"><div class="thumb"></div><div><div class="t1">{{ $re->titre_Real }}</div><div class="t2">{{ $re->client->nom_Cli }} · {{ $re->dt_Real->format('d/m/Y') }}</div></div>
        <div class="r">@include('admin._pub', ['s' => $re->statut_Real])</div></div>
    @endforeach
  </div>
  <div class="card">
    <div class="ch"><h2>Articles récents</h2><a class="more" href="{{ route('admin.articles.index') }}">Gérer <x-icon name="arrow" size="15"/></a></div>
    @foreach($derniersArticles as $a)
      <div class="mini"><div class="thumb" style="background:linear-gradient(135deg,var(--orange),#f6b26b)"></div><div><div class="t1">{{ $a->titre_Art }}</div><div class="t2">{{ $a->categorie->lib_Cat }} · {{ $a->dt_Art->format('d/m/Y') }}</div></div>
        <div class="r">@include('admin._pub', ['s' => $a->statut_Art])</div></div>
    @endforeach
  </div>
</div>
@endsection
