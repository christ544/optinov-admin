<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Categorie;
use App\Models\Client;
use App\Models\Etape;
use App\Models\Realisation;
use Illuminate\Support\Str;

/**
 * Site vitrine public d'OPTINOV.
 * Les pages éditoriales reprennent mot pour mot les textes du site d'origine ;
 * les réalisations, articles, clients et étapes V.I.S.I.O.N. sont lus dans les
 * tables du MPD (realisation, client, porter, decrire, etape, article, categorie).
 */
class SiteController extends Controller
{
    /** Pages au contenu fixe : URL => vue */
    public const PAGES = [
        'a-propos' => 'a-propos',
        'services' => 'services',
        'services/communication-visuelle' => 'services-communication-visuelle',
        'services/communication-digitale' => 'services-communication-digitale',
        'services/marketing-strategie' => 'services-marketing-strategie',
        'services/automatisation-ia' => 'services-automatisation-ia',
        'services/photo-video' => 'services-photo-video',
        'solutions' => 'solutions',
        'solutions/pros-cards' => 'solutions-pros-cards',
        'contact' => 'contact',
        'faq' => 'faq',
        'mentions-legales' => 'mentions-legales',
        'politique-de-confidentialite' => 'politique-de-confidentialite',
    ];

    /** Identifiants d'URL des catégories du blog (repris du site d'origine) */
    public const SLUGS_CATEGORIES = [
        'Communication & branding' => 'branding',
        'Marketing digital' => 'marketing-digital',
        'Intelligence artificielle & automatisation' => 'ia',
        'Carte de visite digitale & networking' => 'carte-digitale',
        'Coulisses & actualités' => 'agence',
    ];

    public function accueil()
    {
        return view('site.pages.accueil', [
            'realisations' => $this->realisationsPubliees()->take(3)->get(),
            'clients' => Client::whereHas('realisations', fn ($q) => $q->where('statut_Real', 'publie'))
                ->orderBy('nom_Cli')->get(),
        ]);
    }

    public function page(string $chemin)
    {
        abort_unless(isset(self::PAGES[$chemin]), 404);
        return view('site.pages.'.self::PAGES[$chemin]);
    }

    public function realisations()
    {
        return view('site.pages.realisations', ['realisations' => $this->realisationsPubliees()->get()]);
    }

    public function realisation(string $id, ?string $slug = null)
    {
        $real = $this->realisationsPubliees()->with(['etapes' => fn ($q) => $q->orderBy('ord_Etape')])->findOrFail($id);
        if ($slug !== self::slug($real->titre_Real)) {
            return redirect()->route('site.realisation', [$real->id_Real, self::slug($real->titre_Real)], 301);
        }
        return view('site.realisation', [
            'real' => $real,
            'etapes' => Etape::orderBy('ord_Etape')->get(),
            'autres' => $this->realisationsPubliees()->where('id_Real', '!=', $real->id_Real)->take(3)->get(),
        ]);
    }

    public function blog()
    {
        $categories = Categorie::orderBy('id_Cat')->get();
        $active = $categories->first(fn ($c) => self::slugCategorie($c) === request('categorie'));
        $articles = Article::with('categorie')->where('statut_Art', 'publie')
            ->when($active, fn ($q) => $q->where('id_Cat', $active->id_Cat))
            ->orderByDesc('dt_Art')->get();
        return view('site.pages.blog', compact('categories', 'active', 'articles'));
    }

    public function article(string $id, ?string $slug = null)
    {
        $art = Article::with(['categorie', 'auteur'])->where('statut_Art', 'publie')->findOrFail($id);
        if ($slug !== self::slug($art->titre_Art)) {
            return redirect()->route('site.article', [$art->id_Art, self::slug($art->titre_Art)], 301);
        }
        $autres = Article::with('categorie')->where('statut_Art', 'publie')->where('id_Art', '!=', $art->id_Art)
            ->orderByDesc('dt_Art')->take(3)->get();
        return view('site.article', compact('art', 'autres'));
    }

    private function realisationsPubliees()
    {
        return Realisation::with(['client', 'prestations.domaine'])->where('statut_Real', 'publie')->orderByDesc('dt_Real');
    }

    public static function slug(string $titre): string
    {
        return Str::slug($titre) ?: 'detail';
    }

    public static function slugCategorie(Categorie $c): string
    {
        return self::SLUGS_CATEGORIES[$c->lib_Cat] ?? Str::slug($c->lib_Cat);
    }
}
