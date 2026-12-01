<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Domaine;
use App\Models\Temoignage;
use App\Models\Utilisateur;

/** Listes de consultation des données de référence. */
class ReferentielController extends Controller
{
    public function prestations()
    {
        $rows = Domaine::with('prestations.offres')->get()->flatMap(fn ($d) => $d->prestations->map(fn ($p) => [
            $p->lib_Prest, $d->lib_Dom, $p->offres->count() ? $p->offres->count().' offre(s)' : '—',
        ]));
        return view('admin.liste', ['titre' => 'Prestations', 'colonnes' => ['Prestation', 'Domaine', 'Offres'], 'rows' => $rows]);
    }

    public function clients()
    {
        $rows = Client::withCount(['realisations', 'temoignages'])->orderBy('nom_Cli')->get()
            ->map(fn ($c) => [$c->nom_Cli, $c->realisations_count, $c->temoignages_count]);
        return view('admin.liste', ['titre' => 'Clients', 'colonnes' => ['Client', 'Réalisations', 'Témoignages'], 'rows' => $rows]);
    }

    public function temoignages()
    {
        $rows = Temoignage::with('client')->orderByDesc('dt_Tem')->get()
            ->map(fn ($t) => ['« '.$t->cont_Tem.' »', $t->auteur_Tem.' — '.$t->fonct_Tem, $t->client->nom_Cli, $t->dt_Tem->format('d/m/Y')]);
        return view('admin.liste', ['titre' => 'Témoignages', 'colonnes' => ['Témoignage', 'Auteur', 'Client', 'Date'], 'rows' => $rows]);
    }

    public function utilisateurs()
    {
        $rows = Utilisateur::with('role')->get()->map(fn ($u) => [$u->nom_complet, $u->email_User, $u->tel_User, $u->role->lib_Role]);
        return view('admin.liste', ['titre' => 'Utilisateurs', 'colonnes' => ['Nom', 'E-mail', 'Téléphone', 'Rôle'], 'rows' => $rows]);
    }
}
