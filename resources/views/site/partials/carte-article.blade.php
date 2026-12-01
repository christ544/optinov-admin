{{-- Carte d'un article du blog (tables ARTICLE, CATEGORIE) --}}
<article class="card card--project" data-reveal="">
  <div class="card__body">
    <p class="meta"><span>{{ $art->categorie->lib_Cat }}</span><time datetime="{{ $art->dt_Art->toDateString() }}">{{ $art->dt_Art->translatedFormat('j F Y') }}</time></p>
    <h3><a href="{{ route('site.article', [$art->id_Art, \App\Http\Controllers\SiteController::slug($art->titre_Art)]) }}">{{ $art->titre_Art }}</a></h3>
    <p>{{ \Illuminate\Support\Str::limit(strip_tags($art->cont_Art), 150) }}</p>
    <span class="link-arrow">En savoir plus<span class="sr-only"> — {{ $art->titre_Art }}</span></span>
  </div>
</article>
