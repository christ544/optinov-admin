@extends('admin.layout')
@section('title', 'Abonnés & lettre')
@section('content')
<div class="head">
  <div><h1>Abonnés &amp; lettre d'information</h1><p>Inscrits via le formulaire du pied de page du site. Une lettre par mois.</p></div>
  <div class="actions"><a class="btn btn-ghost" href="#"><x-icon name="download" size="16"/>Exporter (CSV)</a></div>
</div>
<div class="stats3">
  <div class="card kpi"><div class="ic" style="background:var(--ok-l);color:var(--ok)"><x-icon name="users" size="22"/></div><div><div class="v">{{ $nbActifs }}</div><div class="l">Abonnés actifs</div></div></div>
  <div class="card kpi"><div class="ic" style="background:var(--grey-l);color:#5b6476"><x-icon name="logout" size="22"/></div><div><div class="v">{{ $nbDesabonnes }}</div><div class="l">Désabonnés</div></div></div>
  <div class="card kpi"><div class="ic" style="background:var(--orange-l);color:var(--orange)"><x-icon name="send" size="22"/></div><div><div class="v">{{ $lettres->count() }}</div><div class="l">Lettres envoyées</div><div class="d">Dernière : {{ $lettres->first()?->dt_Lettre->format('d/m/Y') ?? '—' }}</div></div></div>
</div>
<div class="grid-2" style="grid-template-columns:1.2fr 1fr;align-items:start">
  <div class="card">
    <form class="toolbar">
      <div class="tabs">
        <a href="?" class="{{ !request('statut') ? 'on' : '' }}">Tous</a>
        <a href="?statut=actif" class="{{ request('statut') === 'actif' ? 'on' : '' }}">Actifs</a>
        <a href="?statut=desabonne" class="{{ request('statut') === 'desabonne' ? 'on' : '' }}">Désabonnés</a>
      </div>
      <label class="field-s" style="margin-left:auto"><x-icon name="search" size="16"/><input name="q" value="{{ request('q') }}" placeholder="Rechercher un e-mail"></label>
    </form>
    <table class="t">
      <thead><tr><th>E-mail</th><th>Inscription</th><th>Lettres reçues</th><th>Statut</th><th></th></tr></thead>
      <tbody>
      @foreach($abonnes as $a)
        <tr>
          <td class="strong" style="white-space:nowrap">{{ $a->email_Abo }}</td>
          <td class="sub">{{ $a->dtInsc_Abo->format('d/m/Y') }}</td>
          <td>{{ $a->lettres_count }}</td>
          <td>@if($a->statut_Abo === 'actif')<span class="pill ok">Actif</span>@else<span class="pill grey">Désabonné</span>@endif</td>
          <td style="white-space:nowrap"><form method="post" action="{{ route('admin.abonnes.toggle', $a) }}" style="display:inline">@csrf @method('patch')<button class="icon-act" title="Changer le statut"><x-icon name="edit" size="16"/></button></form>
            <form method="post" action="{{ route('admin.abonnes.destroy', $a) }}" style="display:inline" onsubmit="return confirm('Supprimer cet abonné ?')">@csrf @method('delete')<button class="icon-act danger" title="Supprimer"><x-icon name="trash" size="16"/></button></form></td>
        </tr>
      @endforeach
      </tbody>
    </table>
    <div class="pager"><span>{{ $abonnes->total() }} abonné(s)</span><span>Page {{ $abonnes->currentPage() }} / {{ $abonnes->lastPage() }}</span></div>
  </div>

  <div style="display:grid;gap:22px">
    <form class="card" id="lettre" method="post" action="{{ route('admin.lettres.store') }}">
      @csrf
      <div class="ch"><h2>Nouvelle lettre d'information</h2></div>
      <div class="cb">
        <div class="f"><label>Objet <span class="req">*</span></label><input class="in" name="objet_Lettre" value="{{ old('objet_Lettre', 'Octobre 2025 — Préparer les fêtes') }}">@error('objet_Lettre')<div class="err">{{ $message }}</div>@enderror</div>
        <div class="f"><label>Contenu <span class="req">*</span></label><textarea class="in" name="cont_Lettre" rows="6">{{ old('cont_Lettre', "Bonjour,\n\nLes fêtes de fin d'année approchent : c'est le moment de préparer vos campagnes. Dans cette lettre, nos 3 conseils pour une communication efficace…\n\nL'équipe OPTINOV") }}</textarea>@error('cont_Lettre')<div class="err">{{ $message }}</div>@enderror</div>
        <div class="hint" style="display:flex;gap:6px;align-items:center;color:var(--muted)"><x-icon name="users" size="15"/>Sera envoyée à <b style="color:var(--navy)">{{ $nbActifs }} abonnés actifs</b></div>
      </div>
      <div class="sticky-actions"><button class="btn btn-ghost" type="button">Aperçu</button><button class="btn btn-primary" onclick="return confirm('Envoyer la lettre à {{ $nbActifs }} abonnés ?')"><x-icon name="send" size="16"/>Envoyer la lettre</button></div>
    </form>
    <div class="card">
      <div class="ch"><h2>Historique des envois</h2></div>
      @foreach($lettres as $l)
        <div class="mini"><div class="ic" style="width:34px;height:34px;border-radius:9px;background:#eef2fb;color:var(--navy-3);display:grid;place-items:center"><x-icon name="mail" size="16"/></div>
          <div><div class="t1">{{ $l->objet_Lettre }}</div><div class="t2">{{ $l->dt_Lettre->format('d/m/Y') }} · {{ $l->abonnes_count }} destinataires</div></div></div>
      @endforeach
    </div>
  </div>
</div>
@endsection
