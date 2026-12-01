@extends('admin.layout')
@section('title', $article->exists ? 'Modifier un article' : 'Nouvel article')
@section('content')
<div class="head">
  <div><div class="eyebrow">Blog</div><h1>{{ $article->exists ? 'Modifier l\'article' : 'Rédiger un article' }}</h1>
  <p>L'article sera visible sur la page Blog une fois publié.</p></div>
</div>
<form method="post" enctype="multipart/form-data" action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}">
  @csrf @if($article->exists) @method('put') @endif
  <div class="form-grid">
    <div class="card"><div class="cb">
      <div class="f"><label>Titre <span class="req">*</span></label>
        <input class="in" name="titre_Art" style="font-size:18px;font-weight:600;padding:12px 14px" value="{{ old('titre_Art', $article->titre_Art) }}" placeholder="Titre de l'article">
        @error('titre_Art')<div class="err">{{ $message }}</div>@enderror</div>
      <div class="f"><label>Contenu <span class="req">*</span></label>
        <div class="editor">
          <div class="tb">
            <button type="button" title="Titre"><x-icon name="heading" size="16"/></button>
            <button type="button" title="Gras"><x-icon name="bold" size="16"/></button>
            <button type="button" title="Italique"><x-icon name="italic" size="16"/></button>
            <span class="sep"></span>
            <button type="button" title="Liste"><x-icon name="list" size="16"/></button>
            <button type="button" title="Lien"><x-icon name="link" size="16"/></button>
            <button type="button" title="Image"><x-icon name="image" size="16"/></button>
          </div>
          <textarea class="in" name="cont_Art" id="cont" placeholder="Rédigez votre article…">{{ old('cont_Art', $article->cont_Art) }}</textarea>
          <div class="foot"><span id="nb">0 mot</span><span>Enregistrement automatique du brouillon</span></div>
        </div>
        @error('cont_Art')<div class="err">{{ $message }}</div>@enderror</div>
    </div></div>

    <div style="display:grid;gap:22px">
      <div class="card"><div class="ch"><h2>Publication</h2></div><div class="cb">
        <div class="f"><label>Statut</label>
          <div class="radio-row">
            <label><input type="radio" name="statut_Art" value="brouillon" @checked(old('statut_Art', $article->statut_Art) === 'brouillon')>Brouillon</label>
            <label><input type="radio" name="statut_Art" value="publie" @checked(old('statut_Art', $article->statut_Art) === 'publie')>Publié</label>
          </div></div>
        <div class="f"><label>Date de publication <span class="req">*</span></label>
          <input class="in" type="date" name="dt_Art" value="{{ old('dt_Art', $article->dt_Art?->format('Y-m-d')) }}"></div>
        <div class="f"><label>Catégorie <span class="req">*</span></label>
          <select class="in" name="id_Cat"><option value="">Choisir une catégorie</option>
            @foreach($categories as $c)<option value="{{ $c->id_Cat }}" @selected(old('id_Cat', $article->id_Cat) == $c->id_Cat)>{{ $c->lib_Cat }}</option>@endforeach
          </select>@error('id_Cat')<div class="err">{{ $message }}</div>@enderror</div>
      </div>
      <div class="sticky-actions"><a class="btn btn-ghost" href="{{ route('admin.articles.index') }}">Annuler</a><button class="btn btn-primary"><x-icon name="check" size="16"/>Enregistrer</button></div>
      </div>
      <div class="card"><div class="ch"><h2>Image à la une</h2></div><div class="cb">
        <label class="drop" style="display:block;cursor:pointer"><div class="ic"><x-icon name="image" size="20"/></div>
          <b>Importer une image</b><br><small>Format paysage recommandé (1200 × 630)</small>
          <input type="file" name="img" accept="image/*" hidden></label>
      </div></div>
    </div>
  </div>
</form>
<script>
const t=document.getElementById('cont'),n=document.getElementById('nb');
const c=()=>{const w=t.value.trim()?t.value.trim().split(/\s+/).length:0;n.textContent=w+(w>1?' mots':' mot')+' · lecture '+Math.max(1,Math.round(w/200))+' min'};
t.addEventListener('input',c);c();
</script>
@endsection
