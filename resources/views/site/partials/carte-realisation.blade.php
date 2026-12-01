{{-- Carte d'une réalisation (tables REALISATION, CLIENT, PORTER, PRESTATION) --}}
<article class="card card--project" data-reveal="">
  <div class="card__body">
    <p class="meta"><span>{{ $real->client->nom_Cli }}</span><span>{{ $real->dt_Real->translatedFormat('F Y') }}</span></p>
    <h3><a href="{{ route('site.realisation', [$real->id_Real, \App\Http\Controllers\SiteController::slug($real->titre_Real)]) }}">{{ $real->titre_Real }}</a></h3>
    @if ($real->desc_Real)<p>{{ \Illuminate\Support\Str::limit($real->desc_Real, 160) }}</p>@endif
    @if ($real->prestations->isNotEmpty())
        <ul class="tags">@foreach ($real->prestations as $p)<li class="tag">{{ $p->lib_Prest }}</li>@endforeach</ul>
    @endif
    <span class="link-arrow">En savoir plus<span class="sr-only"> — {{ $real->titre_Real }}</span></span>
  </div>
</article>
