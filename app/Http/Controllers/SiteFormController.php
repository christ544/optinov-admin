<?php

namespace App\Http\Controllers;

use App\Models\Abonne;
use App\Models\Message;
use App\Models\Sujet;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Formulaires du site public.
 * Toutes les demandes (contact, rappel, devis) sont enregistrées dans la table MESSAGE
 * avec leur SUJET ; l'inscription à la lettre d'information alimente la table ABONNE.
 */
class SiteFormController extends Controller
{
    private const SUJETS_CONTACT = ['Demande de devis', 'Question sur un service', 'PROS.CARDS', 'Partenariat', 'Autre'];

    /** Libellé affiché sur le site => libellé de la table SUJET */
    private const ALIAS_SUJETS = ['PROS.CARDS' => 'Carte PROS.CARDS'];

    private const SERVICES = [
        'communication-visuelle' => 'Communication visuelle', 'communication-digitale' => 'Communication digitale',
        'marketing-strategie' => 'Marketing & stratégie', 'automatisation-ia' => 'Performance & automatisation',
        'photo-video' => 'Photo & Vidéo Corporate',
    ];

    private const CONFIRMATIONS = [
        'contact' => 'Nous revenons vers vous sous 24 h ouvrées.',
        'rappel-rapide' => 'Nous revenons vers vous sous 24 h ouvrées.',
        'devis-flotte' => 'Un conseiller PROS.CARDS vous contacte sous 24 h ouvrées.',
        'devis-service' => 'Un chef de projet vous rappelle sous 24 h ouvrées.',
        'rappel' => 'Nous vous appelons sur le créneau demandé.',
    ];

    public function envoyer(Request $request, string $type)
    {
        abort_unless($type === 'newsletter' || isset(self::CONFIRMATIONS[$type]), 404);

        // Champ piège anti-spam : un robot le remplit, on fait comme si tout allait bien.
        if (filled($request->input('site_web'))) {
            return $this->reponse($request, $type);
        }

        if ($type === 'newsletter') {
            $d = $this->valider($request, ['email' => ['required', 'email', 'max:100']]);
            Abonne::updateOrCreate(['email_Abo' => strtolower($d['email'])],
                ['dtInsc_Abo' => now()->toDateString(), 'statut_Abo' => 'actif']);
            return $this->reponse($request, $type);
        }

        $tel = ['required', 'max:20', 'regex:/^[+\d][\d\s().-]{6,}$/'];
        $email = ['required', 'email', 'max:100'];
        [$regles, $sujet] = match ($type) {
            'contact' => [['nom' => ['required', 'max:80'], 'email' => $email, 'telephone' => $tel,
                'sujet' => ['required', Rule::in(self::SUJETS_CONTACT)], 'message' => ['required', 'max:5000']], null],
            'rappel-rapide' => [['nom' => ['required', 'max:80'], 'telephone' => $tel, 'message' => ['required', 'max:5000']], 'Autre'],
            'rappel' => [['nom' => ['required', 'max:80'], 'telephone' => $tel, 'creneau' => ['required', 'max:40']], 'PROS.CARDS'],
            'devis-flotte' => [['entreprise' => ['required', 'max:80'], 'nom' => ['required', 'max:80'], 'email' => $email,
                'telephone' => $tel, 'effectif' => ['required', 'max:20'], 'besoin' => ['required', 'max:5000']], 'PROS.CARDS'],
            'devis-service' => [['nom' => ['required', 'max:80'], 'email' => $email, 'telephone' => $tel,
                'service' => ['required', Rule::in(array_keys(self::SERVICES))], 'budget' => ['required', 'max:40'],
                'message' => ['required', 'max:5000']], 'Demande de devis'],
        };
        $d = $this->valider($request, $regles);

        // Le MPD ne prévoit pas de colonne pour le créneau, l'entreprise, l'effectif, le service ou le budget :
        // ces précisions sont reprises en tête du contenu du message.
        $contenu = match ($type) {
            'rappel' => "Demande de rappel PROS.CARDS\nCréneau souhaité : {$d['creneau']}",
            'devis-flotte' => "Devis flotte PROS.CARDS\nEntreprise : {$d['entreprise']}\nEffectif à équiper : {$d['effectif']}\n\n{$d['besoin']}",
            'devis-service' => 'Service concerné : '.self::SERVICES[$d['service']]."\nBudget indicatif : {$d['budget']}\n\n{$d['message']}",
            default => $d['message'],
        };

        Message::create([
            'nom_Msg' => $d['nom'],
            'email_Msg' => $d['email'] ?? '',
            'tel_Msg' => $d['telephone'],
            'cont_Msg' => $contenu,
            'dt_Msg' => now(),
            'stat_Msg' => 'nouveau',
            'id_Sujet' => $this->sujet($sujet ?? $d['sujet']),
        ]);

        return $this->reponse($request, $type);
    }

    private function valider(Request $request, array $regles): array
    {
        return $request->validate($regles + ['consentement' => ['accepted']], [
            'required' => 'Ce champ est obligatoire.',
            'email' => 'Merci de saisir une adresse e-mail valide.',
            'telephone.regex' => 'Merci de saisir un numéro de téléphone valide.',
            'consentement.accepted' => 'Vous devez accepter le traitement de vos données pour continuer.',
        ]);
    }

    private function sujet(string $libelle): int
    {
        $libelle = self::ALIAS_SUJETS[$libelle] ?? $libelle;
        return Sujet::firstOrCreate(['lib_Sujet' => $libelle])->id_Sujet;
    }

    private function reponse(Request $request, string $type)
    {
        $texte = $type === 'newsletter'
            ? 'Merci. Un e-mail de confirmation vient de vous être envoyé.'
            : 'Message bien reçu. '.self::CONFIRMATIONS[$type];
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $texte]);
        }
        return back()->with('formulaire', ['type' => $type, 'message' => $texte]);
    }
}
