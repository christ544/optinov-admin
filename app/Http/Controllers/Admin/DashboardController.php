<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Abonne;
use App\Models\Article;
use App\Models\Lettre;
use App\Models\Message;
use App\Models\Realisation;
use App\Models\Sujet;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'realisations' => Realisation::count(),
            'realisationsPubliees' => Realisation::where('statut_Real', 'publie')->count(),
            'articles' => Article::count(),
            'articlesPublies' => Article::where('statut_Art', 'publie')->count(),
            'messages' => Message::count(),
            'nouveaux' => Message::where('stat_Msg', 'nouveau')->count(),
            'abonnes' => Abonne::where('statut_Abo', 'actif')->count(),
            'lettres' => Lettre::count(),
        ];

        $parSujet = Sujet::withCount('messages')->get()->map(fn ($s) => ['lib' => $s->lib_Sujet, 'n' => $s->messages_count]);
        $derniersMessages = Message::with('sujet')->orderByDesc('dt_Msg')->limit(5)->get();
        $derniersArticles = Article::with('categorie')->orderByDesc('dt_Art')->limit(4)->get();
        $dernieresRealisations = Realisation::with('client')->orderByDesc('dt_Real')->limit(4)->get();

        return view('admin.dashboard', compact('stats', 'parSujet', 'derniersMessages', 'derniersArticles', 'dernieresRealisations'));
    }
}
