<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Domaine;
use App\Models\Etape;
use App\Models\Realisation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RealisationController extends Controller
{
    public function index(Request $request)
    {
        $realisations = Realisation::with(['client', 'prestations'])
            ->when($request->statut, fn ($q, $s) => $q->where('statut_Real', $s))
            ->when($request->q, fn ($q, $t) => $q->where('titre_Real', 'like', "%$t%"))
            ->orderByDesc('dt_Real')->paginate(10)->withQueryString();

        return view('admin.realisations.index', compact('realisations'));
    }

    public function create()
    {
        return view('admin.realisations.form', $this->formData(new Realisation(['dt_Real' => now(), 'statut_Real' => 'brouillon'])));
    }

    public function store(Request $request)
    {
        $real = new Realisation(['id_User' => $request->user()->id_User]);
        $this->save($request, $real);
        return redirect()->route('admin.realisations.index')->with('ok', 'Réalisation enregistrée.');
    }

    public function edit(Realisation $realisation)
    {
        return view('admin.realisations.form', $this->formData($realisation));
    }

    public function update(Request $request, Realisation $realisation)
    {
        $this->save($request, $realisation);
        return redirect()->route('admin.realisations.index')->with('ok', 'Réalisation mise à jour.');
    }

    public function destroy(Realisation $realisation)
    {
        $realisation->delete();
        return back()->with('ok', 'Réalisation supprimée.');
    }

    private function formData(Realisation $real): array
    {
        return [
            'real' => $real,
            'clients' => Client::orderBy('nom_Cli')->get(),
            'domaines' => Domaine::with('prestations')->get(),
            'etapes' => Etape::orderBy('ord_Etape')->get(),
            'prestSel' => $real->exists ? $real->prestations->pluck('id_Prest')->all() : [],
            'txtEtapes' => $real->exists ? $real->etapes->pluck('pivot.txt_Etape', 'id_Etape')->all() : [],
        ];
    }

    private function save(Request $request, Realisation $real): void
    {
        $data = $request->validate([
            'titre_Real' => ['required', 'max:120'],
            'id_Cli' => ['required', 'exists:client,id_Cli'],
            'dt_Real' => ['required', 'date'],
            'statut_Real' => ['required', 'in:brouillon,publie'],
            'desc_Real' => ['nullable'],
            'img' => ['nullable', 'image', 'max:4096'],
            'prestations' => ['required', 'array', 'min:1'],
            'prestations.*' => ['exists:prestation,id_Prest'],
            'etapes' => ['array'],
        ], [], ['titre_Real' => 'titre', 'id_Cli' => 'client', 'prestations' => 'prestations']);

        DB::transaction(function () use ($request, $real, $data) {
            if ($request->hasFile('img')) {
                $real->img_Real = $request->file('img')->store('realisations', 'public');
            }
            $real->fill(collect($data)->only(['titre_Real', 'id_Cli', 'dt_Real', 'statut_Real', 'desc_Real'])->all())->save();
            $real->prestations()->sync($data['prestations']);
            $real->etapes()->sync(collect($request->input('etapes', []))
                ->map(fn ($txt) => ['txt_Etape' => $txt])->all());
        });
    }
}
