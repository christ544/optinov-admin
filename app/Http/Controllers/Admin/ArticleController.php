<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Categorie;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $articles = Article::with(['categorie', 'auteur'])
            ->when($request->statut, fn ($q, $s) => $q->where('statut_Art', $s))
            ->when($request->q, fn ($q, $t) => $q->where('titre_Art', 'like', "%$t%"))
            ->orderByDesc('dt_Art')->paginate(10)->withQueryString();

        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        $article = new Article(['dt_Art' => now(), 'statut_Art' => 'brouillon']);
        return view('admin.articles.form', ['article' => $article, 'categories' => Categorie::all()]);
    }

    public function store(Request $request)
    {
        $this->save($request, new Article(['id_User' => $request->user()->id_User]));
        return redirect()->route('admin.articles.index')->with('ok', 'Article enregistré.');
    }

    public function edit(Article $article)
    {
        return view('admin.articles.form', ['article' => $article, 'categories' => Categorie::all()]);
    }

    public function update(Request $request, Article $article)
    {
        $this->save($request, $article);
        return redirect()->route('admin.articles.index')->with('ok', 'Article mis à jour.');
    }

    public function destroy(Article $article)
    {
        $article->delete();
        return back()->with('ok', 'Article supprimé.');
    }

    private function save(Request $request, Article $article): void
    {
        $data = $request->validate([
            'titre_Art' => ['required', 'max:150'],
            'id_Cat' => ['required', 'exists:categorie,id_Cat'],
            'dt_Art' => ['required', 'date'],
            'statut_Art' => ['required', 'in:brouillon,publie'],
            'cont_Art' => ['required'],
            'img' => ['nullable', 'image', 'max:4096'],
        ], [], ['titre_Art' => 'titre', 'id_Cat' => 'catégorie', 'cont_Art' => 'contenu']);

        if ($request->hasFile('img')) {
            $article->img_Art = $request->file('img')->store('articles', 'public');
        }
        unset($data['img']);
        $article->fill($data)->save();
    }
}
