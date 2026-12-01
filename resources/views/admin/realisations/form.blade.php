@extends('admin.layout')
@section('title', $real->exists ? 'Modifier une réalisation' : 'Nouvelle réalisation')
@section('content')
<div class="head">
  <div><div class="eyebrow">Réalisations</div><h1>{{ $real->exists ? 'Modifier la réalisation' : 'Ajouter une réalisation' }}</h1>
  <p>Présentez le projet, le client et le déroulé selon la méthode V.I.S.I.O.N.</p></div>
</div>
<form method="post" enctype="multipart/form-data" action="{{ $real->exists ? route('admin.realisations.update', $real) : route('admin.realisations.store') }}">
  @csrf @if($real->exists) @method('put') @endif
  <div class="form-grid">
    <div style="display:grid;gap:22px">
      <div class="card"><div class="ch"><h2>Informations générales</h2></div><div class="cb">
        <div class="f"><label>Titre de la réalisation <span class="req">*</span></label>
          <input class="in" name="titre_Real" value="{{ old('titre_Real', $real->titre_Real) }}" placeholder="Ex. : Refonte de l'identité visuelle de…">
          @error('titre_Real')<div class="err">{{ $message }}</div>@enderror</div>
        <div class="row2">
          <div class="f"><label>Client <span class="req">*</span></label>
            <select class="in" name="id_Cli"><option value="">Choisir un client</option>
              @foreach($clients as $c)<option value="{{ $c->id_Cli }}" @selected(old('id_Cli', $real->id_Cli) == $c->id_Cli)>{{ $c->nom_Cli }}</option>@endforeach
            </select>@error('id_Cli')<div class="err">{{ $message }}</div>@enderror</div>
          <div class="f"><label>Date de réalisation <span class="req">*</span></label>
            <input class="in" type="date" name="dt_Real" value="{{ old('dt_Real', $real->dt_Real?->format('Y-m-d')) }}"></div>
        </div>
        <div class="f"><label>Description du projet</label>
          <textarea class="in" name="desc_Real" rows="4" placeholder="Contexte, besoin du client et résultats obtenus…">{{ old('desc_Real', $real->desc_Real) }}</textarea></div>
      </div></div>

      <div class="card"><div class="ch"><h2>Déroulé selon la méthode V.I.S.I.O.N.</h2></div><div class="cb vision">
        @foreach($etapes as $e)
          <div class="vstep"><div class="l {{ $loop->even ? 'o' : '' }}">{{ mb_substr($e->lib_Etape, 0, 1) }}</div>
            <div><b>{{ $e->ord_Etape }}. {{ $e->lib_Etape }}</b>
            <textarea class="in" name="etapes[{{ $e->id_Etape }}]" rows="1" placeholder="Ce qui a été fait à cette étape…">{{ old('etapes.'.$e->id_Etape, $txtEtapes[$e->id_Etape] ?? '') }}</textarea></div></div>
        @endforeach
      </div></div>
    </div>

    <div style="display:grid;gap:22px">
      <div class="card"><div class="ch"><h2>Publication</h2></div><div class="cb">
        <div class="f"><label>Statut</label>
          <div class="radio-row">
            <label><input type="radio" name="statut_Real" value="brouillon" @checked(old('statut_Real', $real->statut_Real) === 'brouillon')>Brouillon</label>
            <label><input type="radio" name="statut_Real" value="publie" @checked(old('statut_Real', $real->statut_Real) === 'publie')>Publié</label>
          </div></div>
        <div class="f"><label>Image de couverture</label>
          <label class="drop" style="display:block;cursor:pointer;font-weight:400"><div class="ic"><x-icon name="upload" size="20"/></div>
            <b>Cliquez pour importer</b> ou glissez une image<br><small>JPG, PNG ou WebP · 4 Mo max.</small>
            <input type="file" name="img" accept="image/*" hidden></label></div>
      </div>
      <div class="sticky-actions"><a class="btn btn-ghost" href="{{ route('admin.realisations.index') }}">Annuler</a><button class="btn btn-primary"><x-icon name="check" size="16"/>Enregistrer</button></div>
      </div>

      <div class="card"><div class="ch"><h2>Prestations réalisées <span class="req" style="color:#d92d20">*</span></h2></div><div class="cb">
        <div class="checks">
        @foreach($domaines as $d)
          <div class="dom">{{ $d->lib_Dom }}</div>
          @foreach($d->prestations as $p)
            <label class="chk"><input type="checkbox" name="prestations[]" value="{{ $p->id_Prest }}" @checked(in_array($p->id_Prest, old('prestations', $prestSel)))>{{ $p->lib_Prest }}</label>
          @endforeach
        @endforeach
        </div>@error('prestations')<div class="err">{{ $message }}</div>@enderror
      </div></div>
    </div>
  </div>
</form>
@endsection
