<?php

namespace App\Http\Controllers;

use App\Models\Abonne;
use App\Models\Message;
use App\Models\Sujet;
use Illuminate\Http\Request;

/** Points d'entrée des formulaires du site public (contact, lettre d'information). */
class PublicFormController extends Controller
{
    public function contact(Request $request)
    {
        $data = $request->validate([
            'nom' => ['required', 'max:80'], 'email' => ['required', 'email'], 'tel' => ['nullable', 'max:20'],
            'sujet' => ['required', 'exists:sujet,id_Sujet'], 'message' => ['required', 'max:5000'],
        ]);
        Message::create([
            'nom_Msg' => $data['nom'], 'email_Msg' => $data['email'], 'tel_Msg' => $data['tel'] ?? null,
            'cont_Msg' => $data['message'], 'dt_Msg' => now(), 'stat_Msg' => 'nouveau', 'id_Sujet' => $data['sujet'],
        ]);
        return response()->json(['ok' => true, 'message' => 'Merci, votre message a bien été envoyé.']);
    }

    public function newsletter(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email'], 'consentement' => ['accepted']]);
        Abonne::updateOrCreate(['email_Abo' => strtolower($data['email'])], ['dtInsc_Abo' => now()->toDateString(), 'statut_Abo' => 'actif']);
        return response()->json(['ok' => true, 'message' => 'Merci. Votre inscription est enregistrée.']);
    }
}
