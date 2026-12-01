<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Sujet;
use App\Models\Utilisateur;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public const STATUTS = ['nouveau' => 'Nouveau', 'en_cours' => 'En cours', 'traite' => 'Traité', 'archive' => 'Archivé'];

    public function index(Request $request)
    {
        $messages = Message::with(['sujet', 'responsable'])
            ->when($request->statut, fn ($q, $s) => $q->where('stat_Msg', $s))
            ->when($request->sujet, fn ($q, $s) => $q->where('id_Sujet', $s))
            ->when($request->q, fn ($q, $t) => $q->where(fn ($w) => $w->where('nom_Msg', 'like', "%$t%")->orWhere('email_Msg', 'like', "%$t%")))
            ->orderByDesc('dt_Msg')->paginate(10)->withQueryString();

        $compteurs = Message::selectRaw('stat_Msg, count(*) n')->groupBy('stat_Msg')->pluck('n', 'stat_Msg');
        $selection = $request->filled('voir') ? Message::with(['sujet', 'responsable'])->find($request->voir) : $messages->first();

        return view('admin.messages.index', [
            'messages' => $messages, 'compteurs' => $compteurs, 'selection' => $selection,
            'sujets' => Sujet::all(), 'utilisateurs' => Utilisateur::all(), 'statuts' => self::STATUTS,
        ]);
    }

    public function show(Message $message)
    {
        if ($message->stat_Msg === 'nouveau') {
            $message->update(['stat_Msg' => 'en_cours', 'id_User' => $message->id_User ?? auth()->id()]);
        }
        return redirect()->route('admin.messages.index', ['voir' => $message->id_Msg]);
    }

    public function update(Request $request, Message $message)
    {
        $message->update($request->validate([
            'stat_Msg' => ['required', 'in:'.implode(',', array_keys(self::STATUTS))],
            'id_User' => ['nullable', 'exists:utilisateur,id_User'],
        ]));
        return back()->with('ok', 'Message mis à jour.');
    }

    public function destroy(Message $message)
    {
        $message->delete();
        return redirect()->route('admin.messages.index')->with('ok', 'Message supprimé.');
    }
}
