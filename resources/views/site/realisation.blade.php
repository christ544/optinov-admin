@extends('site.layout')
@section('title', $real->titre_Real.' | OPTINOV')
@section('description', \Illuminate\Support\Str::limit($real->desc_Real ?? '', 155))
@php
    // Libellés repris de la page d'accueil (« Voir : le besoin », etc.)
    $roles = [1 => 'le besoin', 2 => 'la stratégie', 3 => 'les supports', 4 => 'la réalisation', 5 => 'le suivi', 6 => "l'accompagnement"];
    $suivies = $real->etapes->keyBy('id_Etape');
@endphp
@section('contenu')
<nav aria-label="Fil d'Ariane" class="breadcrumb"><div class="container"><ol><li><a href="{{ route('site.accueil') }}">Accueil</a></li><li><a href="{{ route('site.realisations') }}">Réalisations</a></li><li><span aria-current="page">{{ $real->titre_Real }}</span></li></ol></div></nav>
<section class="hero hero--page"><div class="container"><div data-reveal="">
    <span class="eyebrow">{{ $real->client->nom_Cli }}</span>
    <h1>{{ $real->titre_Real }}</h1>
    @if ($real->desc_Real)<p class="lead">{!! nl2br(e($real->desc_Real)) !!}</p>@endif
    <p class="meta"><time datetime="{{ $real->dt_Real->toDateString() }}">{{ $real->dt_Real->translatedFormat('F Y') }}</time></p>
    @if ($real->prestations->isNotEmpty())
        <ul class="tags">@foreach ($real->prestations as $p)<li class="tag">{{ $p->lib_Prest }}</li>@endforeach</ul>
    @endif
</div></div></section>
<section class="section"><div class="container" style="max-width:56rem">
    <div class="section-head center" data-reveal=""><span class="eyebrow">Notre méthode propriétaire</span><h2>La méthode <b class="vision-mot">V.I.S.I.O.N.</b> appliquée</h2></div>
    <ol class="vision-etude">
    @foreach ($etapes as $e)
        @php $s = $suivies->get($e->id_Etape); @endphp
        <li class="vision-etude__etape" @unless($s) data-absente="" @endunless>
            <span class="vision__lettre" aria-hidden="true">{{ mb_substr($e->lib_Etape, 0, 1) }}</span>
            <div>
                <h3>{{ $e->lib_Etape }} : {{ $roles[$e->ord_Etape] ?? '' }}</h3>
                @if ($s && $s->pivot->txt_Etape)<p>{!! nl2br(e($s->pivot->txt_Etape)) !!}</p>@endif
            </div>
        </li>
    @endforeach
    </ol>
</div></section>
@if ($autres->isNotEmpty())
<section class="section section--alt"><div class="container">
    <div class="section-head center" data-reveal=""><span class="eyebrow">Réalisations</span><h2>Des projets qui donnent vie aux ambitions de nos clients</h2></div>
    <div class="grid grid-3">@foreach ($autres as $real)@include('site.partials.carte-realisation')@endforeach</div>
</div></section>
@endif
<section class="section"><div class="container"><div class="cta-band" data-reveal=""><h2>Vous avez un projet similaire ?</h2><p class="lead">Décrivez-le en deux lignes. Nous vous dirons franchement si nous sommes les bons interlocuteurs.</p><div class="btn-group" style="margin-top:1.5rem"><a class="btn btn--wa" href="https://wa.me/2250173732421?text=Bonjour%20OPTINOV%2C%20je%20vous%20contacte%20au%20sujet%20de%20%3A%20un%20projet%20similaire%20%C3%A0%20vos%20r%C3%A9alisations." rel="noopener noreferrer" target="_blank">Écrire sur WhatsApp</a><a class="btn btn--gold" href="{{ route('site.page', 'contact') }}">Nous contacter</a></div></div></div></section>
@include('site.partials.wa-float', ['sujet' => 'vos réalisations.'])
@endsection
