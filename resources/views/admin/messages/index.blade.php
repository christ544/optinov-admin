@extends('admin.layout')
@section('title', 'Messages de contact')
@section('content')
<div class="head">
  <div><h1>Messages de contact</h1><p>Demandes reçues via le formulaire de contact du site.</p></div>
</div>
<div class="inbox">
  <div class="card">
    <form class="toolbar" style="flex-wrap:wrap">
      <div class="tabs">
        <a href="?" class="{{ !request('statut') ? 'on' : '' }}">Tous<em>{{ $compteurs->sum() }}</em></a>
        @foreach($statuts as $k => $lib)
          <a href="?statut={{ $k }}" class="{{ request('statut') === $k ? 'on' : '' }}">{{ $lib }}<em>{{ $compteurs[$k] ?? 0 }}</em></a>
        @endforeach
      </div>
    </form>
    <table class="t">
      <thead><tr><th>Expéditeur</th><th>Sujet</th><th>Reçu le</th><th>Statut</th></tr></thead>
      <tbody>
      @foreach($messages as $m)
        <tr class="{{ $selection && $selection->id_Msg === $m->id_Msg ? 'sel' : '' }} {{ $m->stat_Msg === 'nouveau' ? 'unread' : '' }}" style="cursor:pointer" onclick="location='{{ route('admin.messages.show', $m) }}'">
          <td><div class="strong">{{ $m->nom_Msg }}</div><div class="sub">{{ \Illuminate\Support\Str::limit($m->cont_Msg, 42) }}</div></td>
          <td>{{ $m->sujet->lib_Sujet }}</td>
          <td class="sub">{{ $m->dt_Msg->format('d/m/Y') }}<br>{{ $m->dt_Msg->format('H:i') }}</td>
          <td>@include('admin.messages._statut', ['s' => $m->stat_Msg])</td>
        </tr>
      @endforeach
      </tbody>
    </table>
    <div class="pager"><span>{{ $messages->total() }} message(s)</span><span>Page {{ $messages->currentPage() }} / {{ $messages->lastPage() }}</span></div>
  </div>

  @if($selection)
  <div class="card msg-detail">
    <div class="ch"><h2>Détail du message</h2><span style="margin-left:auto">@include('admin.messages._statut', ['s' => $selection->stat_Msg])</span></div>
    <div class="cb">
      <div class="who"><div class="avatar" style="width:44px;height:44px">{{ mb_substr($selection->nom_Msg, 0, 1) }}</div>
        <div><div style="font-weight:650;font-size:16px;color:var(--navy)">{{ $selection->nom_Msg }}</div><div class="sub" style="color:var(--muted)">{{ $selection->email_Msg ?: $selection->tel_Msg }}</div></div></div>
      <div class="meta">
        <span>Sujet</span><b>{{ $selection->sujet->lib_Sujet }}</b>
        <span>Téléphone</span><b>{{ $selection->tel_Msg ?? '—' }}</b>
        <span>Reçu le</span><b>{{ $selection->dt_Msg->locale('fr')->isoFormat('D MMMM YYYY [à] HH:mm') }}</b>
        <span>Pris en charge par</span><b>{{ $selection->responsable?->nom_complet ?? 'Non attribué' }}</b>
      </div>
      <div class="body">{{ $selection->cont_Msg }}</div>
      <form method="post" action="{{ route('admin.messages.update', $selection) }}" style="margin-top:20px">
        @csrf @method('patch')
        <div class="row2">
          <div class="f"><label>Statut</label><select class="in" name="stat_Msg">@foreach($statuts as $k => $lib)<option value="{{ $k }}" @selected($selection->stat_Msg === $k)>{{ $lib }}</option>@endforeach</select></div>
          <div class="f"><label>Responsable</label><select class="in" name="id_User"><option value="">Non attribué</option>@foreach($utilisateurs as $u)<option value="{{ $u->id_User }}" @selected($selection->id_User === $u->id_User)>{{ $u->nom_complet }}</option>@endforeach</select></div>
        </div>
        <div style="display:flex;gap:10px">
          <a class="btn btn-dark" href="{{ $selection->email_Msg ? 'mailto:'.$selection->email_Msg.'?subject=Re : '.$selection->sujet->lib_Sujet : 'tel:'.preg_replace('/\s+/', '', $selection->tel_Msg) }}"><x-icon name="reply" size="16"/>Répondre</a>
          @if($selection->tel_Msg)<a class="btn btn-ghost" href="https://wa.me/{{ preg_replace('/\D/', '', $selection->tel_Msg) }}" target="_blank"><x-icon name="phone" size="16"/>WhatsApp</a>@endif
          <button class="btn btn-primary" style="margin-left:auto"><x-icon name="check" size="16"/>Mettre à jour</button>
        </div>
      </form>
    </div>
  </div>
  @endif
</div>
@endsection
