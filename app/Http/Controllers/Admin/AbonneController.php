<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\LettreInformation;
use App\Models\Abonne;
use App\Models\Lettre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class AbonneController extends Controller
{
    public function index(Request $request)
    {
        $abonnes = Abonne::withCount('lettres')
            ->when($request->statut, fn ($q, $s) => $q->where('statut_Abo', $s))
            ->when($request->q, fn ($q, $t) => $q->where('email_Abo', 'like', "%$t%"))
            ->orderByDesc('dtInsc_Abo')->paginate(8)->withQueryString();

        return view('admin.abonnes.index', [
            'abonnes' => $abonnes,
            'nbActifs' => Abonne::where('statut_Abo', 'actif')->count(),
            'nbDesabonnes' => Abonne::where('statut_Abo', 'desabonne')->count(),
            'lettres' => Lettre::withCount('abonnes')->orderByDesc('dt_Lettre')->limit(5)->get(),
        ]);
    }

    public function toggle(Abonne $abonne)
    {
        $abonne->update(['statut_Abo' => $abonne->statut_Abo === 'actif' ? 'desabonne' : 'actif']);
        return back()->with('ok', 'Statut de l\'abonné modifié.');
    }

    public function destroy(Abonne $abonne)
    {
        $abonne->delete();
        return back()->with('ok', 'Abonné supprimé.');
    }

    /** Envoi d'une lettre d'information à tous les abonnés actifs (table Recevoir). */
    public function envoyer(Request $request)
    {
        $data = $request->validate(['objet_Lettre' => ['required', 'max:150'], 'cont_Lettre' => ['required']],
            [], ['objet_Lettre' => 'objet', 'cont_Lettre' => 'contenu']);

        $destinataires = Abonne::where('statut_Abo', 'actif')->get();
        DB::transaction(function () use ($data, $destinataires, $request) {
            $lettre = Lettre::create($data + ['dt_Lettre' => now(), 'id_User' => $request->user()->id_User]);
            foreach ($destinataires as $abo) {
                Mail::to($abo->email_Abo)->send(new LettreInformation($lettre));
                $lettre->abonnes()->attach($abo->id_Abo, ['dtEnvoi_Lettre' => now()]);
            }
        });

        return back()->with('ok', 'Lettre envoyée à '.$destinataires->count().' abonné(s).');
    }
}
