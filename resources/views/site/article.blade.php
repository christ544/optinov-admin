@extends('site.layout')
@section('title', $art->titre_Art.' | OPTINOV')
@section('description', \Illuminate\Support\Str::limit(strip_tags($art->cont_Art), 155))
@section('contenu')
<nav aria-label="Fil d'Ariane" class="breadcrumb"><div class="container"><ol><li><a href="{{ route('site.accueil') }}">Accueil</a></li><li><a href="{{ route('site.blog') }}">Blog</a></li><li><span aria-current="page">{{ $art->titre_Art }}</span></li></ol></div></nav>
<article>
<section class="hero hero--page"><div class="container" style="max-width:48rem"><div data-reveal="">
    <a class="eyebrow" href="{{ route('site.blog', ['categorie' => \App\Http\Controllers\SiteController::slugCategorie($art->categorie)]) }}">{{ $art->categorie->lib_Cat }}</a>
    <h1>{{ $art->titre_Art }}</h1>
    <p class="meta"><time datetime="{{ $art->dt_Art->toDateString() }}">{{ $art->dt_Art->translatedFormat('j F Y') }}</time>@if ($art->auteur)<span>{{ $art->auteur->pn_User }} {{ $art->auteur->nom_User }}</span>@endif</p>
</div></div></section>
<section class="section" style="padding-top:0"><div class="container prose" style="max-width:48rem">
    @foreach (preg_split("/\R{2,}/", trim($art->cont_Art)) as $para)<p>{!! nl2br(e($para)) !!}</p>@endforeach
</div></section>
</article>
@if ($autres->isNotEmpty())
<section class="section section--alt"><div class="container">
    <div class="section-head center" data-reveal=""><span class="eyebrow">Le blog</span><h2>Ce que nous apprenons, nous l'écrivons</h2></div>
    <div class="grid grid-3">@foreach ($autres as $art)@include('site.partials.carte-article')@endforeach</div>
</div></section>
@endif
<section class="section"><div class="container" style="max-width:44rem;text-align:center"><div data-reveal=""><span class="eyebrow">Newsletter</span><h2>Un e-mail par mois, pas davantage</h2><p class="lead">Nos analyses sur la communication et le digital, sans promotion déguisée. Le formulaire est en pied de page.</p></div></div></section>
@include('site.partials.wa-float', ['sujet' => 'un article du blog.'])
@endsection
